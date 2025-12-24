<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    switch ($method) {
        case 'POST':
            if ($action === 'register') {
                registerUser();
            } elseif ($action === 'login') {
                loginUser();
            } elseif ($action === 'logout') {
                logoutUser();
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'GET':
            if ($action === 'profile') {
                getUserProfile();
            } elseif ($action === 'check') {
                checkAuthStatus();
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'PUT':
            if ($action === 'profile') {
                updateUserProfile();
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        default:
            sendResponse(['error' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    error_log("Auth error: " . $e->getMessage());
    sendResponse(['error' => 'Internal server error'], 500);
}

function registerUser() {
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

function loginUser() {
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

function logoutUser() {
    session_destroy();
    sendResponse(['success' => true, 'message' => 'Logged out successfully']);
}

function getUserProfile() {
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

function updateUserProfile() {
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

function checkAuthStatus() {
    if (isset($_SESSION['user_id'])) {
        // Return payload keys expected by the frontend (index.php expects isLoggedIn)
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
?>