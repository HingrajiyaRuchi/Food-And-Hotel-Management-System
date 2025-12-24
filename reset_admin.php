<?php
require_once 'config.php';
$pdo = getDBConnection();

$email = 'admin@grandthakar.com';     // change if your admin email differs
$newPassword = 'NewSecurePassword1!'; // choose a secure password

$hash = password_hash($newPassword, PASSWORD_DEFAULT);

// If user exists, update; if not, create with role=admin
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user) {
    $stmt = $pdo->prepare("UPDATE users SET password = ?, role = 'admin' WHERE email = ?");
    $stmt->execute([$hash, $email]);
    echo "Updated admin password for $email\n";
} else {
    $stmt = $pdo->prepare("INSERT INTO users (name,email,password,role,created_at) VALUES (?,?,?,?,NOW())");
    $stmt->execute(['Administrator', $email, $hash, 'admin']);
    echo "Created admin user $email\n";
}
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