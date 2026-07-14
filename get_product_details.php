<?php
session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$conn = new mysqli("localhost", "root", "", "perfume_palace");

if ($conn->connect_error) {
    echo json_encode(['error' => 'Connection failed']);
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = $conn->query("SELECT id, name, price, image, brand, status FROM products WHERE id = $id");

if ($query && $query->num_rows > 0) {
    $product = $query->fetch_assoc();
    echo json_encode($product);
} else {
    echo json_encode(['error' => 'Product not found']);
}
?>