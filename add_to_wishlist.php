<?php
session_start();
include_once 'db_config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please login first']);
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_POST['product_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit();
}

$product_id = (int)$_POST['product_id'];

// Check if already in wishlist
$check_query = "SELECT id FROM wishlist WHERE user_id = $user_id AND product_id = $product_id";
$check_result = mysqli_query($con, $check_query);

if (mysqli_num_rows($check_result) > 0) {
    // Remove from wishlist
    mysqli_query($con, "DELETE FROM wishlist WHERE user_id = $user_id AND product_id = $product_id");
    echo json_encode(['status' => 'removed', 'message' => 'Removed from wishlist']);
} else {
    // Add to wishlist
    $insert_query = "INSERT INTO wishlist (user_id, product_id, created_at) VALUES ($user_id, $product_id, NOW())";
    if (mysqli_query($con, $insert_query)) {
        echo json_encode(['status' => 'success', 'message' => 'Added to wishlist']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error']);
    }
}
?>