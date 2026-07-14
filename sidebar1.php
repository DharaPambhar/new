<?php
if (!isset($_SESSION)) {
    session_start();
}

include_once 'db_config.php';

// ✅ ADD THIS LINE (for active menu)
$current_page = basename($_SERVER['PHP_SELF']);

$user_data = [
    'name' => 'User',
    'email' => ''
];
$profile_pic = "https://cdn-icons-png.flaticon.com/512/3135/3135715.png";

if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];

    $stmt = $con->prepare("SELECT name, email, image FROM users WHERE id = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_data = $result->fetch_assoc();

    if (!empty($user_data['image']) && $user_data['image'] != 'default.png') {
        $profile_pic = "uploads/" . $user_data['image'];
    }
}
?>

<style>
.wish-badge {
    background: #dc3545;
    color: white;
    border-radius: 50%;
    padding: 2px 6px;
    font-size: 0.7rem;
    margin-left: 8px;
    display: inline-block;
}
.wish-badge {
    background: #dc3545;
    color: white;
    border-radius: 50%;
    padding: 2px 6px;
    font-size: 0.7rem;
    margin-left: auto;
}
</style>

<div class="sidebar">

    <div class="profile">
        <img src="<?php echo $profile_pic . '?t=' . time(); ?>" alt="Profile">

        <h4>
            <?php echo htmlspecialchars($user_data['name'] ?? 'User'); ?>
        </h4>

        <p>
            <?php echo htmlspecialchars($user_data['email'] ?? ''); ?>
        </p>
    </div>

    <div class="menu">
        <a href="dashboard.php" class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">🏠 Home</a>
        <a href="cart.php" class="<?= ($current_page == 'cart.php') ? 'active' : '' ?>">🛒 My Cart</a>

        <a href="wishlist.php" class="<?= ($current_page == 'wishlist.php') ? 'active' : '' ?>">
            <span>❤️</span> Wishlist
            <?php 
            if(isset($_SESSION['user_id'])){
                $uid = $_SESSION['user_id'];
                $wish_q = mysqli_query($con, "SELECT COUNT(*) as total FROM wishlist WHERE user_id = '$uid'");
                $wish_data = mysqli_fetch_assoc($wish_q);
                $wish_total = $wish_data['total'] ?? 0;

                if($wish_total > 0){
                    echo '<span class="wish-badge">' . $wish_total . '</span>';
                }
            }
            ?>
        </a>

        <a href="order.php" class="<?= ($current_page == 'order.php') ? 'active' : '' ?>">📦 My Orders</a>

        <a href="my_offers.php" class="<?= ($current_page == 'my_offers.php') ? 'active' : '' ?>">
            <span><i class="fas fa-tag"></i></span> My Offers
        </a>

        <a href="profile.php" class="<?= ($current_page == 'profile.php') ? 'active' : '' ?>">👤 My Profile</a>
        <a href="address.php" class="<?= ($current_page == 'address.php') ? 'active' : '' ?>">📍 Address</a>
        <a href="notifications.php" class="<?= ($current_page == 'notifications.php') ? 'active' : '' ?>">🔔 Notifications</a>
        <a href="editProfile.php" class="<?= ($current_page == 'editProfile.php') ? 'active' : '' ?>">✏️ Edit Profile</a>
        <a href="index.php" class="<?= ($current_page == 'index.php') ? 'active' : '' ?>">🌐 View Website</a>
        <a href="settings.php" class="<?= ($current_page == 'settings.php') ? 'active' : '' ?>">⚙️ Settings</a>
        <a href="logout.php" class="logout">🚪 Logout</a>
    </div>

</div>