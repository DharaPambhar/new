<?php
session_start();
date_default_timezone_set('Asia/Kolkata');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once 'db_config.php';
include 'mailer.php'; 

if(isset($_POST['email']) && !empty($_POST['email'])) {
    $email = mysqli_real_escape_string($con, trim($_POST['email']));
    
    // ૧. યુઝર અસ્તિત્વમાં છે કે નહીં?
    $check_user = mysqli_query($con, "SELECT id FROM users WHERE email = '$email'");
    if(mysqli_num_rows($check_user) == 0) {
        die("not_found"); 
    }

    // ૨. ૨ મિનિટ માટે OTP અને Expiry સેટ કરો
    $otp = rand(100000, 999999);
    $expires_at = date("Y-m-d H:i:s", strtotime('+2 minutes'));

    // ૩. જૂનો ડેટા ક્લીન કરો
    mysqli_query($con, "DELETE FROM password_token WHERE email = '$email'");

    // ૪. નવી એન્ટ્રી ઇન્સર્ટ કરો
    $insert_query = "INSERT INTO password_token (email, otp, otp_attempts, expires_at) 
                     VALUES ('$email', '$otp', 0, '$expires_at')";

    if(mysqli_query($con, $insert_query)) {
        $subject = "Your OTP for Password Reset";
        $body = "Your OTP is: <b>$otp</b>. It is valid for 2 minutes.";
        
        if(sendEmail($email, $subject, $body, "")) {
            $_SESSION['reset_email'] = $email; 
            echo "success";
        } else {
            echo "Email Error: Could not send email.";
        }
    } else {
        die("Database Error: " . mysqli_error($con));
    }
} else {
    echo "Email field is empty!";
}
?>