<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include_once 'db_config.php';

// ૧. લોગિન ચેક
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ૨. યુઝરનો ડેટા ફેચ કરો
$stmt = $con->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// સાઇડબાર ફાઇલ (sidebar1.php) માટે વેરીએબલ સેટ કરો
$user_data = $user; 

// ૩. પ્રોફાઇલ અપડેટ હેન્ડલિંગ
$success_msg = "";

if (isset($_POST['update_profile'])) {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $gender  = $_POST['gender'];
    $city    = $_POST['city'];
    $address = $_POST['address'];

    // ઈમેજ અપલોડ લોજિક
    $profile_image_name = $user['image']; // ડિફોલ્ટ જૂની ઈમેજ રાખો

    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $upload_dir = __DIR__ . "/uploads/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // યુનિક ફાઇલ નામ (Time + Original Name)
        $file_name = time() . "_" . basename($_FILES['profile_image']['name']);
        $target = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target)) {
            $profile_image_name = $file_name;
        }
    }

    // ડેટાબેઝ અપડેટ કરો
    $update_stmt = $con->prepare("UPDATE users SET name=?, email=?, gender=?, city=?, address=?, image=? WHERE id=?");
    $update_stmt->bind_param("ssssssi", $name, $email, $gender, $city, $address, $profile_image_name, $user_id);
    
    if($update_stmt->execute()){
        $success_msg = "Profile updated successfully!";
        
        // અપડેટ થયા પછી નવો ડેટા ફરીથી ફેચ કરો
        $stmt = $con->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $user_data = $user; // સાઇડબાર અપડેટ કરવા માટે
        $stmt->close();
    }
    $update_stmt->close();
}

// ઈમેજ ડિસ્પ્લે લોજિક
$profile_pic = (!empty($user['image']) && $user['image'] != 'default.png')
    ? "uploads/" . $user['image']
    : "https://cdn-icons-png.flaticon.com/512/3135/3135715.png";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile | Perfume Palace</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css"> <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* પેજ સ્પેસિફિક ડિઝાઇન */
        .main { margin-left: 260px; padding: 50px; display: flex; justify-content: center; width: calc(100% - 260px); }
        .card { width: 100%; max-width: 600px; background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 20px; padding: 40px; backdrop-filter: blur(15px); }
        .card h2 { text-align: center; margin-bottom: 25px; color: var(--primary); }
        .success-msg { text-align: center; margin-bottom: 20px; color: #4ade80; background: rgba(74, 222, 128, 0.1); padding: 10px; border-radius: 8px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 8px; font-size: 14px; color: #aaa; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); color: #fff; outline: none; box-sizing: border-box; }
        .form-group textarea { height: 80px; resize: none; }
        .form-group select option { background: #16213e; color: #fff; }
        button { width: 100%; padding: 15px; border: none; border-radius: 12px; background: var(--primary); color: #000; font-weight: 600; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        button:hover { background: #00b3ff; transform: translateY(-2px); }
        .current-img-container { text-align: center; margin-bottom: 20px; }
        .current-img-container img { width: 110px; height: 110px; border-radius: 50%; border: 2px solid var(--primary); object-fit: cover; }
    </style>
</head>
<body>

    <?php include 'sidebar1.php'; ?> 

    <div class="main">
        <div class="card">
            <h2>✏️ Edit Profile</h2>

            <?php if($success_msg): ?>
                <div class="success-msg"><?php echo $success_msg; ?></div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">
                <div class="current-img-container">
                    <img src="<?php echo $profile_pic . '?t=' . time(); ?>" alt="Profile Preview">
                </div>

                <div class="form-group">
                    <label>Change Profile Photo</label>
                    <input type="file" name="profile_image" accept="image/*">
                </div>

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender">
                        <option value="Male" <?php echo ($user['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo ($user['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo ($user['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city" value="<?php echo htmlspecialchars($user['city']); ?>">
                </div>

                <div class="form-group">
                    <label>Home Address</label>
                    <textarea name="address"><?php echo htmlspecialchars($user['address']); ?></textarea>
                </div>

                <button type="submit" name="update_profile">Save Changes</button>
            </form>
        </div>
    </div>

</body>
</html>