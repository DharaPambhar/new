<?php
// product_actions.php
session_start();
$conn = new mysqli("localhost", "root", "", "perfume_palace");

if ($conn->connect_error) {
    die(json_encode(['error' => 'Connection failed']));
}

$action = $_POST['action'] ?? '';

// Save Product (Add/Edit)
if($action == 'save_product') {
    $id = $_POST['id'] ?? '';
    $name = $conn->real_escape_string($_POST['name']);
    $brand = $conn->real_escape_string($_POST['brand']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $status = $_POST['status'];
    
    // Handle image upload
    $image = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        $image = $target_dir . time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    }
    
    if(empty($id)) {
        // Insert new product
        if($image) {
            $query = "INSERT INTO products (name, brand, price, stock, status, image) VALUES ('$name', '$brand', $price, $stock, '$status', '$image')";
        } else {
            $query = "INSERT INTO products (name, brand, price, stock, status) VALUES ('$name', '$brand', $price, $stock, '$status')";
        }
    } else {
        // Update existing product
        if($image) {
            $query = "UPDATE products SET name='$name', brand='$brand', price=$price, stock=$stock, status='$status', image='$image' WHERE id=$id";
        } else {
            $query = "UPDATE products SET name='$name', brand='$brand', price=$price, stock=$stock, status='$status' WHERE id=$id";
        }
    }
    
    if($conn->query($query)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => $conn->error]);
    }
}

// Toggle Status
elseif($action == 'toggle_status') {
    $id = intval($_POST['id']);
    $status = $_POST['status'];
    $conn->query("UPDATE products SET status='$status' WHERE id=$id");
    echo json_encode(['success' => true]);
}

// Delete Product
elseif($action == 'delete') {
    $id = intval($_POST['id']);
    $conn->query("DELETE FROM products WHERE id=$id");
    echo json_encode(['success' => true]);
}

// Search Products
elseif($action == 'search_db') {
    $query = $conn->real_escape_string($_POST['query']);
    $result = $conn->query("SELECT * FROM products WHERE name LIKE '%$query%' OR brand LIKE '%$query%'");
    
    while($row = $result->fetch_assoc()) {
        echo '<tr id="row_'.$row['id'].'">';
        echo '<td>#'.$row['id'].'</td>';
        echo '<td><img src="'.$row['image'].'" style="width:40px; height:40px; border-radius:5px; object-fit:cover;"></td>';
        echo '<td><b>'.htmlspecialchars($row['name']).'</b><br><small>'.htmlspecialchars($row['brand']).'</small></td>';
        echo '<td style="color:#06b6d4">₹'.number_format($row['price'],2).'</td>';
        echo '<td>'.$row['stock'].'</td>';
        echo '<td><button class="status '.$row['status'].'" onclick="toggleStatus('.$row['id'].', \''.$row['status'].'\')">'.$row['status'].'</button></td>';
        echo '<td>';
        echo '<button class="btn btn-view" onclick=\'viewProduct('.json_encode($row).')\'>View</button>';
        echo '<button class="btn btn-edit" onclick=\'editProduct('.json_encode($row).')\'>Edit</button>';
        echo '<button class="btn btn-delete" onclick="deleteProduct('.$row['id'].')">Delete</button>';
        echo '</td></tr>';
    }
}
?>