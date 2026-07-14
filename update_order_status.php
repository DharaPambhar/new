<?php
$conn=new mysqli("localhost","root","","perfume_palace");

$id=$_POST['id'];
$status=$_POST['status'];

$conn->query("UPDATE orders SET status='$status' WHERE id=$id");
?>