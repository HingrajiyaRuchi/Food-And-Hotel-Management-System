<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    switch ($method) {
        case 'POST':
            if ($action === 'login') {
                adminLogin();
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'GET':
            if ($action === 'dashboard') {
                getDashboardStats();
            } elseif ($action === 'users') {
                getUsers();
            } elseif ($action === 'logs') {
                getAdminLogs();
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'PUT':
            if ($action === 'user' && isset($_GET['id'])) {
                updateUser($_GET['id']);
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'DELETE':
            if ($action === 'user' && isset($_GET['id'])) {
                deleteUser($_GET['id']);
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        default:
            sendResponse(['error' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    error_log("Admin error: " . $e->getMessage());
    sendResponse(['error' => 'Internal server error'], 500);
}

function adminLogin() {
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    $error = validateRequired($data, ['admin_id', 'password']);
    if ($error) {
        sendResponse(['error' => $error], 400);
    }
    
    // Simple admin authentication (you can enhance this)
    if (trim($data['admin_id']) === 'admin' && $data['password'] === 'admin123') {
        try {
            $pdo = getDBConnection();
            
            // Get admin user from database
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = 'admin@grandthakar.com' AND role = 'admin'");
            $stmt->execute();
            $admin = $stmt->fetch();
            
            if ($admin) {
                $_SESSION['user_id'] = $admin['id'];
                $_SESSION['user_email'] = $admin['email'];
                $_SESSION['user_name'] = $admin['name'];
                $_SESSION['user_role'] = 'admin';
                
                sendResponse([
                    'success' => true,
                    'message' => 'Admin login successful',
                    'admin' => [
                        'id' => $admin['id'],
                        'name' => $admin['name'],
                        'email' => $admin['email']
                    ]
                ]);
            } else {
                sendResponse(['error' => 'Admin account not found'], 404);
            }
            
        } catch (Exception $e) {
            error_log("Admin login error: " . $e->getMessage());
            sendResponse(['error' => 'Login failed'], 500);
        }
    } else {
        sendResponse(['error' => 'Invalid admin credentials'], 401);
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

function getUsers() {
    requireAdmin();
    
    try {
        $pdo = getDBConnection();
        
        $role = $_GET['role'] ?? null;
        $limit = (int)($_GET['limit'] ?? 50);
        $offset = (int)($_GET['offset'] ?? 0);
        
        $sql = "SELECT id, name, email, phone, role, newsletter, created_at FROM users WHERE 1=1";
        $params = [];
        
        if ($role) {
            $sql .= " AND role = ?";
            $params[] = $role;
        }
        
        $sql .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $users = $stmt->fetchAll();
        
        sendResponse(['users' => $users]);
        
    } catch (Exception $e) {
        error_log("Get users error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get users'], 500);
    }
}

function updateUser($id) {
    requireAdmin();
    
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        // Check if user exists
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        
        if (!$user) {
            sendResponse(['error' => 'User not found'], 404);
        }
        
        $updateFields = [];
        $params = [];
        
        if (isset($data['name'])) {
            $updateFields[] = 'name = ?';
            $params[] = trim($data['name']);
        }
        
        if (isset($data['email'])) {
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                sendResponse(['error' => 'Invalid email format'], 400);
            }
            $updateFields[] = 'email = ?';
            $params[] = trim($data['email']);
        }
        
        if (isset($data['phone'])) {
            $updateFields[] = 'phone = ?';
            $params[] = trim($data['phone']);
        }
        
        if (isset($data['role'])) {
            if (!in_array($data['role'], ['user', 'admin'])) {
                sendResponse(['error' => 'Invalid role'], 400);
            }
            $updateFields[] = 'role = ?';
            $params[] = $data['role'];
        }
        
        if (isset($data['newsletter'])) {
            $updateFields[] = 'newsletter = ?';
            $params[] = (bool)$data['newsletter'];
        }
        
        if (empty($updateFields)) {
            sendResponse(['error' => 'No fields to update'], 400);
        }
        
        $params[] = $id;
        
        $sql = "UPDATE users SET " . implode(', ', $updateFields) . " WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        // Log admin action
        logAdminAction($_SESSION['user_id'], 'UPDATE', 'users', $id, $data);
        
        sendResponse(['success' => true, 'message' => 'User updated successfully']);
        
    } catch (Exception $e) {
        error_log("Update user error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to update user'], 500);
    }
}

function deleteUser($id) {
    requireAdmin();
    
    try {
        $pdo = getDBConnection();
        
        // Check if user exists
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        
        if (!$user) {
            sendResponse(['error' => 'User not found'], 404);
        }
        
        // Don't allow deleting admin users
        if ($user['role'] === 'admin') {
            sendResponse(['error' => 'Cannot delete admin user'], 400);
        }
        
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        
        // Log admin action
        logAdminAction($_SESSION['user_id'], 'DELETE', 'users', $id, $user);
        
        sendResponse(['success' => true, 'message' => 'User deleted successfully']);
        
    } catch (Exception $e) {
        error_log("Delete user error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to delete user'], 500);
    }
}

function getAdminLogs() {
    requireAdmin();
    
    try {
        $pdo = getDBConnection();
        
        $limit = (int)($_GET['limit'] ?? 50);
        $offset = (int)($_GET['offset'] ?? 0);
        
        $stmt = $pdo->prepare("SELECT al.*, u.name as admin_name 
                               FROM admin_logs al 
                               JOIN users u ON al.admin_id = u.id 
                               ORDER BY al.created_at DESC 
                               LIMIT ? OFFSET ?");
        $stmt->execute([$limit, $offset]);
        $logs = $stmt->fetchAll();
        
        sendResponse(['logs' => $logs]);
        
    } catch (Exception $e) {
        error_log("Get admin logs error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get admin logs'], 500);
    }
}
?>