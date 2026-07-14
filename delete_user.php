<?php
$conn = new mysqli("localhost", "root", "", "perfume_palace");

if(isset($_POST['id'])){
    $id = $_POST['id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo "deleted";
}
?>