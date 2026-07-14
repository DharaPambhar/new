<?php
session_start();
include_once 'db_config.php';

// Set header to JSON so jQuery understands the response
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Session expired"]);
    exit();
}

$user_id = $_SESSION['user_id'];
$name    = $_POST['name'] ?? '';
$line1   = $_POST['line1'] ?? '';
$line2   = $_POST['line2'] ?? '';

// Check if connection exists
if (!$con) {
    echo json_encode(["status" => "error", "message" => "DB Connection Failed"]);
    exit();
}

// Logic: Try to insert, if user_id already exists, update the existing row
$query = "INSERT INTO addresses (user_id, full_name, address_line1, address_line2) 
          VALUES (?, ?, ?, ?) 
          ON DUPLICATE KEY UPDATE 
          full_name = VALUES(full_name), 
          address_line1 = VALUES(address_line1), 
          address_line2 = VALUES(address_line2)";

$stmt = $con->prepare($query);
$stmt->bind_param("isss", $user_id, $name, $line1, $line2);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "name" => htmlspecialchars($name),
        "line1" => htmlspecialchars($line1),
        "line2" => htmlspecialchars($line2)
    ]);
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}
?>