<?php
require_once 'config.php';

// Force JSON response header
header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    switch ($method) {
        case 'POST':
            if ($action === 'signup') {
                handleSignup();
            } elseif ($action === 'login') {
                handleLogin();
            } elseif ($action === 'logout') {
                handleLogout();
            } elseif ($action === 'submit_order') {
                handleSubmitOrder();
            } elseif ($action === 'submit_reservation') {
                handleSubmitReservation();
            } elseif ($action === 'submit_feedback') {
                handleSubmitFeedback();
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'GET':
            if ($action === 'check_auth') {
                handleCheckAuth();
            } elseif ($action === 'profile') {
                handleGetProfile();
            } elseif ($action === 'menu') {
                handleGetMenu();
            } elseif ($action === 'user_orders') {
                handleGetUserOrders();
            } elseif ($action === 'user_reservations') {
                handleGetUserReservations();
            } elseif ($action === 'user_feedback') {
                handleGetUserFeedback();
            } elseif ($action === 'user_activity') {
                handleGetUserActivity();
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'PUT':
            if ($action === 'profile') {
                handleUpdateProfile();
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        default:
            sendResponse(['error' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    error_log("API error: " . $e->getMessage());
    sendResponse(['error' => 'Internal server error'], 500);
}

function handleSignup() {
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    $error = validateRequired($data, ['name', 'email', 'password']);
    if ($error) {
        sendResponse(['error' => $error], 400);
    }
    
    // Validate email format
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        sendResponse(['error' => 'Invalid email format'], 400);
    }
    
    // Validate password length
    if (strlen($data['password']) < 6) {
        sendResponse(['error' => 'Password must be at least 6 characters'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        // Check if user already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$data['email']]);
        if ($stmt->fetch()) {
            sendResponse(['error' => 'User with this email already exists'], 409);
        }
        
        // Hash password
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        // Insert new user
        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, newsletter) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            trim($data['name']),
            trim($data['email']),
            isset($data['phone']) ? trim($data['phone']) : null,
            $hashedPassword,
            isset($data['newsletter']) ? (bool)$data['newsletter'] : false
        ]);
        
        $userId = $pdo->lastInsertId();
        
        // Set session
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_email'] = $data['email'];
        $_SESSION['user_name'] = $data['name'];
        $_SESSION['user_role'] = 'user';
        
        sendResponse([
            'success' => true,
            'message' => 'User registered successfully',
            'user' => [
                'id' => $userId,
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => 'user'
            ]
        ]);
        
    } catch (Exception $e) {
        error_log("Registration error: " . $e->getMessage());
        sendResponse(['error' => 'Registration failed'], 500);
    }
}

function handleLogin() {
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    $error = validateRequired($data, ['email', 'password']);
    if ($error) {
        sendResponse(['error' => $error], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
        $stmt->execute([trim($data['email'])]);
        $user = $stmt->fetch();
        
        if (!$user || !password_verify($data['password'], $user['password'])) {
            sendResponse(['error' => 'Invalid email or password'], 401);
        }
        
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        
        sendResponse([
            'success' => true,
            'message' => 'Login successful',
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ]
        ]);
        
    } catch (Exception $e) {
        error_log("Login error: " . $e->getMessage());
        sendResponse(['error' => 'Login failed'], 500);
    }
}

function handleLogout() {
    session_destroy();
    sendResponse(['success' => true, 'message' => 'Logged out successfully']);
}

function handleCheckAuth() {
    if (isset($_SESSION['user_id'])) {
        sendResponse([
            'isLoggedIn' => true,
            'user' => [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'],
                'email' => $_SESSION['user_email'],
                'role' => $_SESSION['user_role']
            ]
        ]);
    } else {
        sendResponse(['isLoggedIn' => false]);
    }
}

function handleGetProfile() {
    requireAuth();
    
    try {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("SELECT id, name, email, phone, newsletter, role, created_at FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        
        if (!$user) {
            sendResponse(['error' => 'User not found'], 404);
        }
        
        sendResponse(['user' => $user]);
        
    } catch (Exception $e) {
        error_log("Profile error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get profile'], 500);
    }
}

function handleUpdateProfile() {
    requireAuth();
    
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    $error = validateRequired($data, ['name']);
    if ($error) {
        sendResponse(['error' => $error], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        $updateFields = ['name = ?'];
        $params = [trim($data['name'])];
        
        if (isset($data['phone'])) {
            $updateFields[] = 'phone = ?';
            $params[] = trim($data['phone']);
        }
        
        if (isset($data['newsletter'])) {
            $updateFields[] = 'newsletter = ?';
            $params[] = (bool)$data['newsletter'];
        }
        
        if (isset($data['password']) && !empty($data['password'])) {
            if (strlen($data['password']) < 6) {
                sendResponse(['error' => 'Password must be at least 6 characters'], 400);
            }
            $updateFields[] = 'password = ?';
            $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        $params[] = $_SESSION['user_id'];
        
        $sql = "UPDATE users SET " . implode(', ', $updateFields) . " WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        $_SESSION['user_name'] = $data['name'];
        
        sendResponse(['success' => true, 'message' => 'Profile updated successfully']);
        
    } catch (Exception $e) {
        error_log("Profile update error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to update profile'], 500);
    }
}

function handleGetMenu() {
    try {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE is_available = 1 ORDER BY category, name");
        $stmt->execute();
        $items = $stmt->fetchAll();
        
        // Convert to format expected by frontend
        $menuItems = [];
        foreach ($items as $item) {
            $menuItems[] = [
                'id' => (int)$item['id'], // Use actual numeric ID
                'name' => $item['name'],
                'description' => $item['description'] ?? '',
                'price' => (float)$item['price'],
                'category' => $item['category'],
                'image_url' => $item['image_url']
            ];
        }
        
        sendResponse(['menu_items' => $menuItems]);
        
    } catch (Exception $e) {
        error_log("Get menu error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get menu items'], 500);
    }
}

function handleSubmitOrder() {
    requireAuth();
    
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    $error = validateRequired($data, ['cart_items', 'total_amount']);
    if ($error) {
        sendResponse(['error' => $error], 400);
    }
    
    try {
        $pdo = getDBConnection();
        $pdo->beginTransaction();
        
        // Create order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, payment_method, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['user_id'],
            (float)$data['total_amount'],
            'cash', // Default payment method
            'pending'
        ]);
        
        $orderId = $pdo->lastInsertId();
        
        // Add order items
        foreach ($data['cart_items'] as $item) {
            // Find menu item by name
            $stmt = $pdo->prepare("SELECT id, price FROM menu_items WHERE name = ?");
            $stmt->execute([$item['name']]);
            $menuItem = $stmt->fetch();
            
            if ($menuItem) {
                $stmt = $pdo->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
                $stmt->execute([
                    $orderId,
                    $menuItem['id'],
                    $item['qty'],
                    $menuItem['price']
                ]);
            }
        }
        
        $pdo->commit();
        
        sendResponse([
            'success' => true,
            'message' => 'Order submitted successfully',
            'order_id' => $orderId
        ]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Submit order error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to submit order'], 500);
    }
}

function handleSubmitReservation() {
    requireAuth();
    
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    $details = $data['details'] ?? [];
    $totalAmount = $data['total_amount'] ?? 0;
    
    try {
        $pdo = getDBConnection();
        // Validate reservation date (must be today or future)
        $reservationDate = $details['date'] ?? date('Y-m-d');
        $dateObj = DateTime::createFromFormat('Y-m-d', $reservationDate);
        $today = new DateTime('today');
        if (!$dateObj || $dateObj->format('Y-m-d') !== $reservationDate) {
            sendResponse(['error' => 'Invalid reservation date format. Use YYYY-MM-DD'], 400);
        }
        if ($dateObj < $today) {
            sendResponse(['error' => 'Reservation date must be today or a future date'], 400);
        }

        // Enforce maximum 3 months in future
        $maxDate = (clone $today)->modify('+3 months');
        if ($dateObj > $maxDate) {
            sendResponse(['error' => 'Reservation date cannot be more than 3 months in the future'], 400);
        }

        // Validate reservation time (optional) - accept HH:MM or HH:MM:SS
        $reservationTime = $details['time'] ?? date('H:i:s');
        $timeObj = DateTime::createFromFormat('H:i', $reservationTime) ?: DateTime::createFromFormat('H:i:s', $reservationTime);
        if (!$timeObj) {
            sendResponse(['error' => 'Invalid reservation time format. Use HH:MM or HH:MM:SS'], 400);
        }

        $stmt = $pdo->prepare("INSERT INTO reservations (user_id, guests, reservation_date, reservation_time, occasion, special_requests, contact_number, payment_method, amount, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['user_id'],
            $details['guests'] ?? 1,
            $reservationDate,
            $reservationTime,
            $details['occasion'] ?? null,
            $details['specialRequests'] ?? null,
            $details['contactNumber'] ?? '',
            $details['payment'] ?? 'cash',
            (float)$totalAmount,
            'pending'
        ]);
        
        $reservationId = $pdo->lastInsertId();
        
        sendResponse([
            'success' => true,
            'message' => 'Reservation submitted successfully',
            'reservation_id' => $reservationId
        ]);
        
    } catch (Exception $e) {
        error_log("Submit reservation error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to submit reservation'], 500);
    }
}

function handleSubmitFeedback() {
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    $details = $data['details'] ?? [];
    
    try {
        $pdo = getDBConnection();
        
        $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        
        $stmt = $pdo->prepare("INSERT INTO feedback (user_id, first_name, last_name, email, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $userId,
            $details['firstName'] ?? '',
            $details['lastName'] ?? '',
            $details['email'] ?? '',
            $details['message'] ?? ''
        ]);
        
        $feedbackId = $pdo->lastInsertId();
        
        sendResponse([
            'success' => true,
            'message' => 'Feedback submitted successfully',
            'feedback_id' => $feedbackId
        ]);
        
    } catch (Exception $e) {
        error_log("Submit feedback error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to submit feedback'], 500);
    }
}

function handleGetUserOrders() {
    requireAuth();
    
    try {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$_SESSION['user_id']]);
        $orders = $stmt->fetchAll();
        
        // Get order items for each order
        foreach ($orders as &$order) {
            $stmt = $pdo->prepare("SELECT oi.*, mi.name as name FROM order_items oi JOIN menu_items mi ON oi.menu_item_id = mi.id WHERE oi.order_id = ?");
            $stmt->execute([$order['id']]);
            $order['items'] = $stmt->fetchAll();
        }
        
        sendResponse(['orders' => $orders]);
        
    } catch (Exception $e) {
        error_log("Get user orders error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get user orders'], 500);
    }
}

function handleGetUserReservations() {
    requireAuth();
    
    try {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("SELECT * FROM reservations WHERE user_id = ? ORDER BY reservation_date DESC");
        $stmt->execute([$_SESSION['user_id']]);
        $reservations = $stmt->fetchAll();
        
        sendResponse(['reservations' => $reservations]);
        
    } catch (Exception $e) {
        error_log("Get user reservations error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get user reservations'], 500);
    }
}

function handleGetUserFeedback() {
    requireAuth();
    
    try {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("SELECT * FROM feedback WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$_SESSION['user_id']]);
        $feedback = $stmt->fetchAll();
        
        sendResponse(['feedback' => $feedback]);
        
    } catch (Exception $e) {
        error_log("Get user feedback error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get user feedback'], 500);
    }
}
?>