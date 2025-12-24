<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    switch ($method) {
        case 'GET':
            if ($action === 'list') {
                getFeedback();
            } elseif ($action === 'user') {
                getUserFeedback();
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'POST':
            if ($action === 'create') {
                createFeedback();
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'PUT':
            if ($action === 'status' && isset($_GET['id'])) {
                updateFeedbackStatus($_GET['id']);
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'DELETE':
            if ($action === 'delete' && isset($_GET['id'])) {
                deleteFeedback($_GET['id']);
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        default:
            sendResponse(['error' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    error_log("Feedback error: " . $e->getMessage());
    sendResponse(['error' => 'Internal server error'], 500);
}

function createFeedback() {
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    $error = validateRequired($data, ['first_name', 'last_name', 'email', 'message']);
    if ($error) {
        sendResponse(['error' => $error], 400);
    }
    
    // Validate email format
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        sendResponse(['error' => 'Invalid email format'], 400);
    }
    
    // Validate rating if provided
    if (isset($data['rating'])) {
        if (!is_numeric($data['rating']) || $data['rating'] < 1 || $data['rating'] > 5) {
            sendResponse(['error' => 'Rating must be between 1 and 5'], 400);
        }
    }
    
    try {
        $pdo = getDBConnection();
        
        $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        
        $stmt = $pdo->prepare("INSERT INTO feedback (user_id, first_name, last_name, email, message, rating) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $userId,
            trim($data['first_name']),
            trim($data['last_name']),
            trim($data['email']),
            trim($data['message']),
            isset($data['rating']) ? (int)$data['rating'] : null
        ]);
        
        $feedbackId = $pdo->lastInsertId();
        
        sendResponse([
            'success' => true,
            'message' => 'Feedback submitted successfully',
            'feedback_id' => $feedbackId
        ]);
        
    } catch (Exception $e) {
        error_log("Create feedback error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to submit feedback'], 500);
    }
}

function getFeedback() {
    requireAdmin();
    
    try {
        $pdo = getDBConnection();
        
        $status = $_GET['status'] ?? null;
        $limit = (int)($_GET['limit'] ?? 50);
        $offset = (int)($_GET['offset'] ?? 0);
        
        $sql = "SELECT f.*, u.name as user_name 
                FROM feedback f 
                LEFT JOIN users u ON f.user_id = u.id 
                WHERE 1=1";
        $params = [];
        
        if ($status) {
            $sql .= " AND f.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY f.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $feedback = $stmt->fetchAll();
        
        sendResponse(['feedback' => $feedback]);
        
    } catch (Exception $e) {
        error_log("Get feedback error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get feedback'], 500);
    }
}

function getUserFeedback() {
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

function updateFeedbackStatus($id) {
    requireAdmin();
    
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    if (!isset($data['status']) || !in_array($data['status'], ['pending', 'reviewed', 'responded'])) {
        sendResponse(['error' => 'Invalid status'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("UPDATE feedback SET status = ? WHERE id = ?");
        $stmt->execute([$data['status'], $id]);
        
        if ($stmt->rowCount() === 0) {
            sendResponse(['error' => 'Feedback not found'], 404);
        }
        
        // Log admin action
        logAdminAction($_SESSION['user_id'], 'UPDATE_STATUS', 'feedback', $id, $data);
        
        sendResponse(['success' => true, 'message' => 'Feedback status updated successfully']);
        
    } catch (Exception $e) {
        error_log("Update feedback status error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to update feedback status'], 500);
    }
}

function deleteFeedback($id) {
    requireAdmin();
    
    try {
        $pdo = getDBConnection();
        
        // Get feedback details before deletion for logging
        $stmt = $pdo->prepare("SELECT * FROM feedback WHERE id = ?");
        $stmt->execute([$id]);
        $feedback = $stmt->fetch();
        
        if (!$feedback) {
            sendResponse(['error' => 'Feedback not found'], 404);
        }
        
        $stmt = $pdo->prepare("DELETE FROM feedback WHERE id = ?");
        $stmt->execute([$id]);
        
        // Log admin action
        logAdminAction($_SESSION['user_id'], 'DELETE', 'feedback', $id, $feedback);
        
        sendResponse(['success' => true, 'message' => 'Feedback deleted successfully']);
        
    } catch (Exception $e) {
        error_log("Delete feedback error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to delete feedback'], 500);
    }
}
?>