<?php
session_start();
include_once 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

// ========== ADD TO CART HANDLER (FROM SHOP PAGE) ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    
    // Admin cannot add to cart
    if ($is_admin) {
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Admin cannot add to cart']);
            exit();
        }
        $_SESSION['cart_msg'] = "Admin cannot add items to cart!";
        header("Location: cart.php");
        exit();
    }
    
    $product_id = (int)$_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
    // Validate product exists
    $check_product = mysqli_query($con, "SELECT id, name, price FROM products WHERE id = $product_id");
    if (mysqli_num_rows($check_product) == 0) {
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Product not found']);
            exit();
        }
        $_SESSION['cart_msg'] = "Product not found!";
        header("Location: shop.php");
        exit();
    }
    
    $product = mysqli_fetch_assoc($check_product);
    
    // Check if product already in cart
    $check_query = "SELECT id, quantity FROM cart WHERE user_id = $user_id AND product_id = $product_id";
    $check_result = mysqli_query($con, $check_query);
    
    $success = false;
    $message = "";
    
    if (mysqli_num_rows($check_result) > 0) {
        $cart_item = mysqli_fetch_assoc($check_result);
        $new_quantity = $cart_item['quantity'] + $quantity;
        $update_query = "UPDATE cart SET quantity = $new_quantity WHERE id = " . $cart_item['id'];
        if (mysqli_query($con, $update_query)) {
            $success = true;
            $message = $product['name'] . " quantity updated in cart!";
        } else {
            $message = "Database error: " . mysqli_error($con);
        }
    } else {
        $insert_query = "INSERT INTO cart (user_id, product_id, quantity, added_at) VALUES ($user_id, $product_id, $quantity, NOW())";
        if (mysqli_query($con, $insert_query)) {
            $success = true;
            $message = $product['name'] . " added to cart successfully!";
        } else {
            $message = "Database error: " . mysqli_error($con);
        }
    }
    
    // For AJAX requests
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => $success, 'message' => $message]);
        exit();
    }
    
    // For regular form submission
    $_SESSION['cart_message'] = $message;
    header("Location: cart.php");
    exit();
}

// ========== REMOVE FROM CART HANDLER ==========
if (isset($_GET['remove_cart'])) {
    $cart_id = (int)$_GET['remove_cart'];
    
    if ($is_admin && isset($_GET['target_user'])) {
        $target_user = (int)$_GET['target_user'];
        mysqli_query($con, "DELETE FROM cart WHERE id = $cart_id AND user_id = $target_user");
        $_SESSION['cart_msg'] = "Item removed from user's cart!";
        header("Location: cart.php?user_id=$target_user");
    } else {
        mysqli_query($con, "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");
        $_SESSION['cart_msg'] = "Item removed from cart!";
        header("Location: cart.php");
    }
    exit();
}

// ========== UPDATE QUANTITY HANDLER (AJAX) ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_quantity'])) {
    $cart_id = (int)$_POST['cart_id'];
    $change = (int)$_POST['change'];
    
    if ($is_admin && isset($_POST['target_user'])) {
        $target_user = (int)$_POST['target_user'];
        $result = mysqli_query($con, "SELECT quantity FROM cart WHERE id = $cart_id AND user_id = $target_user");
    } else {
        $result = mysqli_query($con, "SELECT quantity FROM cart WHERE id = $cart_id AND user_id = $user_id");
    }
    
    if ($row = mysqli_fetch_assoc($result)) {
        $new_qty = $row['quantity'] + $change;
        if ($new_qty >= 1) {
            mysqli_query($con, "UPDATE cart SET quantity = $new_qty WHERE id = $cart_id");
            echo "success";
        } else {
            echo "invalid";
        }
    } else {
        echo "error";
    }
    exit();
}

