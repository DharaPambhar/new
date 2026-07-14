<?php
$conn=new mysqli("localhost","root","","perfume_palace");

$id=$_POST['id'];
$r=$conn->query("SELECT * FROM orders WHERE id=$id")->fetch_assoc();

echo "
<h3>{$r['product_name']}</h3>
<p>User: {$r['user_id']}</p>
<p>Qty: {$r['quantity']}</p>
<p>Amount: ₹{$r['amount']}</p>
<p>Status: {$r['status']}</p>
<p>Address: {$r['address']}</p>
";
?>