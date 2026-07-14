<?php
$conn = new mysqli("localhost", "root", "", "perfume_palace");

$id = $_POST['product_id'];
$name = $_POST['name'];
$brand = $_POST['brand'];
$price = $_POST['price'];
$stock = $_POST['stock'];
$status = $_POST['status'];

// old image
$res = $conn->query("SELECT image FROM products WHERE id=$id");
$row = $res->fetch_assoc();
$image = $row['image'];

if (!empty($_FILES['image']['name'])) {
    $image = "uploads/" . time() . "_" . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], $image);
}

$stmt = $conn->prepare("UPDATE products SET name=?, brand=?, price=?, stock=?, status=?, image=? WHERE id=?");
$stmt->bind_param("ssdissi", $name, $brand, $price, $stock, $status, $image, $id);
$stmt->execute();

echo "success";