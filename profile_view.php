<?php
session_start();

// FIX: Use correct session variable name
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){    
    header("Location: login.php");
    exit();
}

// Current page check
$current_page = basename($_SERVER['PHP_SELF']);

// Get admin data from database
include 'db_config.php';
$admin_id = $_SESSION['user_id'];
$query = "SELECT name, email, image, created_at FROM users WHERE id = $admin_id";
$result = mysqli_query($con, $query);
$admin_data = mysqli_fetch_assoc($result);

if(!$admin_data){
    $admin_data = ['name' => $_SESSION['user_name'] ?? 'Admin', 'email' => 'admin@perfume.com', 'image' => '', 'created_at' => date('Y-m-d')];
}

// Fix: Profile image path
$profile_img = "https://cdn-icons-png.flaticon.com/512/3135/3135715.png"; // Default

if(!empty($admin_data['image']) && $admin_data['image'] != 'default.png' && $admin_data['image'] != null){
    // Check if image exists in uploads folder
    $image_path = "uploads/" . $admin_data['image'];
    if(file_exists($image_path)){
        $profile_img = $image_path;
    } else {
        // Try without uploads/ if already has path
        if(file_exists($admin_data['image'])){
            $profile_img = $admin_data['image'];
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Profile | Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --dark:#0f172a; --card:#1e293b; --accent:#06b6d4; --text:#e2e8f0; }
        body { margin:0; display:flex; background:var(--dark); color:var(--text); font-family:sans-serif; }
        
        /* SIDEBAR */
        .sidebar { width:220px; background:#020617; height:100vh; position: fixed; overflow-y: auto; }
        .sidebar h2 { text-align:center; color:var(--accent); padding: 20px 0; margin:0; }
        .sidebar a { display:block; padding:12px 18px; color:white; text-decoration:none; transition: 0.3s; }
        .sidebar a:hover { background:var(--card); color:var(--accent); }
        .sidebar a i { margin-right: 10px; width: 20px; }
        
        /* Active Class */
        .active { background:var(--accent) !important; color:black !important; font-weight: bold; }

        /* MAIN CONTENT */
        .main { flex:1; margin-left: 220px; padding: 40px; display: flex; justify-content: center; align-items: center; min-height: 100vh; box-sizing: border-box; }
        
        .profile-card { 
            background:var(--card); padding:40px; border-radius:15px; 
            text-align:center; width:450px; box-shadow:0 10px 30px rgba(0,0,0,0.5); 
            border-top: 5px solid var(--accent); 
        }
        .profile-card img { 
            width:130px; height:130px; border-radius:50%; border:3px solid var(--accent); 
            margin-bottom:20px; object-fit:cover; 
            background: #1e293b;
        }
        .profile-card h2 { margin:10px 0; color:var(--accent); font-size: 24px; }
        .info-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #334155; }
        .btn-edit { display:inline-block; margin-top:25px; padding:12px 25px; background:var(--accent); color:black; text-decoration:none; border-radius:5px; font-weight:bold; transition: 0.3s; }
        .btn-edit:hover { opacity: 0.9; transform: scale(1.05); }
        
        /* Debug info */
        .debug { background: #334155; padding: 10px; margin-top: 20px; border-radius: 5px; font-size: 12px; text-align: left; display: none; }
    </style>
</head>
<body>
<?php include_once 'admin_sidebar.php';?>

<div class="main">
    <div class="profile-card">
        <img src="<?php echo $profile_img; ?>?t=<?php echo time(); ?>" alt="Admin">
        <h2><?php echo htmlspecialchars($admin_data['name']); ?></h2>
        
        <div class="info-row">
            <span><i class="fas fa-envelope"></i> Email:</span> 
            <strong><?php echo htmlspecialchars($admin_data['email']); ?></strong>
        </div>
        <div class="info-row">
            <span><i class="fas fa-user-shield"></i> Role:</span> 
            <strong style="color: var(--accent);">Administrator</strong>
        </div>
        <div class="info-row">
            <span><i class="fas fa-id-card"></i> User ID:</span> 
            <strong>#<?php echo $_SESSION['user_id']; ?></strong>
        </div>
        <div class="info-row">
            <span><i class="fas fa-calendar"></i> Member Since:</span> 
            <strong><?php echo date('d M Y', strtotime($admin_data['created_at'] ?? 'now')); ?></strong>
        </div>
        <div class="info-row">
            <span><i class="fas fa-circle"></i> Status:</span> 
            <strong style="color:#22c55e;">● Online</strong>
        </div>
        
        <a href="profile_edit.php" class="btn-edit">
            <i class="fas fa-edit"></i> Edit Profile Details
        </a>
    </div>
</div>

</body>
</html>