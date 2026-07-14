<?php
session_start();
echo "<pre>";
echo "Session Data:<br>";
print_r($_SESSION);
echo "</pre>";

echo "Is logged in? " . (isset($_SESSION['user_id']) ? "YES" : "NO") . "<br>";
echo "Role: " . ($_SESSION['role'] ?? 'Not set') . "<br>";

echo '<br><a href="dashboard.php">Go to Dashboard</a><br>';
echo '<a href="admin_dashboard.php">Go to Admin Dashboard</a><br>';
echo '<a href="logout.php">Logout</a>';
?>