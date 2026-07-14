<?php
session_start();
include_once 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

// If using 'is_admin' column instead of 'role'
// $is_admin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;

// Fetch user data for sidebar
$user_stmt = $con->prepare("SELECT name, email, image FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_data = $user_stmt->get_result()->fetch_assoc();

$display_name = htmlspecialchars($user_data['name'] ?? ($is_admin ? 'Admin' : 'User'));
$display_email = htmlspecialchars($user_data['email'] ?? 'Not Logged In');
$profile_pic = (!empty($user_data['image']) && $user_data['image'] !== 'default.png') 
    ? "uploads/" . $user_data['image'] 
    : "https://cdn-icons-png.flaticon.com/512/3135/3135715.png";

// Handle remove from wishlist
if (isset($_GET['remove'])) {
    $remove_id = (int)$_GET['remove'];
    
    if ($is_admin) {
        // Admin can remove any item
        mysqli_query($con, "DELETE FROM wishlist WHERE id = $remove_id");
        $_SESSION['wishlist_msg'] = "Product removed from wishlist!";
        header("Location: wishlist.php");
    } else {
        // User can only remove their own items
        mysqli_query($con, "DELETE FROM wishlist WHERE id = $remove_id AND user_id = $user_id");
        $_SESSION['wishlist_msg'] = "Product removed from wishlist!";
        header("Location: wishlist.php");
    }
    exit();
}

// Handle add to cart from wishlist (Only for users)
if (!$is_admin && isset($_GET['add_to_cart'])) {
    $wish_id = (int)$_GET['add_to_cart'];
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
    header("Location: wishlist.php");
    exit();
}

// Handle move to cart for admin (for any user)
if ($is_admin && isset($_GET['move_to_cart']) && isset($_GET['target_user'])) {
    $wish_id = (int)$_GET['move_to_cart'];
    $target_user = (int)$_GET['target_user'];
    
    $wish_query = mysqli_query($con, "SELECT product_id FROM wishlist WHERE id = $wish_id");
    if ($wish_data = mysqli_fetch_assoc($wish_query)) {
        $product_id = $wish_data['product_id'];
        
        $check_cart = mysqli_query($con, "SELECT id, quantity FROM cart WHERE user_id = $target_user AND product_id = $product_id");
        if (mysqli_num_rows($check_cart) > 0) {
            $cart_item = mysqli_fetch_assoc($check_cart);
            mysqli_query($con, "UPDATE cart SET quantity = quantity + 1 WHERE id = " . $cart_item['id']);
        } else {
            mysqli_query($con, "INSERT INTO cart (user_id, product_id, quantity) VALUES ($target_user, $product_id, 1)");
        }
        
        mysqli_query($con, "DELETE FROM wishlist WHERE id = $wish_id");
        $_SESSION['wishlist_msg'] = "Product moved to cart successfully!";
    }
    header("Location: wishlist.php");
    exit();
}

// Search functionality
$search = isset($_GET['search']) ? mysqli_real_escape_string($con, $_GET['search']) : '';

// For Admin: Get selected user filter
$selected_user = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;

if ($is_admin) {
    // ADMIN VIEW - Show all users' wishlists
    if ($selected_user > 0) {
        // Show wishlist for specific user
        $query = "SELECT wishlist.id as wish_id, wishlist.user_id, wishlist.created_at, 
                         products.*, users.name as user_name, users.email as user_email
                  FROM wishlist 
                  JOIN products ON wishlist.product_id = products.id 
                  JOIN users ON wishlist.user_id = users.id
                  WHERE wishlist.user_id = $selected_user";
        
        if (!empty($search)) {
            $query .= " AND products.name LIKE '%$search%'";
        }
        $query .= " ORDER BY wishlist.created_at DESC";
    } else {
        // Show all wishlist items
        $query = "SELECT wishlist.id as wish_id, wishlist.user_id, wishlist.created_at, 
                         products.*, users.name as user_name, users.email as user_email
                  FROM wishlist 
                  JOIN products ON wishlist.product_id = products.id 
                  JOIN users ON wishlist.user_id = users.id";
        
        if (!empty($search)) {
            $query .= " WHERE products.name LIKE '%$search%' OR users.name LIKE '%$search%'";
        }
        $query .= " ORDER BY wishlist.created_at DESC";
    }
} else {
    // USER VIEW - Show only their own wishlist
    $query = "SELECT wishlist.id as wish_id, products.* 
              FROM wishlist 
              JOIN products ON wishlist.product_id = products.id 
              WHERE wishlist.user_id = $user_id";
    
    if (!empty($search)) {
        $query .= " AND products.name LIKE '%$search%'";
    }
    $query .= " ORDER BY wishlist.created_at DESC";
}

$result = mysqli_query($con, $query);

// Get all users for admin dropdown
$users_result = [];
if ($is_admin) {
    $users_query = "SELECT id, name, email FROM users WHERE role != 'admin' OR role IS NULL ORDER BY name ASC";
    $users_result = mysqli_query($con, $users_query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo $is_admin ? 'Admin - Manage Wishlists' : 'My Wishlist'; ?> | Perfume Palace</title>
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
:root {
    --sidebar-bg: #030a15;
    --main-bg: #0a192f;
    --accent-blue: #3a86ff;
    --accent-pink: #ec4899;
    --menu-hover: rgba(255,255,255,0.08);
    --text-gray: #a0aec0;
}
body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: var(--main-bg);
    color: #fff;
    display: flex;
    min-height: 100vh;
}

.menu { padding: 20px 15px; }
.menu a { display:flex; align-items:center; padding:14px 18px; text-decoration:none; color:var(--text-gray); border-radius:12px; margin-bottom:5px; transition:0.3s ease; font-size:0.95rem; }
.menu a.active { background: var(--menu-hover); color:#fff; font-weight:600; }
.menu a:hover:not(.active) { background: rgba(255,255,255,0.04); color:#fff; }
.menu span { margin-right:15px; font-size:1.1rem; }
.logout { color:#ff5e5e !important; margin-top:auto; margin-bottom:30px; }

.main { margin-left:280px; padding:60px; width:calc(100% - 280px);}
h2 { margin-bottom:25px; font-size:2.2rem; font-weight:700; }

.search-bar { display:flex; gap:10px; margin-bottom:25px; }
.search-bar input { flex:1; padding:12px 15px; border-radius:12px; border:none; outline:none; font-size:15px; background:#1a2a4a; color:white; }
.search-bar input::placeholder { color: #8892b0; }
.search-bar button { padding:12px 20px; border-radius:12px; border:none; background:var(--accent-blue); color:#fff; font-weight:600; cursor:pointer; }

.user-filter {
    background: #1a2a4a;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    align-items: flex-end;
}
.user-filter select {
    flex: 1;
    padding: 12px 15px;
    border-radius: 8px;
    border: none;
    background: #0a192f;
    color: white;
}
.user-filter button {
    padding: 12px 25px;
    background: var(--accent-pink);
    border: none;
    border-radius: 8px;
    color: white;
    font-weight: bold;
    cursor: pointer;
}
.user-filter button:hover { background: #db2777; }

.table-container { width:100%; background:#fff; border-radius:20px; overflow:hidden; box-shadow:0 10px 30px rgba(0,0,0,0.3); color:#333; }
table { width:100%; border-collapse:collapse; }
th { background: var(--accent-blue); color:#fff; padding:20px; text-align:left; text-transform:uppercase; font-size:13px; letter-spacing:1px; }
td { padding:22px 20px; border-bottom:1px solid #f0f0f0; font-size:15px; vertical-align: middle; }
tr:last-child td { border-bottom:none; }

.product-img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 10px;
    margin-right: 15px;
    vertical-align: middle;
}
.product-name {
    display: inline-block;
    vertical-align: middle;
    font-weight: 600;
}

.btn-move-cart {
    background: #28a745 !important;
    color: white !important;
    padding: 8px 20px;
    border-radius: 10px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: none;
    cursor: pointer;
    transition: 0.3s;
    font-size: 14px;
}
.btn-move-cart:hover {
    background: #218838 !important;
    transform: translateY(-2px);
}

.btn-remove-wish {
    background: #ff4d4d;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 12px;
    transition: 0.3s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.btn-remove-wish:hover {
    background: #cc0000;
}

.empty-wishlist {
    text-align: center;
    padding: 60px;
    color: #666;
}
.empty-wishlist i {
    font-size: 80px;
    margin-bottom: 20px;
    color: #dc3545;
}
.empty-wishlist a {
    color: var(--accent-blue);
    text-decoration: none;
}

.alert-message {
    background: #28a745;
    color: white;
    padding: 12px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    display: none;
}

.user-badge {
    background: #ec4899;
    color: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    display: inline-block;
}
</style>
</head>
<body>
<?php include $is_admin ? 'admin_sidebar.php' : 'sidebar1.php'; ?>

<div class="main">
    <h2><i class="fas fa-heart"></i> <?php echo $is_admin ? 'Wishlist Management' : 'My Wishlist'; ?></h2>
    
    <?php if(isset($_SESSION['wishlist_msg'])): ?>
    <div class="alert-message" style="display: block;">
        <i class="fas fa-check-circle"></i> <?php echo $_SESSION['wishlist_msg']; unset($_SESSION['wishlist_msg']); ?>
    </div>
    <?php endif; ?>

    <!-- Admin User Filter -->
    <?php if($is_admin): ?>
    <div class="user-filter">
        <form method="GET" action="wishlist.php" style="display: flex; gap: 15px; width: 100%; flex-wrap: wrap;">
            <select name="user_id" style="flex: 2;">
                <option value="0">-- Show All Users --</option>
                <?php 
                if($users_result && mysqli_num_rows($users_result) > 0) {
                    mysqli_data_seek($users_result, 0);
                    while($user = mysqli_fetch_assoc($users_result)): 
                ?>
                    <option value="<?php echo $user['id']; ?>" <?php echo $selected_user == $user['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($user['name']) . ' (' . htmlspecialchars($user['email']) . ')'; ?>
                    </option>
                <?php endwhile; } ?>
            </select>
            <button type="submit"><i class="fas fa-filter"></i> Filter</button>
            <?php if($selected_user > 0): ?>
                <a href="wishlist.php" class="btn" style="background: #6c757d; color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none;">Clear Filter</a>
            <?php endif; ?>
        </form>
    </div>
    <?php endif; ?>

    <!-- Search Bar -->
    <div class="search-bar">
        <form method="GET" action="wishlist.php" style="display: flex; gap: 10px; width: 100%;">
            <?php if($is_admin && $selected_user > 0): ?>
                <input type="hidden" name="user_id" value="<?php echo $selected_user; ?>">
            <?php endif; ?>
            <input type="text" name="search" placeholder="Search <?php echo $is_admin ? 'products or users...' : 'product in wishlist...'; ?>" value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit"><i class="fas fa-search"></i> Search</button>
            <?php if(!empty($search)): ?>
                <a href="wishlist.php<?php echo ($is_admin && $selected_user > 0) ? '?user_id='.$selected_user : ''; ?>" class="btn" style="background: #6c757d; color: white; padding: 12px 20px; border-radius: 12px; text-decoration: none;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-container">
        <?php if($result && mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <?php if($is_admin): ?>
                        <th>User</th>
                        <th>Added On</th>
                    <?php endif; ?>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td>
                        <img src="<?php echo !empty($row['image']) ? $row['image'] : 'https://via.placeholder.com/60'; ?>" class="product-img" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        <span class="product-name"><?php echo htmlspecialchars($row['name']); ?></span>
                    </td>
                    <?php if($is_admin): ?>
                        <td>
                            <div class="user-badge">
                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($row['user_name']); ?>
                            </div>
                            <small style="color: #666;"><?php echo htmlspecialchars($row['user_email']); ?></small>
                        </td>
                        <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                    <?php endif; ?>
                    <td>₹<?php echo number_format($row['price'], 2); ?></td>
                    <td>
                        <?php if($is_admin): ?>
                            <a href="wishlist.php?move_to_cart=<?php echo $row['wish_id']; ?>&target_user=<?php echo $row['user_id']; ?>" class="btn-move-cart" onclick="return confirm('Move this product to cart for this user?')">
                                <i class="fas fa-cart-plus"></i> Move to Cart
                            </a>
                            <a href="wishlist.php?remove=<?php echo $row['wish_id']; ?>" class="btn-remove-wish" onclick="return confirm('Remove this item from wishlist?')">
                                <i class="fas fa-trash"></i> Remove
                            </a>
                        <?php else: ?>
                            <a href="wishlist.php?add_to_cart=<?php echo $row['wish_id']; ?>" class="btn-move-cart">
                                <i class="fas fa-cart-plus"></i> Move to Cart
                            </a>
                            <a href="wishlist.php?remove=<?php echo $row['wish_id']; ?>" class="btn-remove-wish" onclick="return confirm('Remove <?php echo addslashes($row['name']); ?> from wishlist?')">
                                <i class="fas fa-trash"></i> Remove
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="empty-wishlist">
                <i class="fas fa-heart-broken"></i>
                <h3><?php echo $is_admin ? 'No wishlist items found!' : 'Your wishlist is empty!'; ?></h3>
                <p>
                    <?php 
                    if($is_admin) {
                        echo $selected_user > 0 ? 'This user has no items in their wishlist.' : 'No users have added any products to wishlist yet.';
                    } else {
                        echo 'Add your favorite perfumes to wishlist';
                    }
                    ?>
                </p>
                <a href="<?php echo $is_admin ? 'admin_dashboard.php' : 'shop.php'; ?>">
                    <?php echo $is_admin ? 'Back to Dashboard →' : 'Continue Shopping →'; ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
setTimeout(function() {
    const alertMsg = document.querySelector('.alert-message');
    if(alertMsg) {
        alertMsg.style.display = 'none';
    }
}, 3000);
</script>

</body>
</html>