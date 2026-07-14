<?php
session_start();

// 1. ચેક કરો કે એડમિન લોગિન છે કે નહીં
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}

// ડેટાબેઝ કનેક્શન
$conn = new mysqli("localhost", "root", "", "perfume_palace");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Stats Queries
$total_orders = $conn->query("SELECT COUNT(*) as t FROM orders")->fetch_assoc()['t'] ?? 0;
$total_users = $conn->query("SELECT COUNT(*) as t FROM users")->fetch_assoc()['t'] ?? 0;
$total_products = $conn->query("SELECT COUNT(*) as t FROM products")->fetch_assoc()['t'] ?? 0;
$total_messages = $conn->query("SELECT COUNT(*) as t FROM contact_messages WHERE status='Unread'")->fetch_assoc()['t'] ?? 0;

$revenue_res = $conn->query("SELECT SUM(amount) as t FROM orders")->fetch_assoc();
$total_revenue = $revenue_res['t'] ?? 0;

// Latest orders
$latest_orders = $conn->query("SELECT * FROM orders ORDER BY id DESC LIMIT 5");
$latest_messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Perfume Palace</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --dark:#0f172a;
            --card:#1e293b;
            --accent:#06b6d4;
            --text:#e2e8f0;
            --danger: #ef4444;
            --success: #22c55e;
        }

        body { margin:0; display:flex; background:var(--dark); color:var(--text); font-family: 'Segoe UI', sans-serif; }

        /* SIDEBAR */
        .sidebar { 
            width: 250px; 
            background: #020617; 
            height: 100vh; 
            position: fixed; 
            z-index: 100;
            box-shadow: 4px 0 10px rgba(0,0,0,0.3);
        }

        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid #1e293b;
            margin-bottom: 10px;
        }

        .sidebar-header h2 {
            color: var(--accent);
            margin: 0;
            font-size: 1.5rem;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .sidebar-menu {
            padding: 10px;
        }

        .sidebar a { 
            display: flex;
            align-items: center;
            padding: 14px 18px; 
            color: #94a3b8; 
            text-decoration: none; 
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar a i {
            margin-right: 15px;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .sidebar a:hover { 
            background: rgba(6, 182, 212, 0.1); 
            color: var(--accent); 
            padding-left: 25px;
        }

        .sidebar a.active { 
            background: var(--accent); 
            color: #0f172a; 
            box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
        }

        .sidebar a.active i {
            color: #0f172a;
        }

        /* MAIN CONTENT */
        .main { flex:1; padding:20px; margin-left: 250px; }

        /* HEADER & PROFILE */
        .header { display:flex; justify-content:space-between; align-items: center; margin-bottom: 30px; }
        .profile-container { position: relative; cursor: pointer; }
        .profile { display:flex; align-items:center; gap:12px; padding: 8px 15px; background: #1e293b; border-radius: 8px; border: 1px solid #334155; }
        .profile img { width:40px; height:40px; border-radius:50%; border:2px solid var(--accent); object-fit: cover; }

        .dropdown-menu {
            display: none; position: absolute; right: 0; top: 60px; background: #1e293b;
            min-width: 180px; box-shadow: 0px 10px 20px rgba(0,0,0,0.5); border-radius: 8px;
            z-index: 1000; overflow: hidden; border: 1px solid #334155;
        }
        .dropdown-menu a { color: white; padding: 12px 16px; text-decoration: none; display: block; font-size: 14px; }
        .dropdown-menu a:hover { background-color: var(--accent); color: black; }

        /* STATS CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: var(--card);
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            border-left: 4px solid var(--accent);
        }
        .stat-card i {
            font-size: 2rem;
            color: var(--accent);
        }
        .stat-card h2 {
            font-size: 2rem;
            margin: 10px 0;
        }
        .stat-card p {
            color: #94a3b8;
            margin: 0;
        }

        /* TABLE BOX */
        .table-box { background:var(--card); padding:20px; border-radius:12px; box-shadow: 0 4px 6px rgba(0,0,0,0.2); margin-bottom: 25px; }
        table { width:100%; border-collapse:collapse; }
        th { background:var(--accent); color:black; padding:12px; text-align:center; font-size: 14px; }
        td { padding:12px; text-align:center; border-bottom: 1px solid #334155; font-size: 14px; }
        tr:hover { background: rgba(255,255,255,0.02); }

        .badge-unread { background: #ef4444; color: white; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; }
        .badge-read { background: #22c55e; color: white; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; }
        .badge-pending { background: #f59e0b; color: white; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; }

        @media (max-width: 768px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
<?php include_once 'admin_sidebar.php';?>
<!-- 
<div class="sidebar">
    <div class="sidebar-header">
        <h2>ADMIN</h2>
    </div>
    
    <div class="sidebar-menu">
        <a href="admin_dashboard.php" class="active">
            <i class="fas fa-chart-line"></i> Dashboard
        </a>
        <a href="users.php">
            <i class="fas fa-users"></i> Users
        </a>
        <a href="products.php">
            <i class="fas fa-bottle-droplet"></i> Products
        </a>
        <a href="orders.php">
            <i class="fas fa-shopping-cart"></i> Orders
        </a>
        <a href="messages.php">
            <i class="fas fa-envelope"></i> Messages
        </a>
        <a href="manage_about.php">
            <i class="fas fa-info-circle"></i> Manage About
        </a>
        <a href="index.php" target="_blank">
            <i class="fas fa-globe"></i> View Website
        </a>
        <a href="setting.php">
            <i class="fas fa-cog"></i> Settings
        </a>
        <div style="margin-top: 30px; border-top: 1px solid #1e293b; padding-top: 10px;">
            <a href="logout.php" style="color: #ef4444;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</div>  -->

<div class="main">
    <div class="header">
        <div><h2 style="margin:0;">Admin Dashboard</h2></div>
        <div class="profile-container" id="profileToggle">
            <div class="profile">
                <div style="text-align: right;">
                    <small style="color:#94a3b8;">Welcome,</small><br>
                    <b><?php echo $_SESSION['user_name'] ?? 'Admin'; ?></b>
                </div>
                <img src="uploads/admin.jpg" alt="Admin" onerror="this.src='https://via.placeholder.com/40'">
            </div>
            <div class="dropdown-menu" id="myDropdown">
                <a href="profile_view.php">👁️ View Profile</a>
                <a href="profile_edit.php">✏️ Edit Profile</a>
                <hr style="border:0; border-top:1px solid #334155; margin:0;">
                <a href="logout.php" style="color: var(--danger);">🔒 Logout</a>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <i class="fas fa-shopping-cart"></i>
            <h2><?php echo $total_orders; ?></h2>
            <p>Total Orders</p>
        </div>
        <div class="stat-card">
            <i class="fas fa-users"></i>
            <h2><?php echo $total_users; ?></h2>
            <p>Total Users</p>
        </div>
        <div class="stat-card">
            <i class="fas fa-box"></i>
            <h2><?php echo $total_products; ?></h2>
            <p>Products</p>
        </div>
        <div class="stat-card">
            <i class="fas fa-rupee-sign"></i>
            <h2>₹<?php echo number_format($total_revenue); ?></h2>
            <p>Revenue</p>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="table-box">
        <h3 style="margin-bottom: 15px;"><i class="fas fa-clock"></i> Recent Orders</h3>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Product</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($latest_orders && $latest_orders->num_rows > 0): ?>
                        <?php while($order = $latest_orders->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['product_name'] ?? 'N/A'); ?></td>
                                <td>₹<?php echo number_format($order['amount'] ?? 0); ?></td>
                                <td><span class="badge-pending"><?php echo $order['status'] ?? 'Pending'; ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">No orders yet</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Messages -->
    <div class="table-box">
        <h3 style="margin-bottom: 15px;"><i class="fas fa-envelope"></i> Recent Messages</h3>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($latest_messages && $latest_messages->num_rows > 0): ?>
                        <?php while($msg = $latest_messages->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($msg['name']); ?></td>
                                <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                <td><?php echo substr(htmlspecialchars($msg['message']), 0, 40); ?>...</td>
                                <td>
                                    <?php if($msg['status'] == 'Unread'): ?>
                                        <span class="badge-unread">Unread</span>
                                    <?php else: ?>
                                        <span class="badge-read">Read</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">No messages yet</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    // PROFILE DROPDOWN
    $("#profileToggle").click(function(e){
        e.stopPropagation();
        $("#myDropdown").fadeToggle(200);
    });

    $(document).click(function(){
        $("#myDropdown").fadeOut(200);
    });
});
</script>

</body>
</html>