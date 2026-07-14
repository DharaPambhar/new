<?php
session_start();
$conn = new mysqli("localhost", "root", "", "perfume_palace");

if ($conn->connect_error) {
    die("Connection failed");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password']; 

    // Simple query (Note: In production, use password_hash/verify)
    $sql = "SELECT id, name, role FROM users WHERE email='$email' AND password='$password' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Set Sessions
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role']; 

        // Return the role to jQuery
        echo $user['role']; 
    } else {
        echo "invalid";
    }
    exit();
}
?>