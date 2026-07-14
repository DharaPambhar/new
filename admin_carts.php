<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "perfume_palace");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get selected user
$selected_user = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Get all users
$users_query = "SELECT id, name, email FROM users WHERE role != 'admin' OR role IS NULL ORDER BY name ASC";
$users_result = $conn->query($users_query);

$cart_items = [];
$selected_user_name = '';

if ($selected_user > 0) {
    $user_query = $conn->query("SELECT name FROM users WHERE id = $selected_user");
    $user_data = $user_query->fetch_assoc();
    $selected_user_name = $user_data['name'] ?? 'User';
    
    $cart_query = "SELECT cart.id as cart_id, cart.quantity, products.id as product_id, products.name, products.price, products.image, products.brand, products.status 
                   FROM cart 
                   INNER JOIN products ON cart.product_id = products.id 
                   WHERE cart.user_id = $selected_user";
    
    if (!empty($search)) {
        $search = mysqli_real_escape_string($conn, $search);
        $cart_query .= " AND products.name LIKE '%$search%'";
    }
    
    $cart_result = $conn->query($cart_query);
    if ($cart_result && $cart_result->num_rows > 0) {
        while($item = $cart_result->fetch_assoc()) {
            $cart_items[] = $item;
        }
    }
}

// Handle remove item from cart (Remove from Cart - keep this)
if (isset($_GET['remove_cart']) && $selected_user > 0) {
    $cart_id = (int)$_GET['remove_cart'];
    $conn->query("DELETE FROM cart WHERE id = $cart_id");
    header("Location: admin_carts.php?user_id=$selected_user");
    exit();
}

