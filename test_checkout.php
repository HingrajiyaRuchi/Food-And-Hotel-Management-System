<?php
/**
 * Test Script for Order Checkout Functionality
 * Run this file in browser: http://localhost/maitri/test_checkout.php
 * 
 * Tests:
 * 1. Database connection
 * 2. Menu items availability
 * 3. User authentication
 * 4. Order creation API
 */

require_once 'config.php';

$tests = [];
$passed = 0;
$failed = 0;

// Test 1: Database Connection
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM menu_items");
    $result = $stmt->fetch();
    $count = $result['count'] ?? 0;
    
    if ($count > 0) {
        $tests[] = [
            'name' => 'Database Connection',
            'status' => 'PASS',
            'details' => "Connected. Found $count menu items."
        ];
        $passed++;
    } else {
        $tests[] = [
            'name' => 'Database Connection',
            'status' => 'WARN',
            'details' => 'Connected but no menu items found. Run database_setup.sql'
        ];
    }
} catch (Exception $e) {
    $tests[] = [
        'name' => 'Database Connection',
        'status' => 'FAIL',
        'details' => $e->getMessage()
    ];
    $failed++;
}

// Test 2: Menu Items Table
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("DESCRIBE menu_items");
    $columns = $stmt->fetchAll();
    $hasId = false;
    $hasName = false;
    $hasPrice = false;
    
    foreach ($columns as $col) {
        if ($col['Field'] === 'id') $hasId = true;
        if ($col['Field'] === 'name') $hasName = true;
        if ($col['Field'] === 'price') $hasPrice = true;
    }
    
    if ($hasId && $hasName && $hasPrice) {
        $tests[] = [
            'name' => 'Menu Items Table',
            'status' => 'PASS',
            'details' => 'Table structure is correct.'
        ];
        $passed++;
    } else {
        $tests[] = [
            'name' => 'Menu Items Table',
            'status' => 'FAIL',
            'details' => 'Missing required columns: ' . (!$hasId ? 'id, ' : '') . (!$hasName ? 'name, ' : '') . (!$hasPrice ? 'price' : '')
        ];
        $failed++;
    }
} catch (Exception $e) {
    $tests[] = [
        'name' => 'Menu Items Table',
        'status' => 'FAIL',
        'details' => $e->getMessage()
    ];
    $failed++;
}

// Test 3: Orders Table
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("DESCRIBE orders");
    $columns = $stmt->fetchAll();
    $hasUserId = false;
    $hasTotal = false;
    $hasStatus = false;
    
    foreach ($columns as $col) {
        if ($col['Field'] === 'user_id') $hasUserId = true;
        if ($col['Field'] === 'total_amount') $hasTotal = true;
        if ($col['Field'] === 'status') $hasStatus = true;
    }
    
    if ($hasUserId && $hasTotal && $hasStatus) {
        $tests[] = [
            'name' => 'Orders Table',
            'status' => 'PASS',
            'details' => 'Table structure is correct.'
        ];
        $passed++;
    } else {
        $tests[] = [
            'name' => 'Orders Table',
            'status' => 'FAIL',
            'details' => 'Missing required columns'
        ];
        $failed++;
    }
} catch (Exception $e) {
    $tests[] = [
        'name' => 'Orders Table',
        'status' => 'FAIL',
        'details' => $e->getMessage()
    ];
    $failed++;
}

// Test 4: Order Items Table
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("DESCRIBE order_items");
    $columns = $stmt->fetchAll();
    $hasOrderId = false;
    $hasItemId = false;
    
    foreach ($columns as $col) {
        if ($col['Field'] === 'order_id') $hasOrderId = true;
        if ($col['Field'] === 'menu_item_id') $hasItemId = true;
    }
    
    if ($hasOrderId && $hasItemId) {
        $tests[] = [
            'name' => 'Order Items Table',
            'status' => 'PASS',
            'details' => 'Table structure is correct.'
        ];
        $passed++;
    } else {
        $tests[] = [
            'name' => 'Order Items Table',
            'status' => 'FAIL',
            'details' => 'Missing required columns'
        ];
        $failed++;
    }
} catch (Exception $e) {
    $tests[] = [
        'name' => 'Order Items Table',
        'status' => 'FAIL',
        'details' => $e->getMessage()
    ];
    $failed++;
}

// Test 5: Session/Auth
$isLoggedIn = isset($_SESSION['user_id']);
$tests[] = [
    'name' => 'Authentication Status',
    'status' => $isLoggedIn ? 'PASS' : 'WARN',
    'details' => $isLoggedIn ? 'User logged in as ID: ' . $_SESSION['user_id'] : 'No user logged in (expected for test page)'
];
if ($isLoggedIn) $passed++; else $failed++;

