<?php
session_start();

// Debug - જુઓ કે session છે કે નહીં
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// જો admin હોય અને user dashboard પર આવે તો admin dashboard મોકલો
if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){
    header("Location: admin_dashboard.php");
    exit();
}

include 'db_config.php';

$user_id = $_SESSION['user_id'];

// Get page parameter (cart, wishlist, or default dashboard)
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

/* ===============================
    FETCH USER DETAILS
================================ */
$user_stmt = $con->prepare("SELECT name, email, image FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user_data = $user_result->fetch_assoc();
$user_stmt->close();

if (!$user_data) {
    $user_data = [
        'name' => 'User',
        'email' => 'user@example.com',
        'image' => ''
    ];
}

/* ===============================
    FETCH STATS
================================ */
// Cart Count
$cart_stmt = $con->prepare("SELECT COUNT(*) AS total FROM cart WHERE user_id = ?");
$cart_stmt->bind_param("i", $user_id);
$cart_stmt->execute();
$cart_result = $cart_stmt->get_result();
$cart_row = $cart_result->fetch_assoc();
$total_cart = $cart_row ? ($cart_row['total'] ?? 0) : 0;
$cart_stmt->close();

// Wishlist Count
$wish_stmt = $con->prepare("SELECT COUNT(*) AS total FROM wishlist WHERE user_id = ?");
$wish_stmt->bind_param("i", $user_id);
$wish_stmt->execute();
$wish_result = $wish_stmt->get_result();
$wish_row = $wish_result->fetch_assoc();
$total_wishlist = $wish_row ? ($wish_row['total'] ?? 0) : 0;
$wish_stmt->close();

/* ===============================
    FETCH NOTIFICATIONS (for dashboard home)
================================ */
$notif_stmt = $con->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 3");
$notif_stmt->bind_param("i", $user_id);
$notif_stmt->execute();
$dash_notifications = $notif_stmt->get_result();
$notif_stmt->close();

// Profile image logic
$profile_pic = (!empty($user_data['image']) && $user_data['image'] != 'default.png' && $user_data['image'] != null) 
    ? "uploads/" . $user_data['image'] 
    : "https://cdn-icons-png.flaticon.com/512/3135/3135715.png";

// Handle wishlist remove action
if (isset($_GET['remove_wish'])) {
    $remove_id = (int)$_GET['remove_wish'];
    mysqli_query($con, "DELETE FROM wishlist WHERE id = $remove_id AND user_id = $user_id");
    header("Location: dashboard.php?page=wishlist");
    exit();
}

// Handle add to cart from wishlist
if (isset($_GET['add_wish_to_cart'])) {
    $wish_id = (int)$_GET['add_wish_to_cart'];
    $wish_item = mysqli_query($con, "SELECT product_id FROM wishlist WHERE id = $wish_id AND user_id = $user_id");
    if ($wish_data = mysqli_fetch_assoc($wish_item)) {
        $product_id = $wish_data['product_id'];
        
        // Check if already in cart
        $check_cart = mysqli_query($con, "SELECT id, quantity FROM cart WHERE user_id = $user_id AND product_id = $product_id");
        if (mysqli_num_rows($check_cart) > 0) {
            $cart_item = mysqli_fetch_assoc($check_cart);
            mysqli_query($con, "UPDATE cart SET quantity = quantity + 1 WHERE id = " . $cart_item['id']);
        } else {
            mysqli_query($con, "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, 1)");
        }
        
        // Remove from wishlist after adding to cart
        mysqli_query($con, "DELETE FROM wishlist WHERE id = $wish_id AND user_id = $user_id");
        $_SESSION['wishlist_msg'] = "Product moved to cart successfully!";
    }
    header("Location: dashboard.php?page=wishlist");
    exit();
}

// Handle remove from cart
if (isset($_GET['remove_cart'])) {
    $cart_id = (int)$_GET['remove_cart'];
    mysqli_query($con, "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");
    header("Location: dashboard.php?page=cart");
    exit();
}

// Fetch cart items
$cart_query = "SELECT cart.id as cart_id, cart.quantity, products.id as product_id, products.name, products.price, products.image 
              FROM cart 
              JOIN products ON cart.product_id = products.id 
              WHERE cart.user_id = $user_id";
$cart_result = mysqli_query($con, $cart_query);

// Fetch wishlist items
$wishlist_query = "SELECT wishlist.id as wish_id, products.* 
                  FROM wishlist 
                  JOIN products ON wishlist.product_id = products.id 
                  WHERE wishlist.user_id = $user_id 
                  ORDER BY wishlist.created_at DESC";
$wishlist_result = mysqli_query($con, $wishlist_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Perfume Palace</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root { 
            --primary: #3a86ff; 
            --bg: #0a192f; 
            --sidebar-bg: #030a15; 
            --border: rgba(255, 255, 255, 0.08); 
            --text-muted: #8a99af; 
        }

        body { 
            margin: 0; 
            padding: 0;
            font-family: 'Inter', sans-serif; 
            background: var(--bg); 
            color: #fff; 
            display: flex; 
            min-height: 100vh;
        }

        /* --- SIDEBAR STYLES --- */
        .sidebar { 
            width: 260px; 
            height: 100vh; 
            position: fixed; 
            top: 0; 
            left: 0;
            background: var(--sidebar-bg); 
            border-right: 1px solid var(--border); 
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            scrollbar-width: thin;
            z-index: 1000;
        }

        .sidebar::-webkit-scrollbar { width: 5px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }

        .profile { 
            text-align: center; 
            padding: 30px 20px; 
            border-bottom: 1px solid var(--border); 
        }

        .profile img { 
            width: 75px;
            height: 75px; 
            border-radius: 50%; 
            border: 2px solid var(--primary); 
            object-fit: cover; 
            margin-bottom: 12px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .profile h4 { margin: 5px 0; font-size: 1rem; color: #fff; }
        .profile p { color: var(--text-muted); font-size: 0.75rem; margin: 0; }

        .menu { padding: 20px 15px; flex-grow: 1; }

        .menu a { 
            display: flex; 
            align-items: center;
            padding: 12px 15px; 
            color: var(--text-muted); 
            text-decoration: none; 
            border-radius: 10px; 
            margin-bottom: 5px; 
            transition: 0.3s;
            font-size: 0.9rem;
        }

        .menu a i { width: 25px; margin-right: 10px; }
        .menu a:hover, .menu a.active { 
            background: rgba(255,255,255,0.08); 
            color: #fff; 
        }

        .menu a.active { 
            border-left: 4px solid var(--primary); 
            border-radius: 0 10px 10px 0; 
        }

        .logout { color: #ff5e5e !important; margin-top: auto; padding: 20px 15px; }

        /* --- MAIN CONTENT STYLES --- */
        .main-content { 
            margin-left: 260px; 
            padding: 40px; 
            width: calc(100% - 260px); 
            box-sizing: border-box;
        }

        .card { 
            background: rgba(255, 255, 255, 0.03); 
            padding: 30px; 
            border-radius: 20px; 
            border: 1px solid var(--border); 
            margin-bottom: 25px; 
        }

        h2 { font-size: 2rem; margin-bottom: 10px; font-weight: 700; }
        h3 { font-size: 1.25rem; margin-bottom: 15px; }

        .stat-box {
            background: rgba(255,255,255,0.02); 
            padding: 20px; 
            border-radius: 15px; 
            border-left: 4px solid var(--primary);
            flex: 1;
        }

        .stat-box small { color: var(--text-muted); letter-spacing: 1px; font-weight: 600; }
        .stat-box h3 { margin: 10px 0 0; font-size: 1.8rem; }

        .notif-item { 
            padding: 15px 0; 
            border-bottom: 1px solid var(--border); 
        }
        .notif-item:last-child { border-bottom: none; }
        
        .btn-view-all {
            color: var(--primary); 
            text-decoration: none; 
            font-size: 14px; 
            display: inline-block; 
            margin-top: 15px;
            font-weight: 500;
        }
        .btn-view-all:hover { text-decoration: underline; }

        /* Table Styles for Cart & Wishlist */
        .table-container {
            background: rgba(255,255,255,0.05);
            border-radius: 15px;
            overflow-x: auto;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            text-align: left;
            padding: 12px 15px;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border);
        }
        td {
            padding: 15px;
            border-bottom: 1px solid var(--border);
        }
        .product-img {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            object-fit: cover;
            margin-right: 10px;
            vertical-align: middle;
        }
        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-danger {
            background: #ff4d4d;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
        }
        .empty-state {
            text-align: center;
            padding: 60px;
            color: var(--text-muted);
        }
        .empty-state i {
            font-size: 60px;
            margin-bottom: 20px;
        }
        .badge-count {
            background: var(--primary);
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 11px;
            margin-left: 8px;
        }
        .wishlist-badge {
            background: #dc3545;
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 11px;
            margin-left: 8px;
        }
        .total-amount {
            text-align: right;
            padding: 20px;
            font-size: 1.3rem;
            font-weight: bold;
            color: var(--primary);
        }
    </style>
</head>
<body>
    <?php include_once 'sidebar1.php'; ?>
<!-- 
<div class="sidebar">
    <div class="profile">
        <img src="<?php echo $profile_pic . '?t=' . time(); ?>" alt="Profile">
        <h4><?php echo htmlspecialchars($user_data['name'] ?? 'User'); ?></h4>
        <p><?php echo htmlspecialchars($user_data['email'] ?? ''); ?></p>
    </div>

    <div class="menu">
        <a href="dashboard.php?page=dashboard" class="<?php echo $page == 'dashboard' ? 'active' : ''; ?>">
            <i class="fas fa-home"></i> Home
        </a>
        <a href="cart.php" class="<?php echo $page == 'cart' ? 'active' : ''; ?>">
            <i class="fas fa-shopping-cart"></i> My Cart
            <?php if($total_cart > 0): ?>
                <span class="badge-count"><?php echo $total_cart; ?></span>
            <?php endif; ?>
        </a>
        <a href="wishlist.php?page=wishlist" class="<?php echo $page == 'wishlist' ? 'active' : ''; ?>">
            <i class="fas fa-heart"></i> Wishlist
            <?php if($total_wishlist > 0): ?>
                <span class="wishlist-badge"><?php echo $total_wishlist; ?></span>
            <?php endif; ?>
        </a>
        <a href="profile.php"><i class="fas fa-user"></i> My Profile</a>
        <a href="address.php"><i class="fas fa-map-marker-alt"></i> Address</a>
        <a href="notifications.php"><i class="fas fa-bell"></i> Notifications</a>
        <a href="editProfile.php"><i class="fas fa-edit"></i> Edit Profile</a>
        <a href="index.php"><i class="fas fa-globe"></i> View Website</a>
        <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
        <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div> -->

<div class="main-content">
    <?php if($page == 'dashboard'): ?>
        <!-- DASHBOARD HOME PAGE -->
        <div class="card">
            <h2>Welcome, <?php echo htmlspecialchars($user_data['name'] ?? 'User'); ?>! 👋</h2>
            <p style="color: var(--text-muted);">Manage your luxury collection and orders here.</p>
            
            <div style="display:flex; gap:20px; margin-top:25px;">
                <div class="stat-box">
                    <small>ITEMS IN CART</small>
                    <h3><?php echo $total_cart; ?></h3>
                </div>
                <div class="stat-box">
                    <small>WISHLIST ITEMS</small>
                    <h3><?php echo $total_wishlist; ?></h3>
                </div>
            </div>
        </div>

        <div class="card">
            <h3>Recent Notifications</h3>
            <div style="margin-top:10px;">
                <?php if($dash_notifications && $dash_notifications->num_rows > 0): ?>
                    <?php while($row = $dash_notifications->fetch_assoc()): ?>
                        <div class="notif-item">
                            <strong style="color:var(--primary);"><?php echo htmlspecialchars($row['title'] ?? ''); ?></strong>
                            <p style="margin:5px 0; font-size:14px; color:#cbd5e1;"><?php echo htmlspecialchars($row['message'] ?? ''); ?></p>
                            <small style="color:var(--text-muted);"><?php echo date("d M, h:i A", strtotime($row['created_at'] ?? 'now')); ?></small>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color:var(--text-muted); padding: 10px 0;">No new notifications found.</p>
                <?php endif; ?>
            </div>
            <a href="notifications.php" class="btn-view-all">View All Notifications →</a>
        </div>

    <?php elseif($page == 'cart'): ?>
        <!-- CART PAGE IN DASHBOARD -->
        <h2><i class="fas fa-shopping-cart"></i> My Cart</h2>
        
        <div class="table-container">
            <?php if(mysqli_num_rows($cart_result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total = 0;
                        while($item = mysqli_fetch_assoc($cart_result)): 
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        ?>
                        <tr>
                            <td>
                                <img src="<?php echo !empty($item['image']) ? $item['image'] : 'https://via.placeholder.com/50'; ?>" class="product-img">
                                <?php echo htmlspecialchars($item['name']); ?>
                             </div>
                            <td>₹<?php echo number_format($item['price'], 2); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td>₹<?php echo number_format($subtotal, 2); ?></td>
                            <td>
                                <a href="dashboard.php?page=cart&remove_cart=<?php echo $item['cart_id']; ?>" class="btn-danger" onclick="return confirm('Remove this item?')">
                                    <i class="fas fa-trash"></i> Remove
                                </a>
                             </div>
                        </div>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <div class="total-amount">
                    Total: ₹<?php echo number_format($total, 2); ?>
                </div>
                <div style="text-align: right; margin-top: 20px;">
                    <a href="checkout.php" class="btn-primary" style="padding: 10px 20px;">
                        <i class="fas fa-credit-card"></i> Proceed to Checkout
                    </a>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-shopping-cart"></i>
                    <h3>Your cart is empty!</h3>
                    <p>Add some beautiful perfumes to your cart</p>
                    <a href="shop.php" class="btn-primary">Continue Shopping</a>
                </div>
            <?php endif; ?>
        </div>

    <?php elseif($page == 'wishlist'): ?>
        <!-- WISHLIST PAGE IN DASHBOARD -->
        <h2><i class="fas fa-heart"></i> My Wishlist</h2>
        
        <?php if(isset($_SESSION['wishlist_msg'])): ?>
            <div class="alert-msg" style="background: #28a745; color: white; padding: 10px 20px; border-radius: 10px; margin-bottom: 20px;">
                <?php echo $_SESSION['wishlist_msg']; unset($_SESSION['wishlist_msg']); ?>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <?php if(mysqli_num_rows($wishlist_result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($item = mysqli_fetch_assoc($wishlist_result)): ?>
                        <tr>
                            <td>
                                <img src="<?php echo !empty($item['image']) ? $item['image'] : 'https://via.placeholder.com/50'; ?>" class="product-img">
                                <?php echo htmlspecialchars($item['name']); ?>
                            </td>
                            <td>₹<?php echo number_format($item['price'], 2); ?></td>
                            <td>
                                <a href="dashboard.php?page=wishlist&add_wish_to_cart=<?php echo $item['wish_id']; ?>" class="btn-primary">
                                    <i class="fas fa-cart-plus"></i> Move to Cart
                                </a>
                                <a href="dashboard.php?page=wishlist&remove_wish=<?php echo $item['wish_id']; ?>" class="btn-danger" onclick="return confirm('Remove from wishlist?')">
                                    <i class="fas fa-trash"></i> Remove
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-heart-broken"></i>
                    <h3>Your wishlist is empty!</h3>
                    <p>Add your favorite perfumes to wishlist</p>
                    <a href="shop.php" class="btn-primary">Continue Shopping</a>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>