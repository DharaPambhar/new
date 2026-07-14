<?php 
session_start(); 
include_once 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
} 

$current_user_id = $_SESSION['user_id'];

// યુઝર ડેટા ફેચ કરો (સાઇડબાર માટે)
$user_stmt = $con->prepare("SELECT name, email, image FROM users WHERE id = ?");
$user_stmt->bind_param("i", $current_user_id);
$user_stmt->execute();
$user_data = $user_stmt->get_result()->fetch_assoc();
$user_stmt->close();

// સાઇડબાર માટે વેરીએબલ સેટ કરો
$display_name = htmlspecialchars($user_data['name'] ?? 'User');
$display_email = htmlspecialchars($user_data['email'] ?? '');

$profile_pic = (!empty($user_data['image']) && $user_data['image'] !== 'default.png') 
    ? "uploads/" . $user_data['image'] 
    : "https://cdn-icons-png.flaticon.com/512/3135/3135715.png";
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings | Password Update</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

    <style>
        :root {
            --primary: #00d2ff;
            --main-bg: #050a18;
            --card-bg: rgba(255, 255, 255, 0.03);
            --border: rgba(255, 255, 255, 0.08);
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--main-bg);
            color: #fff;
            display: flex;
        }

        /* લેઆઉટ સેટિંગ */
        .main-content {
            margin-left: 260px; /* સાઇડબારની જગ્યા */
            padding: 60px;
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .card {
            width: 100%;
            max-width: 500px;
            background: var(--card-bg);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid var(--border);
            backdrop-filter: blur(10px);
        }

        h2 { margin-bottom: 25px; text-align: center; color: var(--primary); }

        .form-group { margin-bottom: 15px; position: relative; }

        input {
            width: 100%;
            padding: 12px;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: #fff;
            box-sizing: border-box;
            outline: none;
        }

        input:focus { border-color: var(--primary); }

        button {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            border: none;
            border-radius: 10px;
            color: #000;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        button:hover { opacity: 0.9; transform: translateY(-2px); }

        /* Validation Error Style */
        label.error {
            color: #ff5e5e;
            font-size: 12px;
            display: block;
            margin-top: 5px;
            margin-left: 5px;
        }

        #msg {
            margin-top: 20px;
            text-align: center;
            font-weight: 600;
            min-height: 20px;
        }
    </style>
</head>

<body>

    <?php include 'sidebar1.php'; ?>

    <div class="main-content">
        <div class="card">
            <h2>Change Password</h2>

            <form id="securityForm">
                <div class="form-group">
                    <input type="password" name="current_password" id="current_password" placeholder="Current Password">
                </div>

                <div class="form-group">
                    <input type="password" name="new_password" id="new_password" placeholder="New Password (min 6 chars)">
                </div>

                <div class="form-group">
                    <input type="password" name="confirm_password" placeholder="Confirm New Password">
                </div>

                <button type="submit" id="submitBtn">Update Password</button>
            </form>

            <div id="msg"></div>
        </div>
    </div>

<script>
$(document).ready(function() {
    // jQuery Validation
    $("#securityForm").validate({
        rules: {
            current_password: {
                required: true
            },
            new_password: {
                required: true,
                minlength: 6
            },
            confirm_password: {
                required: true,
                equalTo: "#new_password"
            }
        },
        messages: {
            current_password: "Please enter your current password",
            new_password: {
                required: "Please provide a new password",
                minlength: "Your password must be at least 6 characters long"
            },
            confirm_password: {
                required: "Please confirm your password",
                equalTo: "Passwords do not match!"
            }
        },

        submitHandler: function(form) {
            $("#submitBtn").attr("disabled", true).text("Processing...");
            $("#msg").html("");

            $.ajax({
                url: "update_password.php",
                type: "POST",
                data: $(form).serialize(),
                success: function(res) {
                    $("#submitBtn").attr("disabled", false).text("Update Password");
                    
                    let data;
                    try {
                        data = typeof res === "object" ? res : JSON.parse(res);
                    } catch(e) {
                        $("#msg").html("<span style='color:red'>❌ Server returned invalid response.</span>");
                        return;
                    }

                    if(data.status == "success") {
                        $("#msg").html("<span style='color:lime'>✅ Password Updated Successfully!</span>");
                        $("#securityForm")[0].reset();
                    } else {
                        $("#msg").html("<span style='color:red'>❌ " + data.message + "</span>");
                    }
                },
                error: function() {
                    $("#submitBtn").attr("disabled", false).text("Update Password");
                    $("#msg").html("<span style='color:red'>❌ Connection Error. Please try again.</span>");
                }
            });
            return false;
        }
    });
});
</script>

</body>
</html>