// Handle edit product
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_product'])) {
    $edit_id = (int)$_POST['product_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = (float)$_POST['price'];
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $update_query = "UPDATE products SET name='$name', price=$price, brand='$brand', status='$status' WHERE id=$edit_id";
    $conn->query($update_query);
    header("Location: admin_carts.php?user_id=$selected_user");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Carts | Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #0f172a; color: #e2e8f0; }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 30px; }
        
        .header {
            background: linear-gradient(135deg, #06b6d4, #0891b2);
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .header h1 { font-size: 2rem; margin-bottom: 10px; }
        .header p { opacity: 0.9; }
        
        .back-btn {
            display: inline-block;
            background: #1e293b;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            margin-bottom: 20px;
        }
        
        .back-btn:hover { background: #334155; }
        
        .user-selector {
            background: #1e293b;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        
        .user-selector .form-group {
            flex: 1;
            min-width: 200px;
        }
        
        .user-selector label {
            display: block;
            margin-bottom: 8px;
            color: #06b6d4;
            font-weight: bold;
        }
        
        .user-selector select, .user-selector input {
            width: 100%;
            padding: 10px 15px;
            border-radius: 8px;
            border: 1px solid #334155;
            background: #0f172a;
            color: white;
        }
        
        .user-selector button {
            background: #06b6d4;
            color: #0f172a;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .user-selector button:hover { background: #0891b2; }
        
        .selected-info {
            background: #1e293b;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #06b6d4;
        }
        
        .table-container {
            background: #1e293b;
            border-radius: 12px;
            overflow-x: auto;
            padding: 20px;
        }
        
        table { width: 100%; border-collapse: collapse; }
        th { background: #06b6d4; color: #0f172a; padding: 12px; text-align: center; }
        td { padding: 12px; text-align: center; border-bottom: 1px solid #334155; }
        
        .product-img {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            object-fit: cover;
            margin-right: 10px;
            vertical-align: middle;
        }
        
        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            margin: 0 3px;
            display: inline-block;
            cursor: pointer;
            border: none;
        }
        .btn-view { background: #22c55e; color: white; }
        .btn-edit { background: #f59e0b; color: white; }
        .btn-remove { background: #ef4444; color: white; }
        
        .btn-view:hover, .btn-edit:hover, .btn-remove:hover { opacity: 0.8; transform: scale(1.02); }
        
        .empty-state {
            text-align: center;
            padding: 60px;
            color: #94a3b8;
        }
        
        .empty-state i { font-size: 60px; margin-bottom: 20px; }
        
        .total-box {
            text-align: right;
            padding: 20px;
            font-size: 1.2rem;
            font-weight: bold;
            border-top: 1px solid #334155;
            margin-top: 20px;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: #1e293b;
            padding: 30px;
            border-radius: 15px;
            width: 500px;
            max-width: 90%;
            border-top: 4px solid #06b6d4;
        }
        .modal-content h3 { margin-bottom: 20px; color: #06b6d4; }
        .modal-content input, .modal-content select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #334155;
            background: #0f172a;
            color: white;
        }
        .modal-content button {
            background: #06b6d4;
            color: #0f172a;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
        }
        .close-modal {
            float: right;
            font-size: 24px;
            cursor: pointer;
            color: #94a3b8;
        }
        .close-modal:hover { color: white; }
        
        @media (max-width: 768px) {
            .container { padding: 15px; }
            .user-selector { flex-direction: column; }
        }
    </style>
</head>
<body>
    <?php include 'admin_sidebar.php'; ?>
    
    <div style="margin-left: 250px;">
        <div class="container">
            <a href="admin_dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
            
            <div class="header">
                <h1><i class="fas fa-shopping-cart"></i> User Carts</h1>
                <p>View and manage products in users' shopping carts</p>
            </div>
            
            <div class="user-selector">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Select User:</label>
                    <form method="GET" action="admin_carts.php" style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <select name="user_id" style="flex: 1;">
                            <option value="">-- Select User --</option>
                            <?php 
                            if($users_result && $users_result->num_rows > 0) {
                                $users_result->data_seek(0);
                                while($user = $users_result->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $user['id']; ?>" <?php echo $selected_user == $user['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($user['name']) . ' (' . htmlspecialchars($user['email']) . ')'; ?>
                                </option>
                            <?php endwhile; } ?>
                        </select>
                        <button type="submit"><i class="fas fa-eye"></i> View Cart</button>
                    </form>
                </div>
            </div>
            
            <?php if($selected_user > 0): ?>
                <div class="selected-info">
                    <i class="fas fa-shopping-cart"></i> Showing cart for: <strong><?php echo htmlspecialchars($selected_user_name); ?></strong>
                </div>
                
                <div class="table-container">
                    <?php if(count($cart_items) > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $total = 0;
                                foreach($cart_items as $item): 
                                    $subtotal = $item['price'] * $item['quantity'];
                                    $total += $subtotal;
                                ?>
                                <tr>
                                    <td>
                                        <img src="<?php echo !empty($item['image']) ? $item['image'] : 'https://via.placeholder.com/50'; ?>" class="product-img" onerror="this.src='https://via.placeholder.com/50'">
                                        <?php echo htmlspecialchars($item['name']); ?>
                                     </div>
                                    <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>₹<?php echo number_format($subtotal, 2); ?></td>
                                    <td>
                                        <button onclick="viewProduct(<?php echo $item['product_id']; ?>)" class="btn btn-view">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                        <button onclick="editProduct(<?php echo $item['product_id']; ?>)" class="btn btn-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <a href="admin_carts.php?user_id=<?php echo $selected_user; ?>&remove_cart=<?php echo $item['cart_id']; ?>" class="btn btn-remove" onclick="return confirm('Remove this item from cart?')">
                                            <i class="fas fa-trash"></i> Remove from Cart
                                        </a>
                                     </div>
                                </div>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div class="total-box">
                            <strong>Total: ₹<?php echo number_format($total, 2); ?></strong>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-shopping-cart"></i>
                            <h3>Cart is empty for <?php echo htmlspecialchars($selected_user_name); ?>!</h3>
                            <p>This user has no items in cart</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <div class="empty-state">
                        <i class="fas fa-user"></i>
                        <h3>Please select a user to view cart</h3>
                        <p>Choose a user from the dropdown above</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- View Product Modal -->
    <div id="viewModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('viewModal')">&times;</span>
            <h3><i class="fas fa-eye"></i> Product Details</h3>
            <div id="viewProductData" style="text-align:center;"></div>
        </div>
    </div>

    <!-- Edit Product Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('editModal')">&times;</span>
            <h3><i class="fas fa-edit"></i> Edit Product</h3>
            <form method="POST" action="admin_carts.php?user_id=<?php echo $selected_user; ?>" id="editForm">
                <input type="hidden" name="product_id" id="edit_product_id">
                <input type="hidden" name="edit_product" value="1">
                <label>Product Name</label>
                <input type="text" name="name" id="edit_name" required>
                <label>Brand</label>
                <input type="text" name="brand" id="edit_brand">
                <label>Price (₹)</label>
                <input type="number" name="price" id="edit_price" step="0.01" required>
                <label>Status</label>
                <select name="status" id="edit_status">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
                <button type="submit"><i class="fas fa-save"></i> Save Changes</button>
            </form>
        </div>
    </div>

    <script>
        function viewProduct(id) {
            fetch('get_product_details.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('viewProductData').innerHTML = `
                        <img src="${data.image || 'https://via.placeholder.com/150'}" style="width:150px; border-radius:10px; margin-bottom:15px;" onerror="this.src='https://via.placeholder.com/150'">
                        <p><strong>Name:</strong> ${data.name}</p>
                        <p><strong>Brand:</strong> ${data.brand || 'N/A'}</p>
                        <p><strong>Price:</strong> ₹${parseFloat(data.price).toFixed(2)}</p>
                        <p><strong>Status:</strong> ${data.status || 'Active'}</p>
                    `;
                    document.getElementById('viewModal').style.display = 'flex';
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading product details');
                });
        }
        
        function editProduct(id) {
            fetch('get_product_details.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_product_id').value = data.id;
                    document.getElementById('edit_name').value = data.name;
                    document.getElementById('edit_brand').value = data.brand || '';
                    document.getElementById('edit_price').value = data.price;
                    document.getElementById('edit_status').value = data.status || 'Active';
                    document.getElementById('editModal').style.display = 'flex';
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading product details');
                });
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>