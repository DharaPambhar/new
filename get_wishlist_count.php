<?php
session_start();
include_once 'db_config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'count' => 0]);
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT COUNT(*) as total FROM wishlist WHERE user_id = $user_id";
$result = mysqli_query($con, $query);
$data = mysqli_fetch_assoc($result);

echo json_encode(['status' => 'success', 'count' => $data['total']]);
?>