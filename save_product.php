
<?php
$conn = new mysqli("localhost","root","","perfume_palace");

$id=$_POST['id'];
$name=$_POST['name'];
$brand=$_POST['brand'];
$price=$_POST['price'];
$quantity=$_POST['quantity'];
$desc=$_POST['description'];

$imageName="";

if($_FILES['image']['name']!=""){
    $imageName=time().$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'],"../uploads/".$imageName);
}

if($id==""){
    $conn->query("INSERT INTO products(name,brand,price,quantity,image,description)
    VALUES('$name','$brand','$price','$quantity','$imageName','$desc')");
}else{
    $conn->query("UPDATE products SET 
    name='$name',brand='$brand',price='$price',quantity='$quantity',description='$desc'
    WHERE id=$id");
}
?>

