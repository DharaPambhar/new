<?php
session_start();
include_once 'db_config.php';
date_default_timezone_set('Asia/Kolkata');

if (isset($_POST['otp'])) {
    $email = isset($_SESSION['reset_email']) ? $_SESSION['reset_email'] : '';
    $user_otp = mysqli_real_escape_string($con, $_POST['otp']);
    $current_time = date("Y-m-d H:i:s");

    if(empty($email)) {
        die("session_expired");
    }

    // ૧. પહેલા ચેક કરો કે આ ઈમેઈલ માટે ટોકન અસ્તિત્વમાં છે કે નહીં
    $check_sql = "SELECT * FROM password_token WHERE email='$email' LIMIT 1";
    $result = mysqli_query($con, $check_sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // ૨. પ્રયત્નો (Attempts) ચેક કરો
        if ($row['otp_attempts'] >= 3) {
            mysqli_query($con, "DELETE FROM password_token WHERE email='$email'");
            die("too_many_attempts"); // ૩ થી વધુ ખોટા પ્રયત્નો
        }

        // ૩. સમય (Expiry) ચેક કરો
        if ($current_time > $row['expires_at']) {
            mysqli_query($con, "DELETE FROM password_token WHERE email='$email'");
            die("expired");
        }

        // ૪. OTP મેચ કરો
        if ($row['otp'] == $user_otp) {
            echo "success";
            // સફળતા મળે તો સેશન ક્લીન કરો અને ટોકન ડિલીટ કરો
            mysqli_query($con, "DELETE FROM password_token WHERE email='$email'");
        } else {
            // ખોટો OTP હોય તો એટેમ્પ્ટ વધારો
            $new_attempts = $row['otp_attempts'] + 1;
            mysqli_query($con, "UPDATE password_token SET otp_attempts = $new_attempts WHERE email='$email'");
            
            if ($new_attempts >= 3) {
                mysqli_query($con, "DELETE FROM password_token WHERE email='$email'");
                echo "too_many_attempts";
            } else {
                echo "invalid";
            }
        }
    } else {
        echo "not_found";
    }
} else {
    echo "no_otp_received";
}
?>