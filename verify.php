<?php
session_start();
if (isset($_POST['otp'])) {
    if ($_POST['otp'] == $_SESSION['forgot_otp'] && time() <= $_SESSION['otp_expiry']) {
        echo "success";
    } else {
        echo "fail";
    }
}
?>