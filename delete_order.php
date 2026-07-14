<?php
$conn=new mysqli("localhost","root","","perfume_palace");

$id=$_POST['id'];
$conn->query("DELETE FROM orders WHERE id=$id");
?>
