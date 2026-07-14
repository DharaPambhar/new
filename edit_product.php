<?php
$conn = new mysqli("localhost", "root", "", "perfume_palace");

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM products WHERE id=$id");
$row = $res->fetch_assoc();
?>

<form id="editForm" enctype="multipart/form-data">

<input type="hidden" name="product_id" value="<?= $row['id'] ?>">

<input name="name" class="form-control mb-2" value="<?= $row['name'] ?>">
<input name="brand" class="form-control mb-2" value="<?= $row['brand'] ?>">
<input name="price" class="form-control mb-2" value="<?= $row['price'] ?>">
<input name="stock" class="form-control mb-2" value="<?= $row['stock'] ?>">

<select name="status" class="form-control mb-2">
<option <?= $row['status']=="Active"?"selected":"" ?>>Active</option>
<option <?= $row['status']=="Inactive"?"selected":"" ?>>Inactive</option>
</select>

<input type="file" name="image" class="form-control mb-2">

<button class="btn btn-info w-100">Update</button>
</form>