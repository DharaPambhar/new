<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start(); 
include_once 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
} 

$user_id = $_SESSION['user_id'];

/* ===============================
   FETCH USER DETAILS (FIXED)
================================ */
$user_stmt = $con->prepare("SELECT name, email, image FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_data = $user_stmt->get_result()->fetch_assoc();
$user_stmt->close();

/* ===============================
   FETCH CART COUNT
================================ */
$cart_stmt = $con->prepare("SELECT COUNT(*) AS total FROM cart WHERE user_id = ?");
$cart_stmt->bind_param("i", $user_id);
$cart_stmt->execute();
$cart_res = $cart_stmt->get_result()->fetch_assoc();
$total_cart = $cart_res['total'] ?? 0;
$cart_stmt->close();

/* ===============================
   FETCH NOTIFICATIONS
================================ */
$notif_stmt = $con->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$notif_stmt->bind_param("i", $user_id);
$notif_stmt->execute();
$notifications = $notif_stmt->get_result();
$notif_stmt->close();

/* ===============================
   PROFILE IMAGE FIX
================================ */
$profile_pic = (!empty($user_data['image']) && $user_data['image'] != 'default.png') 
    ? "uploads/" . $user_data['image'] 
    : "https://cdn-icons-png.flaticon.com/512/3135/3135715.png";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Notifications</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

<style>
/* SAME CSS (no change) */
:root {
    --primary: #00d2ff;
    --bg-gradient: radial-gradient(circle at top left, #16213e, #0f3460, #000);
    --glass: rgba(255, 255, 255, 0.05);
    --border: rgba(255, 255, 255, 0.1);
}
body { margin:0; font-family:'Inter',sans-serif; background:var(--bg-gradient); color:#fff; }

.sidebar { width:260px;height:100vh;position:fixed;background:rgba(0,0,0,0.5);backdrop-filter:blur(20px);border-right:1px solid var(--border); }
.profile { text-align:center;padding:30px 20px;border-bottom:1px solid var(--border); }
.profile img { width:90px;height:90px;border-radius:50%;border:2px solid var(--primary);object-fit:cover; }
.profile h4 { margin:10px 0 5px; }
.profile p { color:#aaa;font-size:14px; }

.menu a { display:block;padding:12px 20px;margin:8px;border-radius:10px;color:#ccc;text-decoration:none; }
.menu a:hover,.menu a.active { background:rgba(255,255,255,0.1);color:#fff; }

.main { margin-left:260px;padding:40px; }
.header-row { display:flex;justify-content:space-between;margin-bottom:20px; }
.mark-read { color:var(--primary);font-size:13px;text-decoration:none; }

.notif-container { display:flex;flex-direction:column;gap:12px; }
.notif-item { background:var(--glass);border:1px solid var(--border);border-radius:12px;padding:15px; }
.notif-item.unread { border-left:4px solid var(--primary); }

.notif-title { font-weight:600;margin-bottom:5px; }
.notif-desc { color:#bbb;font-size:14px; }
.notif-time { font-size:12px;color:#666;margin-top:5px; }

.icon-orange { color:orange; }
.icon-blue { color:#00d2ff; }
.icon-green { color:#4ade80; }
.icon-gold { color:gold; }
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

<div class="main">
    <div class="header-row">
        <h2>Notifications</h2>
        <a href="mark_read.php" class="mark-read">Mark all as read</a>
    </div>

    <div class="notif-container">

    <?php if($notifications->num_rows > 0): ?>
        <?php while($row = $notifications->fetch_assoc()): 
        
            $icon = "🔔";
            $class = "icon-blue";

            if($row['type']=="orange"){ $icon="🔥"; $class="icon-orange"; }
            elseif($row['type']=="green"){ $icon="✔️"; $class="icon-green"; }
            elseif($row['type']=="gold"){ $icon="⭐"; $class="icon-gold"; }
            elseif($row['type']=="blue"){ $icon="📦"; $class="icon-blue"; }
        ?>

        <div class="notif-item <?php echo ($row['is_read']==0)?'unread':''; ?>">
            <div class="notif-title">
                <span class="<?php echo $class; ?>"><?php echo $icon; ?></span>
                <?php echo htmlspecialchars($row['title']); ?>
            </div>

            <div class="notif-desc">
                <?php echo htmlspecialchars($row['message']); ?>
            </div>

            <div class="notif-time">
                <?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?>
            </div>
        </div>

        <?php endwhile; ?>
    <?php else: ?>
        <p>No notifications found</p>
    <?php endif; ?>

    </div>
</div>

</body>
</html>