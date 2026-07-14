<?php
session_start();
$conn = new mysqli("localhost", "root", "", "perfume_palace");
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$user_id = $_SESSION['user_id'];
$msg = "";
$current_page = basename($_SERVER['PHP_SELF']);

if(isset($_POST['update'])){
    $new_name = $_POST['name'];
    $new_pass = $_POST['password'];
    
    if(!empty($_FILES['profile_pix']['name'])){
        move_uploaded_file($_FILES['profile_pix']['tmp_name'], "uploads/admin.jpg");
        $msg = "✅ Photo & ";
    }

    if(!empty($new_pass)){
        $stmt = $conn->prepare("UPDATE users SET name=?, password=? WHERE id=?");
        $stmt->bind_param("ssi", $new_name, $new_pass, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=? WHERE id=?");
        $stmt->bind_param("si", $new_name, $user_id);
    }
    
    if($stmt->execute()){
        $_SESSION['user_name'] = $new_name;
        $msg .= "✅ Profile Updated!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <style>
        :root { --dark:#0f172a; --card:#1e293b; --accent:#06b6d4; --text:#e2e8f0; }
        body { margin:0; display:flex; background:var(--dark); color:var(--text); font-family:sans-serif; }
        
        .sidebar { width:220px; background:#020617; height:100vh; position: fixed; }
        .sidebar h2 { text-align:center; color:var(--accent); padding: 20px 0; }
        .sidebar a { display:block; padding:15px; color:white; text-decoration:none; transition: 0.3s; }
        .sidebar a:hover { background:var(--card); color:var(--accent); }
        .active { background:var(--accent) !important; color:black !important; font-weight: bold; }

        .main { flex:1; margin-left: 220px; padding: 40px; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        
        .edit-box { background:var(--card); padding:30px; border-radius:12px; width:450px; box-shadow:0 10px 25px rgba(0,0,0,0.4); }
        .edit-box h2 { color:var(--accent); margin-top:0; text-align: center; }
        
        .current-img { display: block; width: 100px; height: 100px; border-radius: 50%; border: 2px solid var(--accent); margin: 0 auto 15px; object-fit: cover; }
        
        label { display: block; margin-top: 15px; font-size: 14px; color: #94a3b8; }
        input { width:100%; padding:12px; margin:8px 0; background:#020617; border:1px solid #334155; color:white; border-radius:5px; box-sizing: border-box; }
        
        .btn-save { width:100%; padding:12px; background:var(--accent); border:none; color:black; font-weight:bold; cursor:pointer; border-radius:5px; margin-top: 20px; transition: 0.3s; }
        .btn-save:hover { opacity: 0.9; }
        .alert { background: #064e3b; color: #34d399; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align:center; }
    </style>
</head>
<body>
<?php include_once 'admin_sidebar.php';?>

<!-- <div class="sidebar">
    <h2>ADMIN</h2>
    <a href="admin_dashboard.php" class="<?= ($current_page == 'admin_dashboard.php') ? 'active' : '' ?>">Dashboard</a>
    <a href="users.php">Users</a>
    <a href="products.php">Products</a>
    <a href="orders.php">Orders</a>
    <a href="offers.php">Offers</a>
    <a href="messages.php">Messages</a>
    <a href="manage_about.php" class="active">Manage About</a>
    <a href="index.php" target="_blank" rel="noopener noreferrer"><span>🌐</span> View Website</a>
     <a href="profile_edit.php" class="<?= ($current_page == 'profile_edit.php') ? 'active' : '' ?>">Edit Profile</a> 
    <a href="logout.php">Logout</a>
</div> -->

<div class="main">
    <div class="edit-box">
        <h2>Update Profile</h2>
        <?php if($msg != "") echo "<div class='alert'>$msg</div>"; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <img src="uploads/admin.jpg?t=<?php echo time(); ?>" class="current-img">
            
            <label>Change Profile Photo</label>
            <input type="file" name="profile_pix" accept="image/*">

            <label>Full Name</label>
            <input type="text" name="name" value="<?php echo $_SESSION['user_name']; ?>" required>
            
            <label>New Password (Leave blank to keep current)</label>
            <input type="password" name="password" placeholder="Enter new password">
            
            <button type="submit" name="update" class="btn-save">Save Changes</button>
        </form>
    </div>
</div>

</body>
</html>