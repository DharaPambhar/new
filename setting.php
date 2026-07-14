<?php
session_start();

// 1. એડમિન લોગિન ચેક
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}

// 2. ડેટાબેઝ કનેક્શન
$conn = new mysqli("localhost", "root", "", "perfume_palace");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";

// 3. પાસવર્ડ અપડેટ લોજિક
if(isset($_POST['update_password'])){
    $current_pass = $_POST['current_pass'];
    $new_pass     = $_POST['new_pass'];
    $confirm_pass = $_POST['confirm_pass'];
    $user_id      = $_SESSION['user_id'];

    // ડેટાબેઝમાંથી યુઝરનો ડેટા મેળવો
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_data = $result->fetch_assoc();

    if ($user_data) {
        $db_pass = $user_data['password'];

        // પાસવર્ડ વેરિફિકેશન (Hash અને Plain Text બંને માટે)
        $is_valid = false;
        if (password_verify($current_pass, $db_pass)) {
            $is_valid = true; // જો હેશ હોય
        } elseif ($current_pass === $db_pass) {
            $is_valid = true; // જો સાદો ટેક્સ્ટ હોય
        }

        if (!$is_valid) {
            $msg = "<div class='alert error'>Current password is incorrect! ❌</div>";
        } elseif ($new_pass !== $confirm_pass) {
            $msg = "<div class='alert error'>New passwords do not match! ❌</div>";
        } elseif (strlen($new_pass) < 4) {
            $msg = "<div class='alert error'>Password must be at least 4 characters! ⚠️</div>";
        } else {
            // નવા પાસવર્ડને હેશ કરવો (Security માટે)
            $new_hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            
            $upd = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $upd->bind_param("si", $new_hashed, $user_id);
            
            if($upd->execute()){
                $msg = "<div class='alert success'>Password updated successfully! ✅</div>";
            } else {
                $msg = "<div class='alert error'>Something went wrong! ⚠️</div>";
            }
            $upd->close();
        }
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings | Admin Dashboard</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --dark:#0f172a;
            --card:#1e293b;
            --accent:#06b6d4;
            --text:#e2e8f0;
        }

        body { margin:0; display:flex; background:var(--dark); color:var(--text); font-family:sans-serif; }

        /* SIDEBAR */
        .sidebar { 
            width: 250px; background: #020617; height: 100vh; position: fixed; z-index: 100;
            box-shadow: 4px 0 10px rgba(0,0,0,0.3);
        }
        .sidebar-header { padding: 30px 20px; text-align: center; border-bottom: 1px solid #1e293b; margin-bottom: 10px; }
        .sidebar-header h2 { color: var(--accent); margin: 0; font-size: 1.5rem; letter-spacing: 2px; text-transform: uppercase; }
        .sidebar-menu { padding: 10px; }
        .sidebar a { 
            display: flex; align-items: center; padding: 14px 18px; color: #94a3b8; 
            text-decoration: none; border-radius: 8px; margin-bottom: 5px; transition: all 0.3s ease; font-weight: 500;
        }
        .sidebar a i { margin-right: 15px; font-size: 1.1rem; width: 20px; text-align: center; }
        .sidebar a:hover { background: rgba(6, 182, 212, 0.1); color: var(--accent); padding-left: 25px; }
        .sidebar a.active { background: var(--accent); color: #0f172a; box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3); }

        /* MAIN CONTENT */
        .main { flex:1; padding:20px; margin-left: 250px; }

        /* HEADER */
        .header { display:flex; justify-content:space-between; align-items: center; margin-bottom: 30px; }
        .profile-container { position: relative; cursor: pointer; }
        .profile { display:flex; align-items:center; gap:10px; padding: 5px 10px; border-radius: 8px; transition: 0.3s; }
        .profile:hover { background: #1e293b; }
        .profile img { width:45px; height:45px; border-radius:50%; border:2px solid var(--accent); object-fit: cover; }

        .dropdown-menu {
            display: none; position: absolute; right: 0; top: 60px; background: #1e293b;
            min-width: 160px; box-shadow: 0px 8px 16px rgba(0,0,0,0.5); border-radius: 8px;
            z-index: 1000; overflow: hidden; border: 1px solid #334155;
        }
        .dropdown-menu a { color: white; padding: 12px 16px; text-decoration: none; display: block; font-size: 14px; }
        .dropdown-menu a:hover { background-color: var(--accent); color: black; }

        /* FORM CARD */
        .settings-container { display: flex; justify-content: center; margin-top: 30px; }
        .card { 
            background: var(--card); width: 100%; max-width: 450px; padding: 35px; 
            border-radius: 15px; border-bottom: 4px solid var(--accent);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .card h3 { margin: 0 0 25px 0; color: var(--accent); display: flex; align-items: center; gap: 12px; font-size: 1.4rem; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #94a3b8; font-size: 0.9rem; }
        .form-group input { 
            width: 100%; padding: 12px; background: #0f172a; border: 1px solid #334155; 
            color: white; border-radius: 8px; outline: none; box-sizing: border-box; transition: 0.3s;
        }
        .form-group input:focus { border-color: var(--accent); }

        .btn-update { 
            width: 100%; padding: 14px; background: var(--accent); border: none; 
            color: #0f172a; font-weight: bold; border-radius: 8px; cursor: pointer; 
            transition: 0.3s; font-size: 1rem; margin-top: 10px;
        }
        .btn-update:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(6, 182, 212, 0.3); }

        /* ALERTS */
        .alert { padding: 14px; border-radius: 8px; margin-bottom: 25px; text-align: center; font-weight: 500; }
        .error { background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid #ef4444; }
        .success { background: rgba(34, 197, 94, 0.15); color: #4ade80; border: 1px solid #22c55e; }
    </style>
</head>
<body>
<?php include_once 'admin_sidebar.php';?>

<!-- <div class="sidebar">
    <div class="sidebar-header">
        <h2>ADMIN</h2>
    </div>
    <div class="sidebar-menu">
        <a href="admin_dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="users.php"><i class="fas fa-users"></i> Users</a>
        <a href="products.php"><i class="fas fa-bottle-droplet"></i> Products</a>
        <a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
        <a href="messages.php"><i class="fas fa-envelope"></i> Messages</a>
        <a href="manage_about.php"><i class="fas fa-info-circle"></i> Manage About</a>
        <a href="setting.php" class="active"><i class="fas fa-cog"></i> Settings</a>
        
        <div style="margin-top: 30px; border-top: 1px solid #1e293b; padding-top: 10px;">
            <a href="logout.php" style="color: #ef4444;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</div> -->

<div class="main">
    <div class="header">
        <h2>Settings</h2>
        <div class="profile-container" id="profileToggle">
            <div class="profile">
                <div style="text-align: right;">
                    <small>Admin Account</small><br>
                    <b><?= $_SESSION['user_name'] ?></b>
                </div>
                <img src="uploads/admin.jpg" alt="Admin">
            </div>
            <div class="dropdown-menu" id="myDropdown">
                <a href="profile_view.php"><i class="fas fa-user-circle"></i> View Profile</a>
                <hr style="border: 0; border-top: 1px solid #334155; margin: 0;">
                <a href="logout.php" style="color: #ff4d4d;"><i class="fas fa-power-off"></i> Logout</a>
            </div>
        </div>
    </div>

    <div class="settings-container">
        <div class="card">
            <h3><i class="fas fa-shield-alt"></i> Security Settings</h3>
            
            <?= $msg; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_pass" required placeholder="Enter current password">
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_pass" required placeholder="Enter new password">
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_pass" required placeholder="Re-type new password">
                </div>
                <button type="submit" name="update_password" class="btn-update">
                    <i class="fas fa-save"></i> Save New Password
                </button>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    // Profile Dropdown Toggle
    $("#profileToggle").click(function(e){
        e.stopPropagation();
        $("#myDropdown").fadeToggle(200);
    });

    $(document).click(function(){
        $("#myDropdown").fadeOut(200);
    });

    // સાઇડબારની લિંક્સના એક્ટિવ સ્ટેટ માટે (ઓપ્શનલ)
    if(window.location.href.indexOf("setting.php") > -1) {
        $(".sidebar-menu a").removeClass("active");
        $(".sidebar-menu a[href='setting.php']").addClass("active");
    }
});
</script>

</body>
</html>