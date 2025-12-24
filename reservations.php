<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    switch ($method) {
        case 'GET':
            if ($action === 'list') {
                getReservations();
            } elseif ($action === 'user') {
                getUserReservations();
            } elseif ($action === 'details' && isset($_GET['id'])) {
                getReservationDetails($_GET['id']);
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'POST':
            if ($action === 'create') {
                createReservation();
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'PUT':
            if ($action === 'update' && isset($_GET['id'])) {
                updateReservation($_GET['id']);
            } elseif ($action === 'status' && isset($_GET['id'])) {
                updateReservationStatus($_GET['id']);
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'DELETE':
            if ($action === 'cancel' && isset($_GET['id'])) {
                cancelReservation($_GET['id']);
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        default:
            sendResponse(['error' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    error_log("Reservation error: " . $e->getMessage());
    sendResponse(['error' => 'Internal server error'], 500);
}

function createReservation() {
    requireAuth();
    
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    $error = validateRequired($data, ['guests', 'reservation_date', 'reservation_time', 'contact_number', 'payment_method', 'amount']);
    if ($error) {
        sendResponse(['error' => $error], 400);
    }
    
    // Validate guests count
    if (!is_numeric($data['guests']) || $data['guests'] < 1 || $data['guests'] > 6) {
        sendResponse(['error' => 'Guests must be between 1 and 6'], 400);
    }
    
    // Validate date format and range (must be today..today+3 months)
    $reservationDateStr = $data['reservation_date'];
    $dateObj = DateTime::createFromFormat('Y-m-d', $reservationDateStr);
    $today = new DateTime('today');
    if (!$dateObj || $dateObj->format('Y-m-d') !== $reservationDateStr) {
        sendResponse(['error' => 'Invalid reservation date format. Use YYYY-MM-DD'], 400);
    }
    if ($dateObj < $today) {
        sendResponse(['error' => 'Reservation date must be today or a future date'], 400);
    }
    $maxDate = (clone $today)->modify('+3 months');
    if ($dateObj > $maxDate) {
        sendResponse(['error' => 'Reservation date cannot be more than 3 months in the future'], 400);
    }

    // Validate time format and ensure combined datetime is not in the past
    if (!isset($data['reservation_time'])) {
        sendResponse(['error' => 'Reservation time is required'], 400);
    }
    $timeStr = $data['reservation_time'];
    $timeObj = DateTime::createFromFormat('H:i', $timeStr);
    if (!$timeObj || $timeObj->format('H:i') !== $timeStr) {
        sendResponse(['error' => 'Invalid reservation time format. Use HH:MM (24-hour)'], 400);
    }

    // Combine date and time and compare to now to prevent past datetime reservations
    $reservationDateTime = DateTime::createFromFormat('Y-m-d H:i', $reservationDateStr . ' ' . $timeStr);
    $now = new DateTime();
    if (!$reservationDateTime) {
        sendResponse(['error' => 'Invalid reservation date/time combination'], 400);
    }
    if ($reservationDateTime < $now) {
        sendResponse(['error' => 'Reservation datetime must be in the future'], 400);
    }
    
    // Validate payment method
    if (!in_array($data['payment_method'], ['card', 'upi', 'cash'])) {
        sendResponse(['error' => 'Invalid payment method'], 400);
    }
    
    // Validate amount
    if (!is_numeric($data['amount']) || $data['amount'] <= 0) {
        sendResponse(['error' => 'Invalid amount'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        // Business rules:
        // 1) Limit concurrent reservations per timeslot (prevent overbooking)
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE reservation_date = ? AND reservation_time = ? AND status != 'cancelled'");
        $stmt->execute([$data['reservation_date'], $data['reservation_time']]);
        $existingCount = $stmt->fetchColumn();
        if ($existingCount >= 5) { // Limit concurrent reservations
            sendResponse(['error' => 'Time slot is fully booked'], 409);
        }

        // 2) Prevent the same user from having more than one upcoming reservation.
        //    Once a user has an upcoming reservation, dates from today until that reservation should be unavailable to them.
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE user_id = ? AND status NOT IN ('cancelled','completed') AND CONCAT(reservation_date, ' ', reservation_time) >= NOW()");
        $stmt->execute([$_SESSION['user_id']]);
        $userUpcoming = (int)$stmt->fetchColumn();
        if ($userUpcoming > 0) {
            sendResponse(['error' => 'You already have an upcoming reservation. Please cancel it before creating another.'], 409);
        }
        
        $stmt = $pdo->prepare("INSERT INTO reservations (user_id, guests, reservation_date, reservation_time, occasion, special_requests, contact_number, payment_method, payment_details, amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $paymentDetails = null;
        if (isset($data['payment_details'])) {
            $paymentDetails = json_encode($data['payment_details']);
        }
        
        $stmt->execute([
            $_SESSION['user_id'],
            (int)$data['guests'],
            $data['reservation_date'],
            $data['reservation_time'],
            isset($data['occasion']) ? trim($data['occasion']) : null,
            isset($data['special_requests']) ? trim($data['special_requests']) : null,
            trim($data['contact_number']),
            $data['payment_method'],
            $paymentDetails,
            (float)$data['amount']
        ]);
        
        $reservationId = $pdo->lastInsertId();
        
        sendResponse([
            'success' => true,
            'message' => 'Reservation created successfully',
            'reservation_id' => $reservationId
        ]);
        
    } catch (Exception $e) {
        error_log("Create reservation error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to create reservation'], 500);
    }
}

function getReservations() {
    requireAdmin();
    
    try {
        $pdo = getDBConnection();
        
        $status = $_GET['status'] ?? null;
        $date = $_GET['date'] ?? null;
        $limit = (int)($_GET['limit'] ?? 50);
        $offset = (int)($_GET['offset'] ?? 0);
        
        $sql = "SELECT r.*, u.name as user_name, u.email as user_email 
                FROM reservations r 
                JOIN users u ON r.user_id = u.id 
                WHERE 1=1";
        $params = [];
        
        if ($status) {
            $sql .= " AND r.status = ?";
            $params[] = $status;
        }
        
        if ($date) {
            $sql .= " AND r.reservation_date = ?";
            $params[] = $date;
        }
        
        $sql .= " ORDER BY r.reservation_date DESC, r.reservation_time DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $reservations = $stmt->fetchAll();
        
        sendResponse(['reservations' => $reservations]);
        
    } catch (Exception $e) {
        error_log("Get reservations error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get reservations'], 500);
    }
}

function getUserReservations() {
    requireAuth();
    
    try {
        $pdo = getDBConnection();
        // By default, do not return past reservations to the booking user view.
        // Use query param include_past=1 to fetch historical reservations if needed.
        $includePast = isset($_GET['include_past']) && $_GET['include_past'] == '1';

        if ($includePast) {
            $stmt = $pdo->prepare("SELECT * FROM reservations WHERE user_id = ? ORDER BY reservation_date DESC, reservation_time DESC");
            $stmt->execute([$_SESSION['user_id']]);
        } else {
            // Only upcoming reservations (datetime >= NOW()). Order soonest first for booking convenience.
            $stmt = $pdo->prepare("SELECT * FROM reservations WHERE user_id = ? AND CONCAT(reservation_date, ' ', reservation_time) >= NOW() ORDER BY reservation_date ASC, reservation_time ASC");
            $stmt->execute([$_SESSION['user_id']]);
        }

        $reservations = $stmt->fetchAll();

        sendResponse(['reservations' => $reservations]);
        
    } catch (Exception $e) {
        error_log("Get user reservations error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get user reservations'], 500);
    }
}

function getReservationDetails($id) {
    try {
        $pdo = getDBConnection();
        
        $sql = "SELECT r.*, u.name as user_name, u.email as user_email 
                FROM reservations r 
                JOIN users u ON r.user_id = u.id 
                WHERE r.id = ?";
        
        // If not admin, only allow viewing own reservations
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            requireAuth();
            $sql .= " AND r.user_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id, $_SESSION['user_id']]);
        } else {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id]);
        }
        
        $reservation = $stmt->fetch();
        
        if (!$reservation) {
            sendResponse(['error' => 'Reservation not found'], 404);
        }
        
        sendResponse(['reservation' => $reservation]);
        
    } catch (Exception $e) {
        error_log("Get reservation details error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get reservation details'], 500);
    }
}

function updateReservation($id) {
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        // Check if reservation exists and user has permission
        $sql = "SELECT * FROM reservations WHERE id = ?";
        $params = [$id];
        
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            requireAuth();
            $sql .= " AND user_id = ?";
            $params[] = $_SESSION['user_id'];
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $reservation = $stmt->fetch();
        
        if (!$reservation) {
            sendResponse(['error' => 'Reservation not found'], 404);
        }
        
        // Don't allow updates to completed or cancelled reservations
        if (in_array($reservation['status'], ['completed', 'cancelled'])) {
            sendResponse(['error' => 'Cannot update completed or cancelled reservation'], 400);
        }
        
        $updateFields = [];
        $updateParams = [];
        
        if (isset($data['guests'])) {
            if (!is_numeric($data['guests']) || $data['guests'] < 1 || $data['guests'] > 6) {
                sendResponse(['error' => 'Guests must be between 1 and 6'], 400);
            }
            $updateFields[] = 'guests = ?';
            $updateParams[] = (int)$data['guests'];
        }
        
        if (isset($data['reservation_date'])) {
            $reservationDateStr = $data['reservation_date'];
            $reservationDate = DateTime::createFromFormat('Y-m-d', $reservationDateStr);
            $today = new DateTime('today');
            if (!$reservationDate || $reservationDate->format('Y-m-d') !== $reservationDateStr) {
                sendResponse(['error' => 'Invalid reservation date format. Use YYYY-MM-DD'], 400);
            }
            if ($reservationDate < $today) {
                sendResponse(['error' => 'Reservation date must be today or a future date'], 400);
            }
            $maxDate = (clone $today)->modify('+3 months');
            if ($reservationDate > $maxDate) {
                sendResponse(['error' => 'Reservation date cannot be more than 3 months in the future'], 400);
            }
            $updateFields[] = 'reservation_date = ?';
            $updateParams[] = $data['reservation_date'];
        }
        
        if (isset($data['reservation_time'])) {
            // validate time format
            $timeStr = $data['reservation_time'];
            $timeObj = DateTime::createFromFormat('H:i', $timeStr);
            if (!$timeObj || $timeObj->format('H:i') !== $timeStr) {
                sendResponse(['error' => 'Invalid reservation time format. Use HH:MM (24-hour)'], 400);
            }
            $updateFields[] = 'reservation_time = ?';
            $updateParams[] = $data['reservation_time'];
        }
        
        if (isset($data['occasion'])) {
            $updateFields[] = 'occasion = ?';
            $updateParams[] = trim($data['occasion']);
        }
        
        if (isset($data['special_requests'])) {
            $updateFields[] = 'special_requests = ?';
            $updateParams[] = trim($data['special_requests']);
        }
        
        if (isset($data['contact_number'])) {
            $updateFields[] = 'contact_number = ?';
            $updateParams[] = trim($data['contact_number']);
        }
        
        // If date or time were changed, ensure the resulting datetime isn't in the past
        if (isset($data['reservation_date']) || isset($data['reservation_time'])) {
            // Determine the new date/time (use existing reservation values if a field wasn't provided)
            $newDate = isset($data['reservation_date']) ? $data['reservation_date'] : $reservation['reservation_date'];
            $newTime = isset($data['reservation_time']) ? $data['reservation_time'] : $reservation['reservation_time'];
            $newDateTime = DateTime::createFromFormat('Y-m-d H:i', $newDate . ' ' . $newTime);
            $now = new DateTime();
            if (!$newDateTime) {
                sendResponse(['error' => 'Invalid reservation date/time combination'], 400);
            }
            if ($newDateTime < $now) {
                sendResponse(['error' => 'Reservation datetime must be in the future'], 400);
            }
        }

        if (empty($updateFields)) {
            sendResponse(['error' => 'No fields to update'], 400);
        }
        
        $updateParams[] = $id;
        
        $sql = "UPDATE reservations SET " . implode(', ', $updateFields) . " WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($updateParams);
        
        sendResponse(['success' => true, 'message' => 'Reservation updated successfully']);
        
    } catch (Exception $e) {
        error_log("Update reservation error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to update reservation'], 500);
    }
}

function updateReservationStatus($id) {
    requireAdmin();
    
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    if (!isset($data['status']) || !in_array($data['status'], ['pending', 'confirmed', 'cancelled', 'completed'])) {
        sendResponse(['error' => 'Invalid status'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("UPDATE reservations SET status = ? WHERE id = ?");
        $stmt->execute([$data['status'], $id]);
        
        if ($stmt->rowCount() === 0) {
            sendResponse(['error' => 'Reservation not found'], 404);
        }
        
        // Log admin action
        logAdminAction($_SESSION['user_id'], 'UPDATE_STATUS', 'reservations', $id, $data);
        
        sendResponse(['success' => true, 'message' => 'Reservation status updated successfully']);
        
    } catch (Exception $e) {
        error_log("Update reservation status error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to update reservation status'], 500);
    }
}

function cancelReservation($id) {
    try {
        $pdo = getDBConnection();
        
        // Check if reservation exists and user has permission
        $sql = "SELECT * FROM reservations WHERE id = ?";
        $params = [$id];
        
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            requireAuth();
            $sql .= " AND user_id = ?";
            $params[] = $_SESSION['user_id'];
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $reservation = $stmt->fetch();
        
        if (!$reservation) {
            sendResponse(['error' => 'Reservation not found'], 404);
        }
        
        if ($reservation['status'] === 'cancelled') {
            sendResponse(['error' => 'Reservation is already cancelled'], 400);
        }
        
        if ($reservation['status'] === 'completed') {
            sendResponse(['error' => 'Cannot cancel completed reservation'], 400);
        }
        
        $stmt = $pdo->prepare("UPDATE reservations SET status = 'cancelled' WHERE id = ?");
        $stmt->execute([$id]);
        
        sendResponse(['success' => true, 'message' => 'Reservation cancelled successfully']);
        
    } catch (Exception $e) {
        error_log("Cancel reservation error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to cancel reservation'], 500);
    }
}
?>