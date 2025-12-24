<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    switch ($method) {
        case 'POST':
            if ($action === 'admin_login') {
                adminLogin();
            } elseif ($action === 'admin_get_users') {
                adminGetUsers();
            } elseif ($action === 'admin_get_activity') {
                adminGetActivity();
            } elseif ($action === 'admin_add_menu') {
                adminAddMenu();
            } elseif ($action === 'admin_update_menu') {
                adminUpdateMenu();
            } elseif ($action === 'admin_delete_menu') {
                adminDeleteMenu();
            } elseif ($action === 'admin_delete_user') {
                adminDeleteUser();
            } elseif ($action === 'admin_update_reservation_status') {
                adminUpdateReservationStatus();
            } elseif ($action === 'admin_update_order_status') {
                adminUpdateOrderStatus();
            } elseif ($action === 'admin_delete_activity') {
                adminDeleteActivity();
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'GET':
            if ($action === 'check_auth') {
                checkAuthStatus();
            } elseif ($action === 'dashboard') {
                getDashboardStats();
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        default:
            sendResponse(['error' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    error_log("Admin API error: " . $e->getMessage());
    sendResponse(['error' => 'Internal server error'], 500);
}

function adminLogin() {
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    $error = validateRequired($data, ['email', 'password']);
    if ($error) {
        sendResponse(['error' => $error], 400);
    }
    
    // Check for admin credentials
    $adminEmail = trim($data['email']);
    $adminPassword = $data['password'];
    
    // Simple admin authentication - you can enhance this
    if ($adminEmail === 'admin' && $adminPassword === 'admin123') {
        try {
            $pdo = getDBConnection();
            
            // Get or create admin user in database
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = 'admin@grandthakar.com' AND role = 'admin'");
            $stmt->execute();
            $admin = $stmt->fetch();
            
            if (!$admin) {
                // Create admin user if doesn't exist
                $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                $stmt->execute(['Admin', 'admin@grandthakar.com', $hashedPassword, 'admin']);
                
                $adminId = $pdo->lastInsertId();
                $admin = [
                    'id' => $adminId,
                    'name' => 'Admin',
                    'email' => 'admin@grandthakar.com',
                    'role' => 'admin'
                ];
            }
            
            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['user_email'] = $admin['email'];
            $_SESSION['user_name'] = $admin['name'];
            $_SESSION['user_role'] = 'admin';
            
            sendResponse([
                'success' => true,
                'message' => 'Admin login successful',
                'user' => [
                    'id' => $admin['id'],
                    'name' => $admin['name'],
                    'email' => $admin['email'],
                    'role' => 'admin'
                ]
            ]);
            
        } catch (Exception $e) {
            error_log("Admin login error: " . $e->getMessage());
            sendResponse(['error' => 'Login failed'], 500);
        }
    } else {
        sendResponse(['error' => 'Invalid admin credentials'], 401);
    }
}

function checkAuthStatus() {
    if (isset($_SESSION['user_id']) && isset($_SESSION['user_role'])) {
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

function adminGetUsers() {
    requireAdmin();
    
    try {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("SELECT id, name, email, phone, role, newsletter, created_at FROM users ORDER BY created_at DESC");
        $stmt->execute();
        $users = $stmt->fetchAll();
        
        sendResponse(['success' => true, 'users' => $users]);
        
    } catch (Exception $e) {
        error_log("Get users error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get users'], 500);
    }
}

function adminGetActivity() {
    requireAdmin();
    
    try {
        $pdo = getDBConnection();
        
        // Get reservations
        $stmt = $pdo->prepare("SELECT r.*, u.name as user_name, 'reservation' as type FROM reservations r JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC");
        $stmt->execute();
        $reservations = $stmt->fetchAll();
        
        // Get orders
        $stmt = $pdo->prepare("SELECT o.*, u.name as user_name, 'order' as type FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
        $stmt->execute();
        $orders = $stmt->fetchAll();
        
        // Get feedback
        $stmt = $pdo->prepare("SELECT f.*, CONCAT(f.first_name, ' ', f.last_name) as user_name, 'feedback' as type FROM feedback f ORDER BY f.created_at DESC");
        $stmt->execute();
        $feedback = $stmt->fetchAll();
        
        $activity = array_merge($reservations, $orders, $feedback);
        
        sendResponse(['success' => true, 'activity' => $activity]);
        
    } catch (Exception $e) {
        error_log("Get activity error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get activity'], 500);
    }
}

function getDashboardStats() {
    requireAdmin();
    
    try {
        $pdo = getDBConnection();
        
        // Get user count
        $stmt = $pdo->query("SELECT COUNT(*) as user_count FROM users WHERE role = 'user'");
        $userCount = $stmt->fetch()['user_count'];
        
        // Get reservation count
        $stmt = $pdo->query("SELECT COUNT(*) as reservation_count FROM reservations");
        $reservationCount = $stmt->fetch()['reservation_count'];
        
        // Get order count
        $stmt = $pdo->query("SELECT COUNT(*) as order_count FROM orders");
        $orderCount = $stmt->fetch()['order_count'];
        
        // Get menu item count
        $stmt = $pdo->query("SELECT COUNT(*) as menu_count FROM menu_items");
        $menuCount = $stmt->fetch()['menu_count'];
        
        // Get feedback count
        $stmt = $pdo->query("SELECT COUNT(*) as feedback_count FROM feedback");
        $feedbackCount = $stmt->fetch()['feedback_count'];
        
        // Get recent reservations
        $stmt = $pdo->query("SELECT r.*, u.name as user_name FROM reservations r JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC LIMIT 5");
        $recentReservations = $stmt->fetchAll();
        
        // Get recent orders
        $stmt = $pdo->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");
        $recentOrders = $stmt->fetchAll();
        
        // Get revenue stats
        $stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) as total_revenue FROM orders WHERE status != 'cancelled'");
        $totalRevenue = $stmt->fetch()['total_revenue'];
        
        $stmt = $pdo->query("SELECT COALESCE(SUM(amount), 0) as reservation_revenue FROM reservations WHERE status != 'cancelled'");
        $reservationRevenue = $stmt->fetch()['reservation_revenue'];
        
        sendResponse([
            'stats' => [
                'users' => (int)$userCount,
                'reservations' => (int)$reservationCount,
                'orders' => (int)$orderCount,
                'menu_items' => (int)$menuCount,
                'feedback' => (int)$feedbackCount,
                'total_revenue' => (float)($totalRevenue + $reservationRevenue),
                'order_revenue' => (float)$totalRevenue,
                'reservation_revenue' => (float)$reservationRevenue
            ],
            'recent_reservations' => $recentReservations,
            'recent_orders' => $recentOrders
        ]);
        
    } catch (Exception $e) {
        error_log("Dashboard stats error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get dashboard stats'], 500);
    }
}

function adminAddMenu() {
    requireAdmin();
    
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    $error = validateRequired($data, ['name', 'price', 'category']);
    if ($error) {
        sendResponse(['error' => $error], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("INSERT INTO menu_items (name, category, price, description, is_available) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            trim($data['name']),
            trim($data['category']),
            (float)$data['price'],
            $data['description'] ?? '',
            true
        ]);
        
        sendResponse(['success' => true, 'message' => 'Menu item added successfully']);
        
    } catch (Exception $e) {
        error_log("Add menu error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to add menu item'], 500);
    }
}

function adminUpdateMenu() {
    requireAdmin();
    
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        $updateFields = [];
        $params = [];
        
        if (isset($data['name'])) {
            $updateFields[] = 'name = ?';
            $params[] = trim($data['name']);
        }
        
        if (isset($data['category'])) {
            $updateFields[] = 'category = ?';
            $params[] = trim($data['category']);
        }
        
        if (isset($data['price'])) {
            $updateFields[] = 'price = ?';
            $params[] = (float)$data['price'];
        }
        
        if (isset($data['description'])) {
            $updateFields[] = 'description = ?';
            $params[] = $data['description'];
        }
        
        if (empty($updateFields)) {
            sendResponse(['error' => 'No fields to update'], 400);
        }
        
        $params[] = $data['id'];
        
        $sql = "UPDATE menu_items SET " . implode(', ', $updateFields) . " WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        sendResponse(['success' => true, 'message' => 'Menu item updated successfully']);
        
    } catch (Exception $e) {
        error_log("Update menu error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to update menu item'], 500);
    }
}

function adminDeleteMenu() {
    requireAdmin();
    
    $data = getJSONInput();
    
    if (!$data || !isset($data['id'])) {
        sendResponse(['error' => 'Menu item ID required'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
        $stmt->execute([$data['id']]);
        
        sendResponse(['success' => true, 'message' => 'Menu item deleted successfully']);
        
    } catch (Exception $e) {
        error_log("Delete menu error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to delete menu item'], 500);
    }
}

function adminDeleteUser() {
    requireAdmin();
    
    $data = getJSONInput();
    
    if (!$data || !isset($data['id'])) {
        sendResponse(['error' => 'User ID required'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        // Check if user exists and is not admin
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$data['id']]);
        $user = $stmt->fetch();
        
        if (!$user) {
            sendResponse(['error' => 'User not found'], 404);
        }
        
        if ($user['role'] === 'admin') {
            sendResponse(['error' => 'Cannot delete admin user'], 400);
        }
        
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$data['id']]);
        
        sendResponse(['success' => true, 'message' => 'User deleted successfully']);
        
    } catch (Exception $e) {
        error_log("Delete user error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to delete user'], 500);
    }
}

function adminUpdateReservationStatus() {
    requireAdmin();
    
    $data = getJSONInput();
    
    if (!$data || !isset($data['id']) || !isset($data['status'])) {
        sendResponse(['error' => 'Reservation ID and status required'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("UPDATE reservations SET status = ? WHERE id = ?");
        $stmt->execute([$data['status'], $data['id']]);
        
        sendResponse(['success' => true, 'message' => 'Reservation status updated successfully']);
        
    } catch (Exception $e) {
        error_log("Update reservation status error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to update reservation status'], 500);
    }
}

function adminUpdateOrderStatus() {
    requireAdmin();
    
    $data = getJSONInput();
    
    if (!$data || !isset($data['id']) || !isset($data['status'])) {
        sendResponse(['error' => 'Order ID and status required'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$data['status'], $data['id']]);
        
        sendResponse(['success' => true, 'message' => 'Order status updated successfully']);
        
    } catch (Exception $e) {
        error_log("Update order status error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to update order status'], 500);
    }
}

function adminDeleteActivity() {
    requireAdmin();
    
    $data = getJSONInput();
    
    if (!$data || !isset($data['id'])) {
        sendResponse(['error' => 'Activity ID required'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        // Try to delete from reservations first
        $stmt = $pdo->prepare("DELETE FROM reservations WHERE id = ?");
        $stmt->execute([$data['id']]);
        
        if ($stmt->rowCount() === 0) {
            // Try orders
            $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
            $stmt->execute([$data['id']]);
            
            if ($stmt->rowCount() === 0) {
                // Try feedback
                $stmt = $pdo->prepare("DELETE FROM feedback WHERE id = ?");
                $stmt->execute([$data['id']]);
            }
        }
        
        sendResponse(['success' => true, 'message' => 'Activity deleted successfully']);
        
    } catch (Exception $e) {
        error_log("Delete activity error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to delete activity'], 500);
    }
}
?>