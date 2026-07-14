
<?php
$conn = new mysqli("localhost","root","","perfume_palace");

$id = $_POST['id'];

$conn->query("UPDATE orders SET status='delivered' WHERE id=$id");

header("Location: admin_dashboard.php");
?>