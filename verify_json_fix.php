<?php
/**
 * JSON Error Verification Script
 * Test if all endpoints return proper JSON responses
 * 
 * Access at: http://localhost/maitri/verify_json_fix.php
 */

require_once 'config.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>JSON Fix Verification</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f5f5f5; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 20px; border-radius: 5px; }
        h1 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        .test { margin: 20px 0; padding: 15px; border-left: 4px solid #ccc; background: #f9f9f9; }
        .test.pass { border-left-color: #28a745; background: #f0f8f5; }
        .test.fail { border-left-color: #dc3545; background: #fef5f5; }
        .test.warning { border-left-color: #ffc107; background: #fffef0; }
        .result { font-weight: bold; margin: 5px 0; }
        .pass { color: #28a745; }
        .fail { color: #dc3545; }
        .warning { color: #ffc107; }
        pre { background: #f4f4f4; padding: 10px; border-radius: 3px; overflow-x: auto; font-size: 12px; }
        .code { background: #f4f4f4; padding: 10px; border-radius: 3px; font-family: monospace; white-space: pre-wrap; }
    </style>
</head>
<body>
<div class='container'>
    <h1>🔍 JSON Fix Verification Tests</h1>
    <p>Testing if all API endpoints return valid JSON with correct headers...</p>
";

// Test 1: Check API endpoint headers
echo "<div class='test'>";
echo "<h3>Test 1: API Menu Endpoint Headers</h3>";

$headers = @get_headers('http://localhost/maitri/api.php?action=menu', 1);
if ($headers) {
    $contentType = $headers['Content-Type'] ?? $headers['content-type'] ?? 'NOT SET';
    if (strpos($contentType, 'application/json') !== false) {
        echo "<p class='result pass'>✅ Content-Type is correct: " . htmlspecialchars($contentType) . "</p>";
    } else {
        echo "<p class='result fail'>❌ Content-Type is wrong: " . htmlspecialchars($contentType) . "</p>";
    }
} else {
    echo "<p class='result warning'>⚠️  Could not get headers (server may not be running)</p>";
}
echo "</div>";

// Test 2: Check Orders endpoint
echo "<div class='test'>";
echo "<h3>Test 2: Orders Endpoint (without auth)</h3>";
echo "<p>Expected: Authentication error with JSON response</p>";

$ch = curl_init('http://localhost/maitri/orders.php?action=create');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
$response = curl_exec($ch);
$info = curl_getinfo($ch);
curl_close($ch);

if ($response) {
    list($headers_str, $body) = explode("\r\n\r\n", $response, 2);
    
    if (strpos($headers_str, 'application/json') !== false) {
        echo "<p class='result pass'>✅ Content-Type header is JSON</p>";
    } else {
        echo "<p class='result fail'>❌ Content-Type header is not JSON</p>";
        echo "<div class='code'>" . htmlspecialchars(substr($headers_str, 0, 500)) . "</div>";
    }
    
    $json = @json_decode($body, true);
    if ($json !== null) {
        echo "<p class='result pass'>✅ Response body is valid JSON</p>";
        if (isset($json['error'])) {
            echo "<p>Error message: " . htmlspecialchars($json['error']) . "</p>";
        }
    } else {
        echo "<p class='result fail'>❌ Response body is NOT valid JSON</p>";
        echo "<p>Received: " . htmlspecialchars(substr($body, 0, 200)) . "</p>";
    }
} else {
    echo "<p class='result warning'>⚠️  Could not connect to server</p>";
}
echo "</div>";

// Test 3: Check database connection
echo "<div class='test'>";
echo "<h3>Test 3: Database Connection</h3>";

try {
    $pdo = getDBConnection();
    
    // Check menu items
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM menu_items WHERE is_available = 1");
    $result = $stmt->fetch();
    $menuCount = $result['count'];
    
    if ($menuCount > 0) {
        echo "<p class='result pass'>✅ Database connected - Found " . $menuCount . " menu items</p>";
    } else {
        echo "<p class='result warning'>⚠️  Database connected - No available menu items found</p>";
    }
    
    // Check orders table
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM orders");
    $result = $stmt->fetch();
    $orderCount = $result['count'];
    echo "<p>Total orders in database: " . $orderCount . "</p>";
    
} catch (Exception $e) {
    echo "<p class='result fail'>❌ Database error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
echo "</div>";

// Test 4: Check session handling
echo "<div class='test'>";
echo "<h3>Test 4: Session Status</h3>";

if (isset($_SESSION['user_id'])) {
    echo "<p class='result pass'>✅ Session is active</p>";
    echo "<p>Logged in as: " . htmlspecialchars($_SESSION['user_name']) . "</p>";
} else {
    echo "<p class='result warning'>⚠️  No active session (login required for checkout)</p>";
}
echo "</div>";

// Test 5: File permissions
echo "<div class='test'>";
echo "<h3>Test 5: File Permissions</h3>";

$files = [
    'api.php',
    'orders.php',
    'config.php',
    'user panel.php'
];

foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        if (is_readable($path)) {
            echo "<p class='result pass'>✅ " . htmlspecialchars($file) . " is readable</p>";
        } else {
            echo "<p class='result fail'>❌ " . htmlspecialchars($file) . " is not readable</p>";
        }
    } else {
        echo "<p class='result fail'>❌ " . htmlspecialchars($file) . " not found</p>";
    }
}
echo "</div>";

// Summary
echo "<div class='test'>";
echo "<h2>Summary</h2>";
echo "<p>If all tests pass (green), your JSON error should be fixed!</p>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ol>";
echo "<li>Log in to your account</li>";
echo "<li>Add items to cart</li>";
echo "<li>Click 'Checkout'</li>";
echo "<li>Select payment method</li>";
echo "<li>Click 'Place Order'</li>";
echo "<li>Check that order appears in 'My Activity' dashboard</li>";
echo "</ol>";
echo "</div>";

echo "
</div>
</body>
</html>
";
?>
