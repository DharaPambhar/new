<?php
// admin_sidebar.php - Compact Sidebar
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    return;
}

$admin_name = $_SESSION['user_name'] ?? 'Admin';
?>

<style>
    /* COMPACT SIDEBAR STYLES */
    .admin-sidebar {
        position: fixed;
        left: 0;
        top: 0;
        width: 230px;
        height: 100vh;
        background: #0f172a;
        color: #e2e8f0;
        z-index: 1000;
        overflow-y: auto;
        overflow-x: hidden;
        scrollbar-width: thin;
        scrollbar-color: #06b6d4 #1e293b;
        box-shadow: 2px 0 10px rgba(0,0,0,0.3);
        transition: all 0.3s ease;
    }
    
    /* Custom Scrollbar */
    .admin-sidebar::-webkit-scrollbar {
        width: 4px;
    }
    .admin-sidebar::-webkit-scrollbar-track {
        background: #1e293b;
    }
    .admin-sidebar::-webkit-scrollbar-thumb {
        background: #06b6d4;
        border-radius: 10px;
    }
    
    /* Sidebar Header - Smaller */
    .admin-sidebar-header {
        padding: 15px 15px;
        text-align: center;
        border-bottom: 1px solid #1e293b;
        background: #0f172a;
    }
    .admin-sidebar-header h2 {
        color: #06b6d4;
        margin: 0;
        font-size: 1rem;
        letter-spacing: 1px;
    }
    
    /* Admin Profile - Smaller */
    .admin-profile {
        text-align: center;
        padding: 12px;
        border-bottom: 1px solid #1e293b;
    }
    .admin-profile-img {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        border: 2px solid #06b6d4;
        object-fit: cover;
        margin-bottom: 5px;
    }
    .admin-profile h4 {
        margin: 3px 0;
        font-size: 0.8rem;
        color: white;
    }
    .admin-profile p {
        font-size: 0.6rem;
        color: #94a3b8;
        margin: 0;
    }
    
    /* Menu Items - Compact */
    .admin-sidebar-menu {
        padding: 8px 10px 20px 10px;
    }
    .admin-sidebar-menu .menu-item {
        display: flex;
        align-items: center;
        padding: 8px 12px;
        color: #94a3b8;
        text-decoration: none;
        border-radius: 8px;
        margin-bottom: 3px;
        transition: all 0.2s ease;
        font-size: 0.8rem;
    }
    .admin-sidebar-menu .menu-item i {
        margin-right: 10px;
        font-size: 0.9rem;
        width: 20px;
        text-align: center;
    }
    .admin-sidebar-menu .menu-item:hover {
        background: rgba(6, 182, 212, 0.1);
        color: #06b6d4;
    }
    .admin-sidebar-menu .menu-item.active {
        background: #06b6d4;
        color: #0f172a;
    }
    
    /* Menu Section Title - Smaller */
    .menu-section-title {
        padding: 6px 12px;
        font-size: 0.6rem;
        text-transform: uppercase;
        color: #475569;
        margin-top: 8px;
        letter-spacing: 0.5px;
    }
    
    /* Badge - Smaller */
    .menu-badge {
        background: #ef4444;
        color: white;
        border-radius: 20px;
        padding: 1px 5px;
        font-size: 0.55rem;
        margin-left: auto;
        font-weight: 600;
    }
    
    /* Divider */
    .menu-divider {
        height: 1px;
        background: #1e293b;
        margin: 10px 0;
    }
    
    /* Logout Item */
    .logout-item {
        margin-top: 10px;
        border-top: 1px solid #1e293b;
        padding-top: 10px;
    }
    .logout-item .menu-item {
        color: #ef4444 !important;
    }
    
    /* Main Content Adjustment */
    .admin-main-content {
        margin-left: 230px;
        min-height: 100vh;
        background: #0f172a;
        padding: 20px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .admin-sidebar {
            transform: translateX(-100%);
        }
        .admin-sidebar.open {
            transform: translateX(0);
        }
        .admin-main-content {
            margin-left: 0;
        }
        .sidebar-toggle-btn {
            display: block;
            position: fixed;
            left: 15px;
            top: 15px;
            z-index: 1060;
            background: #06b6d4;
            border: none;
            color: #0f172a;
            padding: 8px 10px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
        }
    }
    @media (min-width: 769px) {
        .sidebar-toggle-btn {
            display: none;
        }
    }
    .sidebar-toggle-btn {
        background: #06b6d4;
        border: none;
        padding: 8px 10px;
        border-radius: 6px;
        cursor: pointer;
    }
