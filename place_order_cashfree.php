<?php
session_start();
include_once 'db_config.php';
include_once 'payment_config.php';
include_once 'coupon_functions.php';

ob_start();
header('Content-Type: application/json');

error_reporting(E_ALL);
ini_set('display_errors', 1);

// SESSION CHECK
$user_id = $_SESSION['user_id'] ?? 0;

if ($user_id == 0) {
    echo json_encode(['success' => false, 'message' => 'Session expired']);
    exit;
}

// POST CHECK
if (!isset($_POST['address_type'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

// ADDRESS HANDLE
if ($_POST['address_type'] === 'new') {

    $addr  = mysqli_real_escape_string($con, $_POST['new_address']);
    $city  = mysqli_real_escape_string($con, $_POST['new_city']);
    $state = mysqli_real_escape_string($con, $_POST['new_state']);

    if (empty($addr) || empty($city)) {
        echo json_encode(['success' => false, 'message' => 'Fill address properly']);
        exit;
    }

    mysqli_query($con, "INSERT INTO addresses 
        (user_id, full_name, address_line1, address_line2, city, state) 
        VALUES 
        ('$user_id', 'Customer', '$addr', '$city', '$city', '$state')");

    $final_address = $addr . ", " . $city;

} else {

    $aid = (int)$_POST['address_id'];

    $q = mysqli_query($con, "SELECT * FROM addresses WHERE id=$aid AND user_id=$user_id");

    if (!$q || mysqli_num_rows($q) == 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid address']);
        exit;
    }

    $row = mysqli_fetch_assoc($q);
    $final_address = $row['address_line1'] . ", " . ($row['address_line2'] ?? '');
}

// CART TOTAL + PRODUCTS
$total = 0;
$product_names = [];
$cart_products = []; // Store cart items for order_items

$q = mysqli_query($con, "SELECT p.id as product_id, p.name, c.quantity, p.price 
                         FROM cart c 
                         JOIN products p ON c.product_id = p.id 
                         WHERE c.user_id = $user_id");

while ($r = mysqli_fetch_assoc($q)) {
    $total += ($r['price'] * $r['quantity']);
    $product_names[] = $r['name'] . " (x" . $r['quantity'] . ")";
    $cart_products[] = $r; // Store for order_items
}

if ($total <= 0) {
    echo json_encode(['success' => false, 'message' => 'Cart empty']);
    exit;
}

$product_name = implode(", ", $product_names);

// COUPON DISCOUNT CALCULATION
$coupon_id = isset($_SESSION['coupon_id']) ? $_SESSION['coupon_id'] : null;
$discount_amount = isset($_SESSION['discount_amount']) ? $_SESSION['discount_amount'] : 0;
$final_total = $total - $discount_amount;

// INSERT ORDER
$status = "Pending";
$quantity = 1;

$check_columns = mysqli_query($con, "SHOW COLUMNS FROM orders LIKE 'coupon_id'");
$has_coupon_columns = mysqli_num_rows($check_columns) > 0;

if ($has_coupon_columns) {
    $sql = "INSERT INTO orders 
            (user_id, product_name, amount, coupon_id, discount_amount, final_amount, status, quantity, address, order_date) 
            VALUES 
            ('$user_id', '$product_name', '$total', " . ($coupon_id ? $coupon_id : 'NULL') . ", '$discount_amount', '$final_total', '$status', '$quantity', '$final_address', NOW())";
} else {
    $sql = "INSERT INTO orders 
            (user_id, product_name, amount, status, quantity, address, order_date) 
            VALUES 
            ('$user_id', '$product_name', '$final_total', '$status', '$quantity', '$final_address', NOW())";
}

if (!mysqli_query($con, $sql)) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . mysqli_error($con)
    ]);
    exit;
}

$order_id = mysqli_insert_id($con);

// ========== INSERT ORDER ITEMS (NEW CODE) ==========
// Insert cart items into order_items table
if (count($cart_products) > 0) {
    $order_items_query = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ";
    $values = [];
    
    foreach ($cart_products as $item) {
        $product_id = (int)$item['product_id'];
        $quantity = (int)$item['quantity'];
        $price = (float)$item['price'];
        $values[] = "($order_id, $product_id, $quantity, $price)";
    }
    
    $order_items_query .= implode(", ", $values);
    
    if (!mysqli_query($con, $order_items_query)) {
        // Log error but don't stop payment
        error_log("Order items insertion failed: " . mysqli_error($con));
    }
}

// ========== CLEAR CART AFTER ORDER PLACED ==========
mysqli_query($con, "DELETE FROM cart WHERE user_id = $user_id");

// CASHFREE PAYMENT
$ch = curl_init(CF_API_BASE . '/orders');

$data = [
    "order_id" => "ORD_" . $order_id . "_" . time(),
    "order_amount" => $final_total,
    "order_currency" => "INR",
    "order_note" => "Coupon discount: ₹" . $discount_amount,
    "customer_details" => [
        "customer_id" => "USR_" . $user_id,
        "customer_name" => $_SESSION['user_name'] ?? 'Customer',
        "customer_email" => $_SESSION['user_email'] ?? 'customer@example.com',
        "customer_phone" => "9999999999"
    ],
    "order_meta" => [
        "return_url" => APP_URL . "/order_success.php?order_id=" . $order_id
    ]
];

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_HTTPHEADER => [
        "x-api-version: " . CF_API_VERSION,
        "x-client-id: " . CF_APP_ID,
        "x-client-secret: " . CF_SECRET_KEY,
        "Content-Type: application/json"
    ],
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_TIMEOUT => 30
]);

$response = curl_exec($ch);
$curl_error = curl_error($ch);
curl_close($ch);

if ($curl_error) {
    echo json_encode([
        'success' => false,
        'message' => 'Curl Error: ' . $curl_error
    ]);
    exit;
}

$res = json_decode($response, true);

if (isset($res['payment_session_id'])) {
    $_SESSION['order_coupon_id'] = $coupon_id;
    $_SESSION['order_discount'] = $discount_amount;
    $_SESSION['order_db_id'] = $order_id;
    
    echo json_encode([
        'success' => true,
        'payment_session_id' => $res['payment_session_id'],
        'order_id' => $order_id
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Cashfree error: ' . ($res['message'] ?? 'Unknown error'),
        'debug' => $response
    ]);
}

exit;
?>