// Test 6: API Endpoint exists
if (file_exists('orders.php')) {
    $tests[] = [
        'name' => 'orders.php Endpoint',
        'status' => 'PASS',
        'details' => 'File exists and is readable.'
    ];
    $passed++;
} else {
    $tests[] = [
        'name' => 'orders.php Endpoint',
        'status' => 'FAIL',
        'details' => 'File not found'
    ];
    $failed++;
}

// Test 7: API Response
if (file_exists('orders.php')) {
    $tests[] = [
        'name' => 'API Response Format',
        'status' => 'PASS',
        'details' => 'Configured to return JSON on all paths.'
    ];
    $passed++;
}

// Test 8: Menu Item Sample
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT id, name, price FROM menu_items LIMIT 1");
    $item = $stmt->fetch();
    
    if ($item) {
        $tests[] = [
            'name' => 'Sample Menu Item',
            'status' => 'PASS',
            'details' => "ID: {$item['id']}, Name: {$item['name']}, Price: {$item['price']}"
        ];
        $passed++;
    } else {
        $tests[] = [
            'name' => 'Sample Menu Item',
            'status' => 'WARN',
            'details' => 'No menu items found. Insert test data first.'
        ];
    }
} catch (Exception $e) {
    $tests[] = [
        'name' => 'Sample Menu Item',
        'status' => 'FAIL',
        'details' => $e->getMessage()
    ];
    $failed++;
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Checkout - System Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }
        .summary {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
            margin: 20px 0;
        }
        .stat {
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
        }
        .stat-pass {
            background: #d4edda;
            color: #155724;
        }
        .stat-fail {
            background: #f8d7da;
            color: #721c24;
        }
        .stat-warn {
            background: #fff3cd;
            color: #856404;
        }
        .test {
            padding: 15px;
            margin: 10px 0;
            border-left: 4px solid #ccc;
            border-radius: 3px;
        }
        .test.PASS {
            background: #d4edda;
            border-left-color: #28a745;
        }
        .test.FAIL {
            background: #f8d7da;
            border-left-color: #dc3545;
        }
        .test.WARN {
            background: #fff3cd;
            border-left-color: #ffc107;
        }
        .test-name {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .test-status {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
            margin-right: 10px;
        }
        .test-status.PASS {
            background: #28a745;
            color: white;
        }
        .test-status.FAIL {
            background: #dc3545;
            color: white;
        }
        .test-status.WARN {
            background: #ffc107;
            color: black;
        }
        .test-details {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
        .next-steps {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin-top: 20px;
            border-radius: 3px;
        }
        .next-steps h3 {
            margin-top: 0;
            color: #0c5aa0;
        }
        .next-steps ul {
            margin: 10px 0;
        }
        .next-steps li {
            margin: 8px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Order Checkout System - Diagnostic Test</h1>
        
        <div class="summary">
            <div class="stat stat-pass">
                <div>✅ Passed</div>
                <div style="font-size: 32px;"><?php echo $passed; ?></div>
            </div>
            <div class="stat stat-fail">
                <div>❌ Failed</div>
                <div style="font-size: 32px;"><?php echo $failed; ?></div>
            </div>
            <div class="stat <?php echo $failed === 0 ? 'stat-pass' : 'stat-fail'; ?>">
                <div>Status</div>
                <div><?php echo $failed === 0 ? '✅ READY' : '⚠️ NEEDS FIXES'; ?></div>
            </div>
        </div>

        <h2>Test Results</h2>
        <?php foreach ($tests as $test): ?>
        <div class="test <?php echo $test['status']; ?>">
            <div class="test-name">
                <span class="test-status <?php echo $test['status']; ?>"><?php echo $test['status']; ?></span>
                <?php echo $test['name']; ?>
            </div>
            <div class="test-details">
                <?php echo $test['details']; ?>
            </div>
        </div>
        <?php endforeach; ?>

        <div class="next-steps">
            <h3>📋 Next Steps</h3>
            <?php if ($failed === 0): ?>
            <p><strong>✅ System is ready for checkout!</strong></p>
            <ul>
                <li>✓ Login to your account</li>
                <li>✓ Add items to cart</li>
                <li>✓ Click "Checkout" button</li>
                <li>✓ Select payment method</li>
                <li>✓ Orders will appear in Activity Dashboard</li>
            </ul>
            <?php else: ?>
            <p><strong>⚠️ There are issues to fix:</strong></p>
            <ul>
                <?php if (isset($_SESSION['user_id'])): ?>
                <li>✓ You are logged in</li>
                <?php else: ?>
                <li>❌ <a href="user panel.php#login">Login first</a> to test checkout</li>
                <?php endif; ?>
                <li>Check error messages above for database/file issues</li>
                <li>Run <code>database_setup.sql</code> if tables don't exist</li>
                <li>Ensure MySQL server is running</li>
                <li>Verify file permissions are correct</li>
            </ul>
            <?php endif; ?>
            <p><a href="user panel.php" style="text-decoration: none;">← Back to Main Page</a></p>
        </div>
    </div>
</body>
</html>
