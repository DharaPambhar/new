<?php 
session_start(); 
include_once 'db_config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
} 

$current_user_id = $_SESSION['user_id'];

/* ===============================
   FETCH USER INFO
================================ */
$user_stmt = $con->prepare("SELECT name, email, image FROM users WHERE id = ?");
$user_stmt->bind_param("i", $current_user_id);
$user_stmt->execute();
$user_data = $user_stmt->get_result()->fetch_assoc();

$display_name = htmlspecialchars($user_data['name'] ?? 'User');
$display_email = htmlspecialchars($user_data['email'] ?? '');

// Profile image logic
$profile_pic = (!empty($user_data['image']) && $user_data['image'] !== 'default.png') 
    ? "uploads/" . $user_data['image'] 
    : "https://cdn-icons-png.flaticon.com/512/3135/3135715.png";

/* ===============================
   FETCH ADDRESS FROM DB
================================ */
$addr_stmt = $con->prepare("SELECT * FROM addresses WHERE user_id = ?");
$addr_stmt->bind_param("i", $current_user_id);
$addr_stmt->execute();
$address = $addr_stmt->get_result()->fetch_assoc();

// Default values if no address exists
$name  = $address['full_name'] ?? $display_name;
$line1 = $address['address_line1'] ?? "No address added yet.";
$line2 = $address['address_line2'] ?? "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Address | Perfume Palace</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-bg: #030a15;
            --main-bg: #0a192f;
            --accent-blue: #3a86ff;
            --menu-hover: rgba(255,255,255,0.08);
            --text-gray: #a0aec0;
            --card-bg: rgba(255,255,255,0.05);
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            background: var(--main-bg);
            color: #fff;
            display: flex;
            min-height: 100vh;
        }

        /* --- SIDEBAR STYLES --- */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255,255,255,0.05);
            overflow-y: auto; /* સાઇડબાર સ્ક્રોલ થશે */
            scrollbar-width: thin;
            z-index: 1000;
        }

        /* સ્ક્રોલબારને સુંદર બનાવવા માટે */
        .sidebar::-webkit-scrollbar { width: 5px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }

        .profile {
            text-align: center;
            padding: 30px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .profile img {
            width: 75px;  /* ફોટોની સાઈઝ પરફેક્ટ કરી દીધી */
            height: 75px;
            border-radius: 50%;
            border: 2px solid var(--accent-blue);
            object-fit: cover;
            margin-bottom: 12px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .profile h3 { margin: 5px 0; font-size: 1rem; color: #fff; }
        .profile p { font-size: 0.75rem; color: var(--text-gray); margin: 0; }

        .menu { padding: 20px 15px; flex-grow: 1; }

        .menu a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            text-decoration: none;
            color: var(--text-gray);
            border-radius: 10px;
            margin-bottom: 5px;
            transition: 0.3s;
            font-size: 0.9rem;
        }

        .menu a span { margin-right: 12px; font-size: 1.1rem; }

        .menu a:hover, .menu a.active {
            background: var(--menu-hover);
            color: #fff;
        }

        .menu a.active { 
            border-left: 4px solid var(--accent-blue); 
            border-radius: 0 10px 10px 0; 
            background: var(--menu-hover);
        }

        .logout { color: #ff5e5e !important; margin-top: auto; padding: 20px 15px; }

        /* --- MAIN CONTENT STYLES --- */
        .main {
            margin-left: 260px; /* સાઇડબાર જેટલી જગ્યા છોડવી */
            padding: 50px;
            width: calc(100% - 260px);
            box-sizing: border-box;
        }

        .card {
            background: var(--card-bg);
            padding: 40px;
            border-radius: 20px;
            max-width: 600px;
            border: 1px solid rgba(255,255,255,0.08);
        }

        h2 { margin-bottom: 30px; font-weight: 700; font-size: 2rem; }

        .address-box h3 { margin: 0 0 10px; color: var(--accent-blue); }
        .address-box p { color: #cbd5e1; line-height: 1.6; margin: 5px 0; font-size: 1rem; }

        /* Form Styling */
        label { display: block; margin-bottom: 8px; font-size: 0.9rem; color: var(--text-gray); }
        input {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.2);
            color: #fff;
            box-sizing: border-box;
            font-size: 0.95rem;
        }

        input:focus { outline: 2px solid var(--accent-blue); background: rgba(0,0,0,0.3); }

        button {
            padding: 12px 25px;
            cursor: pointer;
            border-radius: 10px;
            border: none;
            background: var(--accent-blue);
            color: #fff;
            font-weight: 600;
            transition: 0.3s;
        }

        button:hover { opacity: 0.9; transform: translateY(-2px); }
        .btn-cancel { background: transparent; border: 1px solid #444; margin-left: 10px; }

        .validation-error { color: #ff5e5e; font-size: 0.85rem; margin-top: -15px; margin-bottom: 15px; display: block; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="profile">
            <img src="<?php echo $profile_pic; ?>" alt="Profile">
            <h3><?php echo $display_name; ?></h3>
            <p><?php echo $display_email; ?></p>
        </div>

        <div class="menu">
            <a href="dashboard.php"><span>🏠</span> Home</a>
            <a href="cart.php"><span>🛒</span> My Cart</a>
            <a href="profile.php"><span>👤</span> My Profile</a>
            <a href="address.php" class="active"><span>📍</span> Address</a>
            <a href="notifications.php"><span>🔔</span> Notifications</a>
            <a href="editProfile.php"><span>✏️</span> Edit Profile</a>
            <a href="index.php">🌐 View Website</a>
            <a href="settings.php"><span>⚙️</span> Settings</a>
            <a href="logout.php" class="logout"><span>🚪</span> Logout</a>
        </div>
    </div>

    <div class="main">
        <h2>Shipping Address</h2>

        <div class="card">
            <div id="viewSection">
                <div class="address-box">
                    <h3 id="txt_name"><?php echo $name; ?></h3>
                    <p id="txt_line1"><?php echo $line1; ?></p>
                    <p id="txt_line2"><?php echo $line2; ?></p>
                </div>
                <button style="margin-top:20px;" onclick="showEdit()">Edit Address</button>
            </div>

            <div id="editSection" style="display:none;">
                <form id="addressForm">
                    <label>Full Name</label>
                    <input type="text" name="name" id="in_name" value="<?php echo htmlspecialchars($name); ?>">
                    
                    <label>Address Line 1 (Street, Area)</label>
                    <input type="text" name="line1" id="in_line1" value="<?php echo htmlspecialchars($line1); ?>">
                    
                    <label>Address Line 2 (City, State, Zip)</label>
                    <input type="text" name="line2" id="in_line2" value="<?php echo htmlspecialchars($line2); ?>">

                    <div style="margin-top: 10px;">
                        <button type="submit">Save Address</button>
                        <button type="button" class="btn-cancel" onclick="hideEdit()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

    <script>
        function showEdit() {
            $("#viewSection").fadeOut(200, function() { $("#editSection").fadeIn(200); });
        }

        function hideEdit() {
            $("#editSection").fadeOut(200, function() { $("#viewSection").fadeIn(200); });
        }

        $(document).ready(function() {
            $("#addressForm").validate({
                rules: {
                    name: { required: true, minlength: 3 },
                    line1: { required: true, minlength: 5 }
                },
                messages: {
                    name: "Please enter your full name",
                    line1: "Please enter a valid address"
                },
                errorClass: "validation-error",
                submitHandler: function(form) {
                    $.ajax({
                        url: "save_address.php",
                        method: "POST",
                        data: $(form).serialize(),
                        dataType: "json",
                        success: function(response) {
                            if(response.status === "success") {
                                $("#txt_name").text(response.name);
                                $("#txt_line1").text(response.line1);
                                $("#txt_line2").text(response.line2);
                                
                                hideEdit();
                                alert("Address saved successfully!");
                            } else {
                                alert("Error: " + response.message);
                            }
                        },
                        error: function() {
                            alert("Could not connect to server. Please try again.");
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>