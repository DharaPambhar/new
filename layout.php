<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once 'db_config.php'; 

$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : "";
$user_role = isset($_SESSION['role']) ? strtolower($_SESSION['role']) : "user";

// Dashboard link based on role
if ($user_role == 'admin') {
    $dashboard_link = "admin_dashboard.php";
    $profile_link = "profile_view.php";
} else {
    $dashboard_link = "dashboard.php";
    $profile_link = "profile.php";
}

// Get wishlist count for logged in user
$wishlist_count = 0;
if ($is_logged_in) {
    $uid = $_SESSION['user_id'];
    $wish_q = mysqli_query($con, "SELECT COUNT(*) as total FROM wishlist WHERE user_id = '$uid'");
    $wish_data = mysqli_fetch_assoc($wish_q);
    $wishlist_count = $wish_data['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfume Palace</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --deep-navy: #0a192f;      
            --electric-blue: #0077ff;  
            --text-silver: #cbd5e1;
            --navy-light: #112240;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f7ff;
        }
        
        .navbar { 
            background: var(--deep-navy) !important; 
            padding: 15px 0; 
            border-bottom: 2px solid var(--electric-blue);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar .navbar-brand { 
            font-family: 'Playfair Display', serif; 
            color: #ffffff !important; 
            font-size: 1.5rem; 
            font-weight: 700;
            transition: all 0.3s ease;
        }
        
        .navbar .navbar-brand:hover {
            color: var(--electric-blue) !important;
            transform: scale(1.05);
        }
        
        .navbar .nav-link { 
            color: var(--text-silver) !important; 
            margin: 0 10px; 
            font-weight: 500; 
            transition: all 0.3s ease;
            position: relative;
        }
        
        .navbar .nav-link:hover { 
            color: var(--electric-blue) !important;
            transform: translateY(-2px);
        }
        
        .navbar .nav-link.active { 
            color: var(--electric-blue) !important;
        }
        
        /* Dropdown Styles */
        .dropdown-menu { 
            background: var(--navy-light); 
            border: 1px solid var(--electric-blue); 
            padding: 10px 0; 
            min-width: 200px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            z-index: 1050 !important;
        }
        
        .dropdown-item { 
            color: var(--text-silver); 
            padding: 10px 20px; 
            font-size: 0.9rem; 
            transition: all 0.3s ease;
        }
        
        .dropdown-item:hover { 
            background: var(--electric-blue); 
            color: white;
            transform: translateX(5px);
        }
        
        .dropdown-item i { 
            margin-right: 12px; 
            width: 20px; 
            text-align: center;
        }
        
        .dropdown-divider {
            border-color: rgba(255,255,255,0.1);
            margin: 8px 0;
        }
        
        .user-avatar {
            width: 35px;
            height: 35px;
            background: var(--electric-blue);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 8px;
        }
        
        .user-avatar i {
            font-size: 1.2rem;
            color: white;
        }
        
        .navbar-toggler {
            border-color: var(--electric-blue);
        }
        
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(0, 119, 255, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
        @media (max-width: 991px) {
            .navbar .nav-link {
                margin: 5px 0;
                display: inline-block;
            }
            
            .dropdown-menu {
                background: var(--deep-navy);
                border: none;
                padding-left: 20px;
            }
        }
        
        /* Cart & Wishlist Badge Styles */
        .cart-badge, .wishlist-badge {
            position: relative;
        }
        
        .cart-count, .wishlist-count {
            position: absolute;
            top: -8px;
            right: -12px;
            background: var(--electric-blue);
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 0.7rem;
            font-weight: bold;
        }
        
        .wishlist-count {
            background: #dc3545;
        }
        
        .badge-custom {
            font-size: 0.65rem;
            padding: 2px 5px;
            border-radius: 50%;
            position: relative;
            top: -10px;
            left: -8px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fa-solid fa-spray-can-sparkles"></i> Perfume Palace
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        <i class="fa-solid fa-house"></i> Home
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="about.php">
                        <i class="fa-solid fa-circle-info"></i> About
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="shop.php">
                        <i class="fa-solid fa-store"></i> Shop
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="contact.php">
                        <i class="fa-solid fa-envelope"></i> Contact
                    </a>
                </li>

                <?php if ($is_logged_in): ?>
                    
                    <!-- ✅ WISHLIST LINK - અહીં ઉમેર્યું -->
                    <li class="nav-item wishlist-badge">
                        <a class="nav-link" href="wishlist.php">
                            <i class="fa-regular fa-heart"></i> Wishlist
                            <?php if($wishlist_count > 0): ?>
                                <span class="wishlist-count" id="wishCount"><?php echo $wishlist_count; ?></span>
                            <?php else: ?>
                                <span class="wishlist-count" id="wishCount">0</span>
                            <?php endif; ?>
                        </a>
                    </li>
                    
                    <!-- CART LINK -->
                    <li class="nav-item cart-badge">
                        <a class="nav-link" href="cart.php">
                            <i class="fa-solid fa-cart-shopping"></i> Cart
                            <?php 
                                $uid = $_SESSION['user_id'];
                                $count_q = mysqli_query($con, "SELECT SUM(quantity) as total FROM cart WHERE user_id = '$uid'");
                                $count_data = mysqli_fetch_assoc($count_q);
                                $cart_total = $count_data['total'] ?? 0;
                                if($cart_total > 0){
                                    echo '<span class="cart-count">' . $cart_total . '</span>';
                                } else {
                                    echo '<span class="cart-count">0</span>';
                                }
                            ?>
                        </a>
                    </li>
                    
                    <!-- User Dropdown -->
                    <li class="nav-item dropdown ms-2">
                        <a class="nav-link dropdown-toggle" href="javascript:void(0)" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="user-avatar">
                                <i class="fa-solid fa-circle-user"></i>
                            </span>
                            <span class="text-capitalize"><?php echo htmlspecialchars($user_name); ?></span>
                            <?php if($user_role === 'admin'): ?>
                                <span class="badge bg-danger ms-1" style="font-size: 0.7rem;">Admin</span>
                            <?php endif; ?>
                        </a>
                        
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="<?php echo $dashboard_link; ?>"><i class="fa-solid fa-gauge-high"></i> Dashboard</a></li>
                            <li><a class="dropdown-item" href="<?php echo $profile_link; ?>"><i class="fa-solid fa-user-gear"></i> My Profile</a></li>
                            <li><a class="dropdown-item" href="wishlist.php"><i class="fa-regular fa-heart"></i> Wishlist</a></li>
                            <li><a class="dropdown-item" href="order_history.php"><i class="fa-solid fa-truck"></i> Order History</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="fa-solid fa-power-off"></i> Logout</a></li>
                        </ul>
                    </li>
                    
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">
                            <i class="fa-solid fa-right-to-bracket"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-primary text-white px-3 mx-2" href="register.php" style="border-radius: 25px;">
                            <i class="fa-solid fa-user-plus"></i> Register
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Main content starts -->
<main>