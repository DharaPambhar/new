<div class="sidebar">
    <div class="profile">
        <img src="<?php echo $profile_pic . '?t=' . time(); ?>" alt="Profile">
        <h4><?php echo htmlspecialchars($user_data['name']); ?></h4>
        <p><?php echo htmlspecialchars($user_data['email']); ?></p>
    </div>

    <div class="menu">
        <a href="dashboard.php" class="active">🏠 Home</a>
        <a href="cart.php">🛒 My Cart</a>
        <a href="profile.php">👤 My Profile</a>
        <a href="address.php">📍 Address</a>
        <a href="notifications.php">🔔 Notifications</a>
        <a href="editProfile.php">✏️ Edit Profile</a>
        <a href="index.php">🌐 View Website</a>
        <a href="settings.php">⚙️ Settings</a>
        <a href="logout.php" class="logout">🚪 Logout</a>
    </div>
</div>