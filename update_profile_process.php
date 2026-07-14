<?php
session_start();
include_once 'db_config.php';

$response = ['status' => 'error', 'message' => 'Invalid request'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    // Capture and sanitize all inputs
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']);
    $gender  = trim($_POST['gender']);
    $dob     = trim($_POST['dob']);
    $city    = trim($_POST['city']);
    $address = trim($_POST['address']);

    if (empty($name) || empty($email)) {
        $response['message'] = 'Name and Email cannot be empty.';
    } else {
        // Execute the database update
        $sql = "UPDATE users SET name=?, email=?, phone=?, gender=?, dob=?, city=?, address=? WHERE user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi", $name, $email, $phone, $gender, $dob, $city, $address, $user_id);

        if ($stmt->execute()) {
            $response['status'] = 'success';
        } else {
            $response['message'] = 'Failed to update database: ' . $conn->error;
        }
        $stmt->close();
    }
}

echo json_encode($response);