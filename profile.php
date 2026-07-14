<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start(); 
include_once 'db_config.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
} 

$user_id = $_SESSION['user_id'];

// Fetch user data (FIXED)
$stmt = $con->prepare("SELECT name, email, gender, city, address, image, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user_data) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Variables
$name    = htmlspecialchars($user_data['name']);
$email   = htmlspecialchars($user_data['email']);
// $phone   = htmlspecialchars($user_data['phone'] ?? 'Not Provided');
$gender  = htmlspecialchars($user_data['gender'] ?? 'Not Specified');
$city    = htmlspecialchars($user_data['city'] ?? 'N/A');
$address = htmlspecialchars($user_data['address'] ?? 'No address');

// Date
$member_since = (!empty($user_data['created_at'])) 
    ? date("F Y", strtotime($user_data['created_at'])) 
    : "January 2026";

/* ===========================
   PROFILE IMAGE FIX
=========================== */
$profile_pic = (!empty($user_data['image']) && $user_data['image'] != 'default.png') 
    ? "uploads/" . $user_data['image'] 
    : "https://cdn-icons-png.flaticon.com/512/3135/3135715.png";

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<style>
:root { 
    --primary:#00d2ff; 
    --glass: rgba(255,255,255,0.05); 
    --border: rgba(255,255,255,0.1); 
}

body { 
    margin:0; 
    font-family:'Inter',sans-serif; 
    background: radial-gradient(circle,#16213e,#0f3460,#000); 
    color:#fff;
}

/* Sidebar */


.sidebar { width:260px;height:100vh;position:fixed;background:rgba(0,0,0,0.5);backdrop-filter:blur(20px);border-right:1px solid var(--border); }
.profile { text-align:center;padding:30px 20px;border-bottom:1px solid var(--border); }
.profile img { width:90px;height:90px;border-radius:50%;border:2px solid var(--primary);object-fit:cover; }
.profile h4 { margin:10px 0 5px; }
.profile p { color:#aaa;font-size:14px; }

/* Menu */
.menu a { 
    display:flex; 
    padding:12px 20px; 
    margin:8px; 
    border-radius:10px; 
    color:#ccc; 
    text-decoration:none; 
}

.menu a:hover, .menu a.active { 
    background:rgba(255,255,255,0.1); 
    color:#fff; 
}

/* Main */
.main { 
    margin-left:260px; 
    padding:40px; 
}

.card { 
    background:var(--glass); 
    border:1px solid var(--border); 
    border-radius:20px; 
    padding:30px; 
    backdrop-filter:blur(15px); 
}

.grid { 
    display:grid; 
    grid-template-columns:1fr 1fr; 
    gap:30px; 
}

.label { color:#aaa; font-size:14px; }
.value { font-weight:600; margin-top:5px; }

hr { opacity:0.1; margin:25px 0; }

.status { 
    background:#28a745; 
    padding:5px 12px; 
    border-radius:8px; 
    font-size:13px; 
}
</style>
</head>

<body>
<?php include 'sidebar1.php'; ?>
<!-- <div class="sidebar">
    <div class="profile">
         ✅ FIXED IMAGE 
        <img src="<?php echo $profile_pic . '?t=' . time(); ?>">
        <h4><?php echo htmlspecialchars($user_data['name']); ?></h4>
        <p><?php echo htmlspecialchars($user_data['email']); ?></p>
    </div>

    <div class="menu">
        <a href="dashboard.php">🏠 Home</a>
        <a href="cart.php"><span>🛒</span> My Cart</a>
        <a href="profile.php">👤 My Profile</a>
        <a href="address.php">📍 Address</a>
        <a href="notifications.php" class="active">🔔 Notifications</a>
        <a href="editProfile.php">✏️ Edit Profile</a>
        <a href="settings.php">⚙️ Settings</a>
        <a href="logout.php" style="color:red;">🚪 Logout</a>
    </div>
</div> -->

<!-- Main -->
<div class="main">
    <div class="card">
        <h2>Personal Information</h2>
        <hr>

        <div class="grid">
            <div>
                <div class="label">Full Name</div>
                <div class="value"><?php echo $name; ?></div>
            </div>

            <div>
                <div class="label">Email</div>
                <div class="value"><?php echo $email; ?></div>
            </div>

            <!-- <div>
                <div class="label">Phone</div>
                <div class="value"><?php echo $phone; ?></div>
            </div> -->

            <div>
                <div class="label">Gender</div>
                <div class="value"><?php echo $gender; ?></div>
            </div>
        </div>

        <hr>

        <h3>Location</h3>

        <div class="grid">
            <div>
                <div class="label">Address</div>
                <div class="value"><?php echo $address; ?></div>
            </div>

            <div>
                <div class="label">City</div>
                <div class="value"><?php echo $city; ?></div>
            </div>
        </div>

        <hr>

        <div class="grid">
            <div>
                <div class="label">Member Since</div>
                <div class="value"><?php echo $member_since; ?></div>
            </div>

            <div>
                <div class="label">Status</div>
                <div class="value">
                    <span class="status">Verified</span>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>