<?php
session_start();
include_once 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit();
}

if (isset($_POST['cart_id'])) {
    $cart_id = (int)$_POST['cart_id'];
    
    $query = "DELETE FROM cart WHERE id = $cart_id AND user_id = " . $_SESSION['user_id'];
    
    if (mysqli_query($con, $query)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to remove']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>