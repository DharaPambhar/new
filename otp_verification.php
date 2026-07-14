<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify OTP</title>
</head>
<body>

    <h2>Enter OTP</h2>
<p>Please enter the 6-digit OTP sent to your email.</p>
    <input type="text" id="otp_input" placeholder="Enter 6-digit OTP" maxlength="6">
    <button type="button" id="verify_btn">Verify OTP</button>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
    $(document).ready(function() {
        $('#verify_btn').click(function() {
            var otp_val = $('#otp_input').val();
            
            // જો ઇનપુટ ખાલી હોય તો
            if(otp_val == "") {
                alert("Please enter OTP");
                return false;
            }

            $.ajax({
                url: 'verify_otp.php', // આ ફાઈલ સર્વર પર હોવી જોઈએ
                type: 'POST',
                data: { otp: otp_val },
                success: function(response) {
                    // .trim() વાપરવું જરૂરી છે જેથી વધારાની જગ્યા દૂર થાય
                    var res = response.trim();
                    
                    if(res == "success") {
                        alert("Success! Now reset your password.");
                        window.location.href = "new_password_page.php";
                    } else if(res == "expired") {
                        alert("This OTP has expired. Please request a new one.");
                    } else if(res == "session_expired") {
                        alert("Session expired. Please start over.");
                    } else {
                        alert("Invalid OTP! Please check again.");
                    }
                }
            });
        });
    });
    </script>

</body>
</html>