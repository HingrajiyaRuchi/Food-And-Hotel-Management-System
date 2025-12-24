<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    switch ($method) {
        case 'GET':
            if ($action === 'list') {
                getMenuItems();
            } elseif ($action === 'item' && isset($_GET['id'])) {
                getMenuItem($_GET['id']);
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'POST':
            if ($action === 'create') {
                createMenuItem();
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'PUT':
            if ($action === 'update' && isset($_GET['id'])) {
                updateMenuItem($_GET['id']);
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'DELETE':
            if ($action === 'delete' && isset($_GET['id'])) {
                deleteMenuItem($_GET['id']);
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        default:
            sendResponse(['error' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    error_log("Menu error: " . $e->getMessage());
    sendResponse(['error' => 'Internal server error'], 500);
}

function getMenuItems() {
    try {
        $pdo = getDBConnection();
        
        $category = $_GET['category'] ?? null;
        $available = $_GET['available'] ?? null;
        
        $sql = "SELECT * FROM menu_items WHERE 1=1";
        $params = [];
        
        if ($category) {
            $sql .= " AND category = ?";
            $params[] = $category;
        }
        
        if ($available !== null) {
            $sql .= " AND is_available = ?";
            $params[] = (bool)$available;
        }
        
        $sql .= " ORDER BY category, name";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $items = $stmt->fetchAll();
        
        // Convert to format expected by frontend
        $menuItems = [];
        foreach ($items as $item) {
            $menuItems[] = [
                'id' => $item['id'],
                'name' => $item['name'],
                'description' => $item['description'] ?? '',
                'price' => (float)$item['price'],
                'category' => $item['category'],
                'image_url' => $item['image_url'],
                'is_available' => (bool)$item['is_available']
            ];
        }
        
        sendResponse(['menu_items' => $menuItems]);
        
    } catch (Exception $e) {
        error_log("Get menu items error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get menu items'], 500);
    }
}

function getMenuItem($id) {
    try {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
        $stmt->execute([$id]);
        $item = $stmt->fetch();
        
        if (!$item) {
            sendResponse(['error' => 'Menu item not found'], 404);
        }
        
        $menuItem = [
            'id' => $item['id'],
            'name' => $item['name'],
            'description' => $item['description'] ?? '',
            'price' => (float)$item['price'],
            'category' => $item['category'],
            'image_url' => $item['image_url'],
            'is_available' => (bool)$item['is_available']
        ];
        
        sendResponse(['menu_item' => $menuItem]);
        
    } catch (Exception $e) {
        error_log("Get menu item error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get menu item'], 500);
    }
}

function createMenuItem() {
    requireAdmin();
    
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    $error = validateRequired($data, ['name', 'price', 'category']);
    if ($error) {
        sendResponse(['error' => $error], 400);
    }
    
    if (!is_numeric($data['price']) || $data['price'] < 0) {
        sendResponse(['error' => 'Invalid price'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("INSERT INTO menu_items (name, description, price, category, image_url, is_available) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            trim($data['name']),
            isset($data['description']) ? trim($data['description']) : null,
            (float)$data['price'],
            trim($data['category']),
            isset($data['image_url']) ? trim($data['image_url']) : null,
            isset($data['is_available']) ? (bool)$data['is_available'] : true
        ]);
        
        $itemId = $pdo->lastInsertId();
        
        // Log admin action
        logAdminAction($_SESSION['user_id'], 'CREATE', 'menu_items', $itemId, $data);
        
        sendResponse([
            'success' => true,
            'message' => 'Menu item created successfully',
            'item_id' => $itemId
        ]);
        
    } catch (Exception $e) {
        error_log("Create menu item error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to create menu item'], 500);
    }
}

function updateMenuItem($id) {
    requireAdmin();
    
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        // Check if item exists
        $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
        $stmt->execute([$id]);
        $existingItem = $stmt->fetch();
        
        if (!$existingItem) {
            sendResponse(['error' => 'Menu item not found'], 404);
        }
        
        $updateFields = [];
        $params = [];
        
        if (isset($data['name'])) {
            $updateFields[] = 'name = ?';
            $params[] = trim($data['name']);
        }
        
        if (isset($data['description'])) {
            $updateFields[] = 'description = ?';
            $params[] = trim($data['description']);
        }
        
        if (isset($data['price'])) {
            if (!is_numeric($data['price']) || $data['price'] < 0) {
                sendResponse(['error' => 'Invalid price'], 400);
            }
            $updateFields[] = 'price = ?';
            $params[] = (float)$data['price'];
        }
        
        if (isset($data['category'])) {
            $updateFields[] = 'category = ?';
            $params[] = trim($data['category']);
        }
        
        if (isset($data['image_url'])) {
            $updateFields[] = 'image_url = ?';
            $params[] = trim($data['image_url']);
        }
        
        if (isset($data['is_available'])) {
            $updateFields[] = 'is_available = ?';
            $params[] = (bool)$data['is_available'];
        }
        
        if (empty($updateFields)) {
            sendResponse(['error' => 'No fields to update'], 400);
        }
        
        $params[] = $id;
        
        $sql = "UPDATE menu_items SET " . implode(', ', $updateFields) . " WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        // Log admin action
        logAdminAction($_SESSION['user_id'], 'UPDATE', 'menu_items', $id, $data);
        
        sendResponse(['success' => true, 'message' => 'Menu item updated successfully']);
        
    } catch (Exception $e) {
        error_log("Update menu item error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to update menu item'], 500);
    }
}

function deleteMenuItem($id) {
    requireAdmin();
    
    try {
        $pdo = getDBConnection();
        
        // Check if item exists
        $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
        $stmt->execute([$id]);
        $item = $stmt->fetch();
        
        if (!$item) {
            sendResponse(['error' => 'Menu item not found'], 404);
        }
        
        $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
        $stmt->execute([$id]);
        
        // Log admin action
        logAdminAction($_SESSION['user_id'], 'DELETE', 'menu_items', $id, $item);
        
        sendResponse(['success' => true, 'message' => 'Menu item deleted successfully']);
        
    } catch (Exception $e) {
        error_log("Delete menu item error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to delete menu item'], 500);
    }
}
?>