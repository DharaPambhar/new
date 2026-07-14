<?php
session_start();
include_once 'db_config.php';

// check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// DEBUG: check session data
if (
    empty($_SESSION['product_name']) ||
    empty($_SESSION['amount']) ||
    empty($_SESSION['quantity']) ||
    empty($_SESSION['address'])
) {
    die("❌ Session data missing. Order cannot be placed.");
}

$product_name = $_SESSION['product_name'];
$amount       = $_SESSION['amount'];
$quantity     = $_SESSION['quantity'];
$address      = $_SESSION['address'];

$status = "Paid";

// SAFE QUERY (important fix)
$sql = "INSERT INTO orders 
(user_id, product_name, amount, status, quantity, address)
VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    die("❌ Prepare failed: " . mysqli_error($con));
}

mysqli_stmt_bind_param(
    $stmt,
    "isdsis",
    $user_id,
    $product_name,
    $amount,
    $status,
    $quantity,
    $address
);

if (mysqli_stmt_execute($stmt)) {

    // clear session
    unset($_SESSION['product_name']);
    unset($_SESSION['amount']);
    unset($_SESSION['quantity']);
    unset($_SESSION['address']);

    header("Location: orders.php");
    exit();

} else {
    die("❌ Insert failed: " . mysqli_error($con));
}
?>