// ========== FETCH USER DATA FOR SIDEBAR ==========
$user_stmt = $con->prepare("SELECT name, email, image FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_data = $user_stmt->get_result()->fetch_assoc();

$display_name = htmlspecialchars($user_data['name'] ?? ($is_admin ? 'Admin' : 'User'));
$display_email = htmlspecialchars($user_data['email'] ?? 'Not Logged In');
$profile_pic = (!empty($user_data['image']) && $user_data['image'] !== 'default.png') 
    ? "uploads/" . $user_data['image'] 
    : "https://cdn-icons-png.flaticon.com/512/3135/3135715.png";

// ========== ADMIN: GET SELECTED USER FILTER ==========
$selected_user = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
$search = isset($_GET['search']) ? mysqli_real_escape_string($con, $_GET['search']) : '';

// Get all users for admin dropdown
$users_result = [];
if ($is_admin) {
    $users_query = "SELECT id, name, email FROM users WHERE role != 'admin' OR role IS NULL ORDER BY name ASC";
    $users_result = mysqli_query($con, $users_query);
}

// ========== GET CART ITEMS BASED ON ROLE ==========
$cart_items = [];
$total = 0;
$selected_user_name = '';

if ($is_admin && $selected_user > 0) {
    // Admin viewing specific user's cart
    $user_query = mysqli_query($con, "SELECT name FROM users WHERE id = $selected_user");
    $user_data_cart = mysqli_fetch_assoc($user_query);
    $selected_user_name = $user_data_cart['name'] ?? 'User';
    
    $cart_query = "SELECT cart.id as cart_id, cart.quantity, cart.user_id,
                   products.id as product_id, products.name, products.price, products.image 
                   FROM cart 
                   INNER JOIN products ON cart.product_id = products.id 
                   WHERE cart.user_id = $selected_user";
    
    if (!empty($search)) {
        $cart_query .= " AND products.name LIKE '%$search%'";
    }
    $cart_query .= " ORDER BY cart.added_at DESC";
    
    $cart_result = mysqli_query($con, $cart_query);
    
    if ($cart_result && mysqli_num_rows($cart_result) > 0) {
        while ($item = mysqli_fetch_assoc($cart_result)) {
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
            $item['subtotal'] = $subtotal;
            $cart_items[] = $item;
        }
    }
} elseif (!$is_admin) {
    // User viewing their own cart
    $cart_query = "SELECT cart.id as cart_id, cart.quantity,
                   products.id as product_id, products.name, products.price, products.image 
                   FROM cart 
                   INNER JOIN products ON cart.product_id = products.id 
                   WHERE cart.user_id = $user_id";
    
    if (!empty($search)) {
        $cart_query .= " AND products.name LIKE '%$search%'";
    }
    $cart_query .= " ORDER BY cart.added_at DESC";
    
    $cart_result = mysqli_query($con, $cart_query);
    
    if ($cart_result && mysqli_num_rows($cart_result) > 0) {
        while ($item = mysqli_fetch_assoc($cart_result)) {
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
            $item['subtotal'] = $subtotal;
            $cart_items[] = $item;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $is_admin ? 'Admin - Manage Carts' : 'My Cart'; ?> | Perfume Palace</title>
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
:root {
    --sidebar-bg: #030a15;
    --main-bg: #0a192f;
    --accent-blue: #3a86ff;
    --accent-cyan: #06b6d4;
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
    background: var(--accent-cyan);
    border: none;
    border-radius: 8px;
    color: white;
    font-weight: bold;
    cursor: pointer;
}
.user-filter button:hover { background: #0891b2; }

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

.quantity-control {
    display: flex;
    align-items: center;
    gap: 10px;
}
.qty-btn {
    background: var(--accent-blue);
    color: white;
    border: none;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 18px;
    transition: 0.3s;
}
.qty-btn:hover {
    background: #0056b3;
}
.qty-value {
    font-size: 16px;
    font-weight: 600;
    min-width: 30px;
    text-align: center;
}

.btn-remove {
    background: #ff4d4d;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 12px;
    transition: 0.3s;
    text-decoration: none;
    display: inline-block;
}
.btn-remove:hover {
    background: #cc0000;
}

.total-wrapper { display:flex; justify-content:space-between; align-items:center; margin-top:25px; }
.total-display { font-size:2rem; font-weight:700; color:#fff; letter-spacing:0.5px; }
.checkout-all-btn {
    background: #28a745;
    color: white;
    padding: 15px 30px;
    border-radius: 12px;
    font-weight: 700;
    font-size: 18px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: 0.3s;
}
.checkout-all-btn:hover {
    background: #218838;
    transform: translateY(-2px);
    color: white;
}

.empty-cart {
    text-align: center;
    padding: 60px;
    color: #666;
}
.empty-cart i {
    font-size: 80px;
    margin-bottom: 20px;
}
.empty-cart a {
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

.selected-info {
    background: #1a2a4a;
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    border-left: 4px solid var(--accent-cyan);
}
</style>
</head>
<body>
<?php include $is_admin ? 'admin_sidebar.php' : 'sidebar1.php'; ?>

<div class="main">
    <h2><i class="fas fa-shopping-cart"></i> <?php echo $is_admin ? 'Cart Management' : 'My Cart'; ?></h2>
    
    <?php if(isset($_SESSION['cart_message'])): ?>
    <div class="alert-message" style="display: block;">
        <i class="fas fa-check-circle"></i> <?php echo $_SESSION['cart_message']; unset($_SESSION['cart_message']); ?>
    </div>
    <?php endif; ?>
    
    <?php if(isset($_SESSION['cart_msg'])): ?>
    <div class="alert-message" style="display: block;">
        <i class="fas fa-check-circle"></i> <?php echo $_SESSION['cart_msg']; unset($_SESSION['cart_msg']); ?>
    </div>
    <?php endif; ?>

    <!-- Admin User Filter -->
    <?php if($is_admin): ?>
    <div class="user-filter">
        <form method="GET" action="cart.php" style="display: flex; gap: 15px; width: 100%; flex-wrap: wrap;">
            <select name="user_id" style="flex: 2;">
                <option value="0">-- Select User to View Cart --</option>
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
            <button type="submit"><i class="fas fa-eye"></i> View Cart</button>
            <?php if($selected_user > 0): ?>
                <a href="cart.php" class="btn" style="background: #6c757d; color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none;">Clear Filter</a>
            <?php endif; ?>
        </form>
    </div>
    <?php endif; ?>

    <!-- Search Bar -->
    <div class="search-bar">
        <form method="GET" action="cart.php" style="display: flex; gap: 10px; width: 100%;">
            <?php if($is_admin && $selected_user > 0): ?>
                <input type="hidden" name="user_id" value="<?php echo $selected_user; ?>">
            <?php endif; ?>
            <input type="text" name="search" placeholder="Search product in cart..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit"><i class="fas fa-search"></i> Search</button>
            <?php if(!empty($search)): ?>
                <a href="cart.php<?php echo ($is_admin && $selected_user > 0) ? '?user_id='.$selected_user : ''; ?>" class="btn" style="background: #6c757d; color: white; padding: 12px 20px; border-radius: 12px; text-decoration: none;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if($is_admin && $selected_user > 0): ?>
        <div class="selected-info">
            <i class="fas fa-shopping-cart"></i> Showing cart for: <strong><?php echo htmlspecialchars($selected_user_name); ?></strong>
        </div>
    <?php endif; ?>

    <div class="table-container">
        <?php if(count($cart_items) > 0): ?>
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
                <?php foreach($cart_items as $item): ?>
                <tr data-cart-id="<?php echo $item['cart_id']; ?>">
                    <td>
                        <img src="<?php echo !empty($item['image']) ? $item['image'] : 'https://via.placeholder.com/60'; ?>" class="product-img" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <span class="product-name"><?php echo htmlspecialchars($item['name']); ?></span>
                    </td>
                    <td>₹<?php echo number_format($item['price'], 2); ?></td>
                    <td>
                        <div class="quantity-control">
                            <button class="qty-btn" onclick="updateQuantity(<?php echo $item['cart_id']; ?>, -1, <?php echo $is_admin ? $selected_user : 0; ?>)">-</button>
                            <span class="qty-value" id="qty-<?php echo $item['cart_id']; ?>"><?php echo $item['quantity']; ?></span>
                            <button class="qty-btn" onclick="updateQuantity(<?php echo $item['cart_id']; ?>, 1, <?php echo $is_admin ? $selected_user : 0; ?>)">+</button>
                        </div>
                    </td>
                    <td class="subtotal" id="subtotal-<?php echo $item['cart_id']; ?>">₹<?php echo number_format($item['subtotal'], 2); ?></td>
                    <td>
                        <?php if($is_admin): ?>
                            <a href="cart.php?remove_cart=<?php echo $item['cart_id']; ?>&target_user=<?php echo $selected_user; ?>" class="btn-remove" onclick="return confirm('Remove this item from user\'s cart?')">
                                <i class="fas fa-trash"></i> Remove
                            </a>
                        <?php else: ?>
                            <a href="cart.php?remove_cart=<?php echo $item['cart_id']; ?>" class="btn-remove" onclick="return confirm('Remove <?php echo addslashes($item['name']); ?> from cart?')">
                                <i class="fas fa-trash"></i> Remove
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="total-wrapper">
            <div class="total-display">Total: ₹<?php echo number_format($total, 2); ?></div>
            <?php if(!$is_admin): ?>
                <a href="checkout.php" class="checkout-all-btn">
                    <i class="fas fa-credit-card"></i> Proceed to Checkout
                </a>
            <?php endif; ?>
        </div>
        <?php else: ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h3>
                    <?php 
                    if($is_admin) {
                        echo $selected_user > 0 ? 'Cart is empty for this user!' : 'Please select a user to view cart';
                    } else {
                        echo 'Your cart is empty!';
                    }
                    ?>
                </h3>
                <p>
                    <?php 
                    if($is_admin) {
                        echo $selected_user > 0 ? 'This user has no items in their cart.' : 'Select a user from the dropdown above';
                    } else {
                        echo 'Add some products to your cart';
                    }
                    ?>
                </p>
                <?php if(!$is_admin): ?>
                    <a href="shop.php">Continue Shopping →</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function updateQuantity(cartId, change, targetUser = 0) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'cart.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    let params = 'update_quantity=1&cart_id=' + cartId + '&change=' + change;
    if(targetUser > 0) {
        params += '&target_user=' + targetUser;
    }
    
    xhr.onload = function() {
        if(this.status === 200 && this.responseText === 'success') {
            location.reload();
        }
    };
    xhr.send(params);
}

// Auto-hide alert message after 3 seconds
setTimeout(function() {
    const alertMsg = document.querySelector('.alert-message');
    if(alertMsg) {
        alertMsg.style.display = 'none';
    }
}, 3000);
</script>

</body>
</html>