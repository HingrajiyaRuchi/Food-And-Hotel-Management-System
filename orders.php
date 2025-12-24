<?php
require_once 'config.php';

// Ensure we always return JSON
header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    switch ($method) {
        case 'GET':
            if ($action === 'list') {
                getOrders();
            } elseif ($action === 'user') {
                getUserOrders();
            } elseif ($action === 'details' && isset($_GET['id'])) {
                getOrderDetails($_GET['id']);
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'POST':
            if ($action === 'create') {
                createOrder();
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'PUT':
            if ($action === 'status' && isset($_GET['id'])) {
                updateOrderStatus($_GET['id']);
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        case 'DELETE':
            if ($action === 'cancel' && isset($_GET['id'])) {
                cancelOrder($_GET['id']);
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
        default:
            sendResponse(['error' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    error_log("Order error: " . $e->getMessage());
    sendResponse(['error' => 'Internal server error: ' . $e->getMessage()], 500);
}

function createOrder() {
    // Check authentication first
    if (!isset($_SESSION['user_id'])) {
        sendResponse(['error' => 'Authentication required. Please log in first.'], 401);
    }
    
    $data = getJSONInput();
    
    if (!$data) {
        error_log("createOrder: No JSON data received");
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    $error = validateRequired($data, ['items', 'total_amount', 'payment_method']);
    if ($error) {
        error_log("createOrder: Validation error - " . $error);
        sendResponse(['error' => $error], 400);
    }
    
    if (!is_array($data['items']) || empty($data['items'])) {
        sendResponse(['error' => 'Order must contain at least one item'], 400);
    }
    
    if (!is_numeric($data['total_amount']) || $data['total_amount'] <= 0) {
        sendResponse(['error' => 'Invalid total amount'], 400);
    }
    
    if (!in_array($data['payment_method'], ['card', 'upi', 'cash'])) {
        sendResponse(['error' => 'Invalid payment method'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        $pdo->beginTransaction();

        // Detect whether order_items stores name in 'name' or 'item_name' (or neither)
        $nameCol = null;
        try {
            $colStmt = $pdo->prepare("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'order_items' AND COLUMN_NAME IN ('name','item_name') LIMIT 1");
            $colStmt->execute();
            $col = $colStmt->fetchColumn();
            if ($col) $nameCol = $col;
        } catch (Exception $e) {
            // ignore - we'll fallback to no stored name
            error_log('Could not detect order_items name column: ' . $e->getMessage());
        }
        
        // Validate menu items and calculate total
        $calculatedTotal = 0;
        $validatedItems = [];
        
        foreach ($data['items'] as $item) {
            if (!isset($item['menu_item_id']) || !isset($item['quantity']) || !isset($item['price'])) {
                $pdo->rollBack();
                sendResponse(['error' => 'Invalid item data'], 400);
            }
            
            // Try to find menu item by ID first, then by name
            $stmt = $pdo->prepare("SELECT id, price, name FROM menu_items WHERE (id = ? OR name = ?) AND is_available = 1");
            $stmt->execute([$item['menu_item_id'], $item['menu_item_id']]);
            $menuItem = $stmt->fetch();
            
            if (!$menuItem) {
                $pdo->rollBack();
                sendResponse(['error' => 'Menu item not found or unavailable: ' . htmlspecialchars($item['menu_item_id'])], 400);
            }
            
            // Verify price matches (allow small floating point differences)
            if (abs($menuItem['price'] - $item['price']) > 0.01) {
                $pdo->rollBack();
                sendResponse(['error' => 'Price mismatch for item: ' . $menuItem['id']], 400);
            }
            
            $quantity = (int)$item['quantity'];
            if ($quantity <= 0) {
                $pdo->rollBack();
                sendResponse(['error' => 'Invalid quantity for item: ' . $menuItem['id']], 400);
            }
            
            $itemTotal = $menuItem['price'] * $quantity;
            $calculatedTotal += $itemTotal;
            
            $validatedItems[] = [
                'menu_item_id' => $menuItem['id'],
                'name' => $menuItem['name'] ?? null,
                'quantity' => $quantity,
                'price' => $menuItem['price']
            ];
        }
        
        // Verify total amount (allow small floating point differences)
        if (abs($calculatedTotal - $data['total_amount']) > 0.01) {
            $pdo->rollBack();
            sendResponse(['error' => 'Total amount mismatch. Expected: ' . $calculatedTotal . ', Got: ' . $data['total_amount']], 400);
        }
        
        // Create order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, payment_method, payment_details) VALUES (?, ?, ?, ?)");
        
        $paymentDetails = null;
        if (isset($data['payment_details'])) {
            $paymentDetails = json_encode($data['payment_details']);
        }
        
        $stmt->execute([
            $_SESSION['user_id'],
            (float)$data['total_amount'],
            $data['payment_method'],
            $paymentDetails
        ]);
        
        $orderId = $pdo->lastInsertId();
        
        // Add order items - adapt to whether DB has name/item_name column
        if ($nameCol) {
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, menu_item_id, `" . $nameCol . "`, quantity, price) VALUES (?, ?, ?, ?, ?)");
            foreach ($validatedItems as $item) {
                $stmt->execute([
                    $orderId,
                    $item['menu_item_id'],
                    $item['name'] ?? null,
                    $item['quantity'],
                    $item['price']
                ]);
            }
        } else {
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($validatedItems as $item) {
                $stmt->execute([
                    $orderId,
                    $item['menu_item_id'],
                    $item['quantity'],
                    $item['price']
                ]);
            }
        }
        
        $pdo->commit();
        
        sendResponse([
            'success' => true,
            'message' => 'Order created successfully',
            'order_id' => (int)$orderId
        ]);
        
    } catch (Exception $e) {
        if ($pdo && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("Create order error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to create order: ' . $e->getMessage()], 500);
    }
}

function getOrders() {
    requireAdmin();
    
    try {
        $pdo = getDBConnection();
        
        $status = $_GET['status'] ?? null;
        $limit = (int)($_GET['limit'] ?? 50);
        $offset = (int)($_GET['offset'] ?? 0);
        
        $sql = "SELECT o.*, u.name as user_name, u.email as user_email 
                FROM orders o 
                JOIN users u ON o.user_id = u.id 
                WHERE 1=1";
        $params = [];
        
        if ($status) {
            $sql .= " AND o.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY o.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $orders = $stmt->fetchAll();
        
        // Detect stored name column in order_items (name or item_name)
        $storedNameCol = null;
        try {
            $colStmt = $pdo->prepare("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'order_items' AND COLUMN_NAME IN ('name','item_name') LIMIT 1");
            $colStmt->execute();
            $storedNameCol = $colStmt->fetchColumn() ?: null;
        } catch (Exception $e) {
            error_log('Could not detect order_items name column in getOrders: ' . $e->getMessage());
        }

        // Get order items for each order (prefer current menu name, fall back to stored name)
        foreach ($orders as &$order) {
            if ($storedNameCol) {
                $sqlItems = "SELECT oi.*, COALESCE(mi.name, oi.`" . $storedNameCol . "`) AS name, COALESCE(mi.description, '') AS description 
                                   FROM order_items oi 
                                   LEFT JOIN menu_items mi ON oi.menu_item_id = mi.id 
                                   WHERE oi.order_id = ?";
            } else {
                $sqlItems = "SELECT oi.*, COALESCE(mi.name, '') AS name, COALESCE(mi.description, '') AS description 
                                   FROM order_items oi 
                                   LEFT JOIN menu_items mi ON oi.menu_item_id = mi.id 
                                   WHERE oi.order_id = ?";
            }
            $stmt = $pdo->prepare($sqlItems);
            $stmt->execute([$order['id']]);
            $order['items'] = $stmt->fetchAll();
        }
        
        sendResponse(['orders' => $orders]);
        
    } catch (Exception $e) {
        error_log("Get orders error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get orders'], 500);
    }
}

function getUserOrders() {
    requireAuth();
    
    try {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$_SESSION['user_id']]);
        $orders = $stmt->fetchAll();

        // Detect stored name column in order_items
        $storedNameCol = null;
        try {
            $colStmt = $pdo->prepare("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'order_items' AND COLUMN_NAME IN ('name','item_name') LIMIT 1");
            $colStmt->execute();
            $storedNameCol = $colStmt->fetchColumn() ?: null;
        } catch (Exception $e) {
            error_log('Could not detect order_items name column in getUserOrders: ' . $e->getMessage());
        }

        // Get order items for each order (prefer current menu name, fall back to stored name)
        foreach ($orders as &$order) {
            if ($storedNameCol) {
                $sqlItems = "SELECT oi.*, COALESCE(mi.name, oi.`" . $storedNameCol . "`) AS name, COALESCE(mi.description, '') AS description ";
            } else {
                $sqlItems = "SELECT oi.*, COALESCE(mi.name, '') AS name, COALESCE(mi.description, '') AS description ";
            }
            $sqlItems .= "FROM order_items oi LEFT JOIN menu_items mi ON oi.menu_item_id = mi.id WHERE oi.order_id = ?";
            $stmt = $pdo->prepare($sqlItems);
            $stmt->execute([$order['id']]);
            $order['items'] = $stmt->fetchAll();
        }
        
        sendResponse(['orders' => $orders]);
        
    } catch (Exception $e) {
        error_log("Get user orders error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get user orders'], 500);
    }
}

function getOrderDetails($id) {
    try {
        $pdo = getDBConnection();
        
        $sql = "SELECT o.*, u.name as user_name, u.email as user_email 
                FROM orders o 
                JOIN users u ON o.user_id = u.id 
                WHERE o.id = ?";
        
        // If not admin, only allow viewing own orders
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            requireAuth();
            $sql .= " AND o.user_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id, $_SESSION['user_id']]);
        } else {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id]);
        }
        
        $order = $stmt->fetch();
        
        if (!$order) {
            sendResponse(['error' => 'Order not found'], 404);
        }
        
    // Detect stored name column in order_items
    $storedNameCol = null;
    try {
        $colStmt = $pdo->prepare("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'order_items' AND COLUMN_NAME IN ('name','item_name') LIMIT 1");
        $colStmt->execute();
        $storedNameCol = $colStmt->fetchColumn() ?: null;
    } catch (Exception $e) {
        error_log('Could not detect order_items name column in getOrderDetails: ' . $e->getMessage());
    }

    if ($storedNameCol) {
        $sqlItems = "SELECT oi.*, COALESCE(mi.name, oi.`" . $storedNameCol . "`) AS name, COALESCE(mi.description, '') AS description ";
    } else {
        $sqlItems = "SELECT oi.*, COALESCE(mi.name, '') AS name, COALESCE(mi.description, '') AS description ";
    }
    $sqlItems .= "FROM order_items oi LEFT JOIN menu_items mi ON oi.menu_item_id = mi.id WHERE oi.order_id = ?";
    $stmt = $pdo->prepare($sqlItems);
    $stmt->execute([$id]);
    $items = $stmt->fetchAll();
    
    $order['items'] = $items;
        
        sendResponse(['success' => true, 'order' => $order, 'items' => $items]);
        
    } catch (Exception $e) {
        error_log("Get order details error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to get order details'], 500);
    }
}

function updateOrderStatus($id) {
    requireAdmin();
    
    $data = getJSONInput();
    
    if (!$data) {
        sendResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    if (!isset($data['status']) || !in_array($data['status'], ['pending', 'confirmed', 'preparing', 'ready', 'delivered', 'cancelled'])) {
        sendResponse(['error' => 'Invalid status'], 400);
    }
    
    try {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$data['status'], $id]);
        
        if ($stmt->rowCount() === 0) {
            sendResponse(['error' => 'Order not found'], 404);
        }
        
        // Log admin action
        logAdminAction($_SESSION['user_id'], 'UPDATE_STATUS', 'orders', $id, $data);
        
        sendResponse(['success' => true, 'message' => 'Order status updated successfully']);
        
    } catch (Exception $e) {
        error_log("Update order status error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to update order status'], 500);
    }
}

function cancelOrder($id) {
    try {
        $pdo = getDBConnection();
        
        // Check if order exists and user has permission
        $sql = "SELECT * FROM orders WHERE id = ?";
        $params = [$id];
        
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            requireAuth();
            $sql .= " AND user_id = ?";
            $params[] = $_SESSION['user_id'];
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $order = $stmt->fetch();
        
        if (!$order) {
            sendResponse(['error' => 'Order not found'], 404);
        }
        
        if ($order['status'] === 'cancelled') {
            sendResponse(['error' => 'Order is already cancelled'], 400);
        }
        
        if (in_array($order['status'], ['delivered', 'ready'])) {
            sendResponse(['error' => 'Cannot cancel order that is ready or delivered'], 400);
        }
        
        $stmt = $pdo->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ?");
        $stmt->execute([$id]);
        
        sendResponse(['success' => true, 'message' => 'Order cancelled successfully']);
        
    } catch (Exception $e) {
        error_log("Cancel order error: " . $e->getMessage());
        sendResponse(['error' => 'Failed to cancel order'], 500);
    }
}
?>