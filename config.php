<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'grand_thakar_db');

// Create database connection
function getDBConnection() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch(PDOException $e) {
        error_log("Database connection failed: " . $e->getMessage());
        die(json_encode(['error' => 'Database connection failed']));
    }
}

// CORS headers for API requests
function setCORSHeaders() {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    header('Content-Type: application/json; charset=utf-8');
    
    // Handle preflight requests
    if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
        http_response_code(200);
        exit(0);
    }
}

// Set CORS headers
setCORSHeaders();

// Start session with secure settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 for HTTPS
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Helper function to send JSON response
function sendResponse($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// Helper function to validate required fields
function validateRequired($data, $required) {
    foreach ($required as $field) {

        // Field not provided at all
        if (!isset($data[$field])) {
            return "Field '$field' is required";
        }

        // If the field is an array (like "items")
        if (is_array($data[$field])) {
            if (empty($data[$field])) {
                return "Field '$field' cannot be empty";
            }
            continue;  // Skip trim() for arrays
        }

        // If the field is NOT an array → treat as string
        if (trim($data[$field]) === '') {
            return "Field '$field' cannot be empty";
        }
    }
    return null; // No error
}


// Helper function to get JSON input
function getJSONInput() {
    $input = file_get_contents('php://input');
    return json_decode($input, true);
}

// Helper function to check if user is authenticated
function requireAuth() {
    if (!isset($_SESSION['user_id'])) {
        sendResponse(['error' => 'Authentication required'], 401);
    }
}

// Helper function to check if user is admin
function requireAdmin() {
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        sendResponse(['error' => 'Admin access required'], 403);
    }
}

// Helper function to log admin actions
function logAdminAction($adminId, $action, $tableName, $recordId, $details) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, table_name, record_id, details) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$adminId, $action, $tableName, $recordId, json_encode($details)]);
    } catch (Exception $e) {
        error_log("Failed to log admin action: " . $e->getMessage());
    }
}

// Error handling
set_error_handler(function($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) {
        return false;
    }
    error_log("Error: $message in $file on line $line");
    if ($severity === E_ERROR || $severity === E_USER_ERROR) {
        sendResponse(['error' => 'Internal server error'], 500);
    }
});

// Enable error reporting for development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>