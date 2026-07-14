<?php
include_once 'db_config.php';

$response = ["success"=>false];

if($_POST['action']=="update"){
    $stmt = $conn->prepare("UPDATE cart SET quantity=? WHERE cart_id=?");
    $stmt->bind_param("ii", $_POST['quantity'], $_POST['cart_id']);
    if($stmt->execute()) $response["success"]=true;
}

if($_POST['action']=="delete"){
    $stmt = $conn->prepare("DELETE FROM cart WHERE cart_id=?");
    $stmt->bind_param("i", $_POST['cart_id']);
    if($stmt->execute()) $response["success"]=true;
}

echo json_encode($response);