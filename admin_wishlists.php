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

$wishlist_items = [];
$selected_user_name = '';

if ($selected_user > 0) {
    $user_query = $conn->query("SELECT name FROM users WHERE id = $selected_user");
    $user_data = $user_query->fetch_assoc();
    $selected_user_name = $user_data['name'] ?? 'User';
    
    $wishlist_query = "SELECT wishlist.id as wish_id, products.* 
                      FROM wishlist 
                      JOIN products ON wishlist.product_id = products.id 
                      WHERE wishlist.user_id = $selected_user";
    
    if (!empty($search)) {
        $search = mysqli_real_escape_string($conn, $search);
        $wishlist_query .= " AND products.name LIKE '%$search%'";
    }
    
    $wishlist_query .= " ORDER BY wishlist.created_at DESC";
    $wishlist_result = $conn->query($wishlist_query);
    
    if ($wishlist_result && $wishlist_result->num_rows > 0) {
        while($item = $wishlist_result->fetch_assoc()) {
            $wishlist_items[] = $item;
        }
    }
}

// Handle remove item from wishlist
if (isset($_GET['remove_wish']) && $selected_user > 0) {
    $wish_id = (int)$_GET['remove_wish'];
    $conn->query("DELETE FROM wishlist WHERE id = $wish_id");
    header("Location: admin_wishlists.php?user_id=$selected_user");
    exit();
}

// Handle move to cart
if (isset($_GET['move_to_cart']) && $selected_user > 0) {
    $wish_id = (int)$_GET['move_to_cart'];
    
    // Get product_id from wishlist
    $wish_query = $conn->query("SELECT product_id FROM wishlist WHERE id = $wish_id");
    if ($wish_data = $wish_query->fetch_assoc()) {
        $product_id = $wish_data['product_id'];
        
        // Check if already in cart
        $check_cart = $conn->query("SELECT id, quantity FROM cart WHERE user_id = $selected_user AND product_id = $product_id");
        if ($check_cart->num_rows > 0) {
            $cart_item = $check_cart->fetch_assoc();
            $conn->query("UPDATE cart SET quantity = quantity + 1 WHERE id = " . $cart_item['id']);
        } else {
            $conn->query("INSERT INTO cart (user_id, product_id, quantity) VALUES ($selected_user, $product_id, 1)");
        }
        
        // Remove from wishlist
        $conn->query("DELETE FROM wishlist WHERE id = $wish_id");
        $_SESSION['admin_msg'] = "Product moved to cart successfully!";
    }
    header("Location: admin_wishlists.php?user_id=$selected_user");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Wishlists | Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #0f172a; color: #e2e8f0; }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 30px; }
        
        .header {
            background: linear-gradient(135deg, #ec4899, #db2777);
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
            color: #ec4899;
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
            background: #ec4899;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .user-selector button:hover { background: #db2777; }
        
        .selected-info {
            background: #1e293b;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #ec4899;
        }
        
        .table-container {
            background: #1e293b;
            border-radius: 12px;
            overflow-x: auto;
            padding: 20px;
        }
        
        table { width: 100%; border-collapse: collapse; }
        th { background: #ec4899; color: white; padding: 12px; text-align: center; }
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
        .btn-move { background: #f59e0b; color: white; }
        .btn-remove { background: #ef4444; color: white; }
        
        .btn-view:hover, .btn-move:hover, .btn-remove:hover { opacity: 0.8; transform: scale(1.02); }
        
        .empty-state {
            text-align: center;
            padding: 60px;
            color: #94a3b8;
        }
        
        .empty-state i { font-size: 60px; margin-bottom: 20px; }
        
        .alert-msg {
            background: #22c55e;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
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
            border-top: 4px solid #ec4899;
        }
        .modal-content h3 { margin-bottom: 20px; color: #ec4899; }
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
                <h1><i class="fas fa-heart"></i> User Wishlists</h1>
                <p>View and manage products in users' wishlists</p>
            </div>
            
            <?php if(isset($_SESSION['admin_msg'])): ?>
                <div class="alert-msg">
                    <i class="fas fa-check-circle"></i> <?php echo $_SESSION['admin_msg']; unset($_SESSION['admin_msg']); ?>
                </div>
            <?php endif; ?>
            
            <div class="user-selector">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Select User:</label>
                    <form method="GET" action="admin_wishlists.php" style="display: flex; gap: 10px; flex-wrap: wrap;">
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
                        <button type="submit"><i class="fas fa-eye"></i> View Wishlist</button>
                    </form>
                </div>
            </div>
            
            <?php if($selected_user > 0): ?>
                <div class="selected-info">
                    <i class="fas fa-heart"></i> Showing wishlist for: <strong><?php echo htmlspecialchars($selected_user_name); ?></strong>
                </div>
                
                <div class="table-container">
                    <?php if(count($wishlist_items) > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($wishlist_items as $item): ?>
                                <tr>
                                    <td>
                                        <img src="<?php echo !empty($item['image']) ? $item['image'] : 'https://via.placeholder.com/50'; ?>" class="product-img" onerror="this.src='https://via.placeholder.com/50'">
                                        <?php echo htmlspecialchars($item['name']); ?>
                                     </div>
                                    <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                    <td>
                                        <button onclick="viewProduct(<?php echo $item['id']; ?>)" class="btn btn-view">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                        <a href="admin_wishlists.php?user_id=<?php echo $selected_user; ?>&move_to_cart=<?php echo $item['wish_id']; ?>" class="btn btn-move" onclick="return confirm('Move this product to cart?')">
                                            <i class="fas fa-cart-plus"></i> Move to Cart
                                        </a>
                                        <a href="admin_wishlists.php?user_id=<?php echo $selected_user; ?>&remove_wish=<?php echo $item['wish_id']; ?>" class="btn btn-remove" onclick="return confirm('Remove this item from wishlist?')">
                                            <i class="fas fa-trash"></i> Remove
                                        </a>
                                     </div>
                                </div>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-heart-broken"></i>
                            <h3>Wishlist is empty for <?php echo htmlspecialchars($selected_user_name); ?>!</h3>
                            <p>This user has no items in wishlist</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <div class="empty-state">
                        <i class="fas fa-user"></i>
                        <h3>Please select a user to view wishlist</h3>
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

    <script>
        function viewProduct(id) {
            console.log('Viewing product ID:', id);
            
            fetch('get_product_details.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    console.log('Product data:', data);
                    
                    if(data.error) {
                        alert('Error: ' + data.error);
                        return;
                    }
                    
                    document.getElementById('viewProductData').innerHTML = `
                        <img src="${data.image || 'https://via.placeholder.com/150'}" style="width:150px; border-radius:10px; margin-bottom:15px;" onerror="this.src='https://via.placeholder.com/150'">
                        <p><strong>Name:</strong> ${data.name}</p>
                        <p><strong>Brand:</strong> ${data.brand || 'N/A'}</p>
                        <p><strong>Price:</strong> ₹${parseFloat(data.price).toFixed(2)}</p>
                        <p><strong>Status:</strong> ${data.status || 'Active'}</p>
                        <p><strong>Stock:</strong> ${data.stock || '0'}</p>
                    `;
                    document.getElementById('viewModal').style.display = 'flex';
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
        
        // Auto-hide alert message after 3 seconds
        setTimeout(function() {
            const alertMsg = document.querySelector('.alert-msg');
            if(alertMsg) {
                setTimeout(function() {
                    alertMsg.style.display = 'none';
                }, 3000);
            }
        }, 100);
    </script>
</body>
</html>