<?php
$conn = new mysqli("localhost", "root", "", "perfume_palace");

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM products WHERE id=$id");
$row = $res->fetch_assoc();
?>

<h4><?= $row['name'] ?></h4>

<img src="<?= $row['image'] ?>" width="100%" class="mb-3">

<p><b>Brand:</b> <?= $row['brand'] ?></p>
<p><b>Price:</b> ₹<?= $row['price'] ?></p>
<p><b>Stock:</b> <?= $row['stock'] ?></p>
<p><b>Status:</b> <?= $row['status'] ?></p>