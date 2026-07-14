<?php
$conn = new mysqli("localhost", "root", "", "perfume_palace");

$action = $_POST['action'] ?? '';

// GLOBAL SEARCH LOGIC
if($action == 'search_db'){
    $q = mysqli_real_escape_string($conn, $_POST['query']);
    $res = $conn->query("SELECT * FROM products WHERE name LIKE '%$q%' OR brand LIKE '%$q%' LIMIT 10");
    
    if($res->num_rows > 0){
        while($row = $res->fetch_assoc()){
            echo "<tr id='row_{$row['id']}'>
                <td>#{$row['id']}</td>
                <td><img src='{$row['image']}' style='width:40px; height:40px; border-radius:5px; object-fit:cover;'></td>
                <td><b>{$row['name']}</b><br><small>{$row['brand']}</small></td>
                <td style='color:#06b6d4'>₹".number_format($row['price'], 2)."</td>
                <td>{$row['stock']}</td>
                <td><button class='status {$row['status']}' onclick=\"toggleStatus({$row['id']}, '{$row['status']}')\">{$row['status']}</button></td>
                <td>
                    <button class='btn btn-view' onclick='viewProduct(".json_encode($row).")'>View</button>
                    <button class='btn btn-edit' onclick='editProduct(".json_encode($row).")'>Edit</button>
                    <button class='btn btn-delete' onclick='deleteProduct({$row['id']})'>Delete</button>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No products found in database.</td></tr>";
    }
    exit;
}

if($action == 'toggle_status'){
    $conn->query("UPDATE products SET status = '{$_POST['status']}' WHERE id = {$_POST['id']}");
    exit;
}

if($action == 'delete'){
    $conn->query("DELETE FROM products WHERE id = {$_POST['id']}");
    exit;
}

// SAVE PRODUCT (Add/Edit)
if($action == 'save_product'){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $brand = $_POST['brand'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $status = $_POST['status'];

    if(!empty($_FILES['image']['name'])){
        $target = "uploads/" . time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $img_sql = ", image='$target'";
    } else { $img_sql = ""; }

    if($id == ""){
        $conn->query("INSERT INTO products (name, brand, price, stock, status, image) VALUES ('$name', '$brand', '$price', '$stock', '$status', '$target')");
    } else {
        $conn->query("UPDATE products SET name='$name', brand='$brand', price='$price', stock='$stock', status='$status' $img_sql WHERE id=$id");
    }
    exit;
}
?>