<?php
session_start();
include_once 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit();
}

if (isset($_POST['cart_id']) && isset($_POST['change'])) {
    $cart_id = (int)$_POST['cart_id'];
    $change = (int)$_POST['change'];
    
    // Get current quantity
    $query = "SELECT quantity FROM cart WHERE id = $cart_id AND user_id = " . $_SESSION['user_id'];
    $result = mysqli_query($con, $query);
    
    if ($row = mysqli_fetch_assoc($result)) {
        $new_quantity = $row['quantity'] + $change;
        
        if ($new_quantity <= 0) {
            // Remove item if quantity becomes 0
            mysqli_query($con, "DELETE FROM cart WHERE id = $cart_id");
        } else {
            // Update quantity
            mysqli_query($con, "UPDATE cart SET quantity = $new_quantity WHERE id = $cart_id");
        }
        
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Item not found']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>