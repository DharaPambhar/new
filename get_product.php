
<?php
$conn=new mysqli("localhost","root","","perfume_palace");

$id=$_POST['id'];
$r=$conn->query("SELECT * FROM products WHERE id=$id");
$p=$r->fetch_assoc();

if(isset($_POST['view'])){
    echo "Name: ".$p['name']."\nPrice: ₹".$p['price']."\nBrand: ".$p['brand'];
}else{
    echo json_encode($p);
}

