<?php
session_start();
header('Content-Type: application/json');
include_once 'db_config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please login first']);
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;

if ($product_id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid product']);
    exit();
}

// Check if product exists
$check_product = mysqli_query($con, "SELECT id, name, price FROM products WHERE id = $product_id");
if (mysqli_num_rows($check_product) == 0) {
    echo json_encode(['status' => 'error', 'message' => 'Product not found']);
    exit();
}

$product = mysqli_fetch_assoc($check_product);

// Check if product already in cart
$check_cart = mysqli_query($con, "SELECT id, quantity FROM cart WHERE user_id = $user_id AND product_id = $product_id");

if (mysqli_num_rows($check_cart) > 0) {
    // Update existing cart item
    $cart_item = mysqli_fetch_assoc($check_cart);
    $new_quantity = $cart_item['quantity'] + $quantity;
    $update_query = "UPDATE cart SET quantity = $new_quantity WHERE id = " . $cart_item['id'];
    
    if (mysqli_query($con, $update_query)) {
        echo json_encode(['status' => 'success', 'message' => $product['name'] . ' quantity updated in cart!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . mysqli_error($con)]);
    }
} else {
    // Add new cart item
    $insert_query = "INSERT INTO cart (user_id, product_id, quantity, added_at) VALUES ($user_id, $product_id, $quantity, NOW())";
    
    if (mysqli_query($con, $insert_query)) {
        echo json_encode(['status' => 'success', 'message' => $product['name'] . ' added to cart!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . mysqli_error($con)]);
    }
}
?>