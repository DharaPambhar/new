<?php
include('db.php');

// Maan lijiye aapka purana password 'admin123' tha
$new_password = password_hash('12345678', PASSWORD_DEFAULT);
$email = 'admin@gmail.com'; // Apna email yahan likhein

$sql = "UPDATE users SET password = ? WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $new_password, $email);

if($stmt->execute()){
    echo "Password hash ho gaya hai! Ab login try karein.";
} else {
    echo "Error: " . $conn->error;
}
?>