<?php
$conn = new mysqli("localhost", "root", "", "perfume_palace");

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$city = $_POST['city'];
$role = $_POST['role'];

$image_path = "";
if(!empty($_FILES['image']['name'])){
    $image_path = "uploads/" . time() . "_" . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
}

if(!empty($id)){
    // Update logic
    if($image_path != ""){
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, city=?, role=?, image=? WHERE id=?");
        $stmt->bind_param("sssssi", $name, $email, $city, $role, $image_path, $id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, city=?, role=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $email, $city, $role, $id);
    }
} else {
    // Insert logic
    $status = "active";
    $stmt = $conn->prepare("INSERT INTO users (name, email, city, role, image, status) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("ssssss", $name, $email, $city, $role, $image_path, $status);
}

if($stmt->execute()) echo "success";
?>