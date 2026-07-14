CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);









<?php
session_start();
$conn = new mysqli("localhost", "root", "", "perfume_palace");

$error = "";
$msg = "";

// --- LOGIN LOGIC ---
if (isset($_POST['login_submit'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // પાસવર્ડ ચેક (Registration વખતે password_hash વાપર્યો હોય તો password_verify વાપરવું)
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: index.php"); // લોગિન પછી હોમ પેજ પર જશે
            exit();
        } else {
            $error = "Invalid Password!";
        }
    } else {
        $error = "No user found with this email!";
    }
}

// --- FORGOT PASSWORD LOGIC ---
if (isset($_POST['reset_request'])) {
    $email = mysqli_real_escape_string($conn, $_POST['forgot_email']);
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    
    if ($check->num_rows > 0) {
        // પ્રેક્ટિકલ રીતે અહીં પાસવર્ડ અપડેટ કરવાની લિંક મોકલી શકાય
        $msg = "Success: A reset link has been sent to $email";
    } else {
        $error = "Email not registered!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login - Perfume Palace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
<body>

<section class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5 card p-4 shadow">
            <h3 class="text-center">Login</h3>
            
            <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <?php if($msg) echo "<div class='alert alert-success'>$msg</div>"; ?>

            <form method="POST" action="login.php">
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3 text-end">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#forgotModal" class="text-decoration-none">Forgot Password?</a>
                </div>
                <button type="submit" name="login_submit" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>
</section>

<div class="modal fade" id="forgotModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="POST">
      <div class="modal-header"><h5>Reset Password</h5></div>
      <div class="modal-body">
        <input type="email" name="forgot_email" class="form-control" placeholder="Enter your email" required>
      </div>
      <div class="modal-footer">
        <button type="submit" name="reset_request" class="btn btn-primary">Send Link</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>












Registerion  


<?php
$conn = new mysqli("localhost", "root", "", "perfume_palace");

if (isset($_POST['register_submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // પાસવર્ડ સિક્યોરિટી

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
    
    if ($conn->query($sql)) {
        echo "<script>alert('Registration Successful!'); window.location='login.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>



logout  



<?php
session_start();
session_destroy();
header("Location: login.php");
exit();
?>



navbar  


<?php session_start(); ?>
<ul class="navbar-nav ms-auto">
    <?php if(isset($_SESSION['user_name'])): ?>
        <li class="nav-item"><span class="nav-link text-dark">Hi, <?php echo $_SESSION['user_name']; ?></span></li>
        <li class="nav-item"><a class="nav-link btn btn-danger btn-sm text-white" href="logout.php">Logout</a></li>
    <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
    <?php endif; ?>
</ul>



