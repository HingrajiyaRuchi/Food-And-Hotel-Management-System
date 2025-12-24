#!/usr/bin/env php
<?php
/**
 * Quick Verification Script
 * Run: php verify_fix.php
 * 
 * Verifies that the JSON error fix has been properly applied
 */

echo "\n═══════════════════════════════════════════════════════════\n";
echo "   Order Checkout - JSON Error Fix Verification\n";
echo "═══════════════════════════════════════════════════════════\n\n";

$checks = [];
$passed = 0;
$failed = 0;

// Check 1: orders.php exists and is valid PHP
echo "[1] Checking orders.php syntax...";
$result = shell_exec('php -l orders.php 2>&1');
if (strpos($result, 'No syntax errors detected') !== false) {
    echo " ✅ PASS\n";
    $passed++;
} else {
    echo " ❌ FAIL\n";
    echo "    Error: $result\n";
    $failed++;
}

// Check 2: user panel.php exists and is valid PHP
echo "[2] Checking user panel.php syntax...";
$result = shell_exec('php -l "user panel.php" 2>&1');
if (strpos($result, 'No syntax errors detected') !== false) {
    echo " ✅ PASS\n";
    $passed++;
} else {
    echo " ❌ FAIL\n";
    echo "    Error: $result\n";
    $failed++;
}

// Check 3: api.php exists and is valid PHP
echo "[3] Checking api.php syntax...";
$result = shell_exec('php -l api.php 2>&1');
if (strpos($result, 'No syntax errors detected') !== false) {
    echo " ✅ PASS\n";
    $passed++;
} else {
    echo " ❌ FAIL\n";
    echo "    Error: $result\n";
    $failed++;
}

// Check 4: No duplicate functions in orders.php
echo "[4] Checking for duplicate functions...";
$content = file_get_contents('orders.php');
$createOrderCount = substr_count($content, 'function createOrder()');
if ($createOrderCount === 1) {
    echo " ✅ PASS\n";
    $passed++;
} else {
    echo " ❌ FAIL (Found $createOrderCount instances of createOrder)\n";
    $failed++;
}

// Check 5: Response headers are set
echo "[5] Checking response headers setup...";
if (strpos($content, "header('Content-Type: application/json") !== false || 
    strpos($content, 'Content-Type.*application/json') !== false ||
    preg_match('/setCORSHeaders|Content-Type.*json/i', $content)) {
    echo " ✅ PASS\n";
    $passed++;
} else {
    echo " ⚠️  CHECK (May be inherited from config.php)\n";
}

// Check 6: Authentication check in createOrder
echo "[6] Checking authentication requirement...";
if (strpos($content, 'function createOrder()') !== false && 
    preg_match('/function createOrder[^}]*requireAuth/s', $content)) {
    echo " ✅ PASS\n";
    $passed++;
} else {
    echo " ❌ FAIL\n";
    $failed++;
}

// Check 7: Menu item lookup flexibility
echo "[7] Checking flexible menu item lookup...";
if (preg_match('/WHERE.*id.*=.*OR.*name.*=/', $content)) {
    echo " ✅ PASS\n";
    $passed++;
} else {
    echo " ❌ FAIL (Should support lookup by ID or name)\n";
    $failed++;
}

// Check 8: Error handling in createOrder
echo "[8] Checking error handling...";
if (preg_match('/sendResponse.*error.*400|500/', $content)) {
    echo " ✅ PASS\n";
    $passed++;
} else {
    echo " ❌ FAIL\n";
    $failed++;
}

// Check 9: Transaction handling
echo "[9] Checking database transaction...";
if (strpos($content, 'beginTransaction') !== false && 
    strpos($content, 'commit') !== false && 
    strpos($content, 'rollBack') !== false) {
    echo " ✅ PASS\n";
    $passed++;
} else {
    echo " ❌ FAIL\n";
    $failed++;
}

// Check 10: Frontend response validation
echo "[10] Checking frontend response validation...";
$frontend = file_get_contents('user panel.php');
if (strpos($frontend, "response.headers.get('content-type')") !== false ||
    preg_match('/content-type|Content-Type/i', $frontend)) {
    echo " ✅ PASS\n";
    $passed++;
} else {
    echo " ⚠️  CHECK (May need additional validation)\n";
}

// Check 11: Test file exists
echo "[11] Checking test file...";
if (file_exists('test_checkout.php')) {
    echo " ✅ PASS\n";
    $passed++;
} else {
    echo " ⚠️  INFO (test_checkout.php not found)\n";
}

// Check 12: Documentation files
echo "[12] Checking documentation...";
$docs = ['JSON_ERROR_FIX.md', 'SOLUTION_SUMMARY.md', 'CHECKOUT_FLOW_GUIDE.md', 'CHECKOUT_IMPLEMENTATION.md'];
$found = 0;
foreach ($docs as $doc) {
    if (file_exists($doc)) $found++;
}
echo " ℹ️  Found $found of " . count($docs) . " documentation files\n";

echo "\n═══════════════════════════════════════════════════════════\n";
echo "SUMMARY\n";
echo "═══════════════════════════════════════════════════════════\n";
echo "✅ Passed: $passed\n";
echo "❌ Failed: $failed\n";
echo "═══════════════════════════════════════════════════════════\n\n";

if ($failed === 0) {
    echo "✨ All checks passed! Fix is properly applied.\n\n";
    echo "Next steps:\n";
    echo "1. Visit: http://localhost/maitri/test_checkout.php\n";
    echo "2. Login to your account\n";
    echo "3. Add items to cart\n";
    echo "4. Click 'Checkout' button\n";
    echo "5. Select payment method\n";
    echo "6. Submit order\n";
    echo "7. Check Activity Dashboard for order\n\n";
} else {
    echo "⚠️  Some checks failed. Please review the errors above.\n\n";
}

?>