</style>

<button class="sidebar-toggle-btn" id="sidebarToggleBtn" onclick="toggleAdminSidebar()">
    <i class="fas fa-bars"></i>
</button>

<div class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar-header">
        <h2><i class="fas fa-crown"></i> ADMIN</h2>
    </div>
    
    <div class="admin-profile">
        <?php
        $profile_pic = "https://cdn-icons-png.flaticon.com/512/3135/3135715.png";
        if(isset($_SESSION['user_id'])){
            include_once 'db_config.php';
            if(isset($con) && $con){
                $admin_id = $_SESSION['user_id'];
                $img_query = mysqli_query($con, "SELECT image FROM users WHERE id = $admin_id");
                if($img_query && mysqli_num_rows($img_query) > 0){
                    $img_data = mysqli_fetch_assoc($img_query);
                    if(!empty($img_data['image']) && $img_data['image'] != 'default.png'){
                        $profile_pic = "uploads/" . $img_data['image'];
                    }
                }
            }
        }
        ?>
        <img src="<?php echo $profile_pic; ?>" class="admin-profile-img" alt="Admin" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'">
        <h4><?php echo htmlspecialchars($admin_name); ?></h4>
        <p>Admin</p>
    </div>
    
    <div class="admin-sidebar-menu">
        <div class="menu-section-title">MAIN</div>
        <a href="admin_dashboard.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-chart-line"></i> Dashboard
        </a>
        
        <div class="menu-section-title">USERS</div>
        <a href="users.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i> All Users
        </a>
        <a href="admin_carts.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'admin_carts.php' ? 'active' : ''; ?>">
            <i class="fas fa-shopping-cart"></i> User Carts
        </a>
        <a href="admin_wishlists.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'admin_wishlists.php' ? 'active' : ''; ?>">
            <i class="fas fa-heart"></i> User Wishlists
        </a>
        
        <div class="menu-section-title">PRODUCTS</div>
        <a href="products.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">
            <i class="fas fa-bottle-droplet"></i> Products
        </a>
        <!-- <a href="add_product.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'add_product.php' ? 'active' : ''; ?>">
            <i class="fas fa-plus-circle"></i> Add Product
        </a> -->
        
        <div class="menu-section-title">ORDERS</div>
        <a href="orders.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
            <i class="fas fa-shopping-cart"></i> Orders
        </a>
        
        <div class="menu-section-title">OTHERS</div>
        <a href="messages.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'messages.php' ? 'active' : ''; ?>">
            <i class="fas fa-envelope"></i> Messages
        </a>
        <a href="manage_about.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'manage_about.php' ? 'active' : ''; ?>">
            <i class="fas fa-info-circle"></i> Manage About
        </a>
        <a href="setting.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'setting.php' ? 'active' : ''; ?>">
            <i class="fas fa-cog"></i> Settings
        </a>
        <a href="profile_view.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'profile_view.php' ? 'active' : ''; ?>">
            <i class="fas fa-user-circle"></i> My Profile
        </a>
        <a href="index.php" target="_blank" class="menu-item">
            <i class="fas fa-globe"></i> View Site
        </a>
        
        <div class="menu-divider"></div>
        
        <div class="logout-item">
            <a href="logout.php" class="menu-item" onclick="return confirm('Logout?')">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</div>

<script>
function toggleAdminSidebar() {
    document.getElementById('adminSidebar').classList.toggle('open');
}

document.addEventListener('click', function(event) {
    var sidebar = document.getElementById('adminSidebar');
    var toggleBtn = document.getElementById('sidebarToggleBtn');
    if (window.innerWidth <= 768 && sidebar && toggleBtn) {
        if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
            sidebar.classList.remove('open');
        }
    }
});
</script>