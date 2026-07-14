<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
header('Content-Type: application/json');

include_once 'db_config.php';

// Check connection
if (!$con) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Check login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

$user_id = $_SESSION['user_id'];
$coupon_code = isset($_POST['coupon_code']) ? mysqli_real_escape_string($con, trim(strtoupper($_POST['coupon_code']))) : '';

if (empty($coupon_code)) {
    echo json_encode(['success' => false, 'message' => 'Please enter coupon code']);
    exit;
}

// Calculate cart total
$total = 0;
$cart_query = "SELECT c.quantity, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $user_id";
$cart_result = mysqli_query($con, $cart_query);

if (!$cart_result) {
    echo json_encode(['success' => false, 'message' => 'Cart query failed: ' . mysqli_error($con)]);
    exit;
}

while ($row = mysqli_fetch_assoc($cart_result)) {
    $total += ($row['price'] * $row['quantity']);
}

if ($total <= 0) {
    echo json_encode(['success' => false, 'message' => 'Cart is empty']);
    exit;
}

// Check coupon
$coupon_query = "SELECT * FROM coupons WHERE code = '$coupon_code' AND status = 'active'";
$coupon_result = mysqli_query($con, $coupon_query);

if (!$coupon_result) {
    echo json_encode(['success' => false, 'message' => 'Coupon query failed']);
    exit;
}

if (mysqli_num_rows($coupon_result) == 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid coupon code']);
    exit;
}

$coupon = mysqli_fetch_assoc($coupon_result);
$now = date('Y-m-d H:i:s');

if ($now < $coupon['valid_from'] || $now > $coupon['valid_until']) {
    echo json_encode(['success' => false, 'message' => 'Coupon expired']);
    exit;
}

if ($coupon['used_count'] >= $coupon['usage_limit']) {
    echo json_encode(['success' => false, 'message' => 'Coupon usage limit reached']);
    exit;
}

if ($total < $coupon['min_order_amount']) {
    echo json_encode(['success' => false, 'message' => 'Minimum order amount ₹' . $coupon['min_order_amount']]);
    exit;
}

// Calculate discount
$discount = 0;
if ($coupon['discount_type'] == 'percentage') {
    $discount = ($total * $coupon['discount_value'] / 100);
    if ($coupon['max_discount_amount'] && $discount > $coupon['max_discount_amount']) {
        $discount = $coupon['max_discount_amount'];
    }
} else {
    $discount = $coupon['discount_value'];
    if ($discount > $total) {
        $discount = $total;
    }
}

// Save to session
$_SESSION['applied_coupon'] = $coupon;
$_SESSION['discount_amount'] = $discount;
$_SESSION['coupon_id'] = $coupon['id'];

echo json_encode([
    'success' => true,
    'message' => 'Coupon applied! You saved ₹' . number_format($discount, 2),
    'discount' => $discount,
    'final_total' => $total - $discount
]);
exit;
?>