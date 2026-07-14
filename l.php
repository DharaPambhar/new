<?php
session_start();
include 'db.php'; // Ensure this file defines $conn

$error_message = "";

if (isset($_POST['login_btn'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // 1. Fetch user by email
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // 2. Verify Hashed Password
        if (password_verify($password, $user['password'])) {
            
            // Set Sessions
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = trim(strtolower($user['role'])); // Force lowercase to avoid matching errors

            // 3. Dynamic Redirect based on Role
            if ($_SESSION['user_role'] == 'admin') {
                header("Location: admin_dashboard.php");
            } if($_SESSION['user_role'] == 'user') {
                header("Location: dashboard.php");
            }
            exit();
            
        } else {
            $error_message = "Invalid password. Please try again.";
        }
    } else {
        $error_message = "No account found with this email.";
    }
}
?>
<?php
session_start();
include 'db_config.php'; // ખાતરી કરો કે આ ફાઈલમાં $con વેરિયેબલ છે

$error_message = "";

if (isset($_POST['login_btn'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = $_POST['password'];

    // ૧. ડેટાબેઝમાં ઈમેઈલ ચેક કરો
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // ૨. પાસવર્ડ વેરીફાય કરો (Hashed Password સાથે મેચ કરશે)
        if (password_verify($password, $user['password'])) {
            
            // જો લોગિન સફળ થાય તો સેશન બનાવો
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            // રીડાયરેક્ટ કરો
            header("Location: index.php");
            exit();
        } else {
            $error_message = "Invalid password. Please try again.";
        }
    } else {
        $error_message = "No account found with this email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Perfume Palace</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

  <style>

    .error {
        color: #ff6b6b !important;
        font-size: 0.85rem;
    }
    input.error {
        border-color: #ff6b6b !important;
        box-shadow: 0 0 0 4px rgba(255, 107, 107, 0.1) !important;
    }
    .is-valid {
        border-color: #2ecc71 !important;
    }
    :root {
      --deep-navy: #0a192f;      
      --electric-blue: #0077ff;  
      --bg-white: #f8f9fa;         
      --text-muted: #64748b;     
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: var(--bg-white);
      margin: 0;
    }

    /* --- NAVBAR --- */
    .navbar {
      background: var(--deep-navy);
      padding: 15px 0;
      border-bottom: 2px solid var(--electric-blue);
    }
    .navbar .navbar-brand {
      font-family: 'Playfair Display', serif;
      color: #fff !important;
      font-size: 1.5rem;
      letter-spacing: 1px;
    }
    .navbar .nav-link {
      color: #cbd5e1 !important;
      font-weight: 500;
      transition: 0.3s;
      margin: 0 5px;
    }
    .navbar .nav-link:hover, .navbar .nav-link.active {
      color: var(--electric-blue) !important;
    }
    
    /* --- HERO SECTION --- */
    .hero {
      min-height: 90vh;
      display: flex;
      align-items: center;
      padding: 60px 0;
    }
    .hero h1 { 
      font-family: 'Playfair Display', serif; 
      font-size: 3rem; 
      color: var(--deep-navy); 
    }
    .hero-img {
      max-width: 100%;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      border: 1px solid #e2e8f0;
    }

    /* --- LOGIN CARD --- */
    .login-card {
      background: var(--deep-navy);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.3);
      border: 1px solid rgba(0, 119, 255, 0.3);
      width: 100%;
      max-width: 450px;
      margin: 0 auto;
      color: #ffffff;
    }
    .login-card h3 {
      font-family: 'Playfair Display', serif;
      text-align: center;
      margin-bottom: 30px;
      font-weight: 700;
    }
    .form-label { font-weight: 500; color: #ffffff; }
    .form-control {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: #ffffff;
      padding: 12px;
      border-radius: 12px;
    }
    .form-control:focus {
      background: rgba(255, 255, 255, 0.15);
      border-color: var(--electric-blue);
      color: #ffffff;
      box-shadow: 0 0 0 4px rgba(0, 119, 255, 0.2);
    }
    .btn-login {
      background: var(--electric-blue);
      border: none;
      padding: 12px;
      border-radius: 12px;
      font-weight: 600;
      color: white;
      transition: 0.3s;
    }
    .btn-login:hover {
      background: #0056b3;
      transform: translateY(-2px);
    }
    .forgot-link {
      color: var(--electric-blue);
      text-decoration: none;
      font-size: 0.85rem;
    }
    .forgot-link:hover { color: #ffffff; text-decoration: underline; }

    /* --- MODAL STYLING --- */
    .modal-content {
      background: var(--deep-navy);
      border: 1px solid var(--electric-blue);
      border-radius: 20px;
      color: white;
    }
    .text-timer { color: #ffcc00; font-weight: 600; }

    @media (max-width: 768px) {
      .hero { text-align: center; }
      .hero-img { margin-bottom: 30px; max-width: 250px; }
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">Perfume Palace</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
        <li class="nav-item"><a class="nav-link active" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <h1>Welcome Back 🌸</h1>
        <p class="text-muted">Login to explore our luxury fragrances.</p>
        <img src="https://images.pexels.com/photos/7703038/pexels-photo-7703038.jpeg" class="hero-img d-none d-lg-block" alt="Perfume">
      </div>

      <div class="col-lg-5 offset-lg-1">
        <div class="login-card">
          <h3>Login</h3>

          <?php if($error_message != ""): ?>
            <div class="alert alert-danger py-2 small text-center"><?php echo $error_message; ?></div>
          <?php endif; ?>

          <form id="loginForm" method="POST" action="login.php">
            <div class="mb-3">
              <label class="form-label">Email Address</label>
              <input type="email" name="email" class="form-control" placeholder="name@example.com" >
            </div>

            <div class="mb-4">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" placeholder="••••••••" >
              <div class="text-end mt-1">
                <a href="#" class="forgot-link" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">Forgot Password?</a>
              </div>
            </div>

            <button type="submit" name="login_btn" class="btn btn-login w-100">Login Now</button>

            <p class="text-center mt-4 mb-0" style="color: #cbd5e1;">
              Don't have an account? <a href="register.php" style="color: var(--electric-blue); font-weight:600;">Register</a>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- <div class="modal fade" id="forgotPasswordModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">
      <div class="modal-header border-0">
        <h5 class="modal-title">Reset Password</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="step1">
          <p class="small text-secondary">Enter email to receive an OTP.</p>
          <div class="mb-3">
            <input type="email" class="form-control" placeholder="example@mail.com">
          </div>
          <button type="button" class="btn btn-login w-100">Send OTP</button>
        </div>
      </div>
    </div>
  </div>
</div> -->
<?php include 'forgot_password.php'; ?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

<script>
$(document).ready(function() {
    $("#loginForm").validate({
        rules: {
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
                minlength: 6
            }
        },
        messages: {
            email: {
                required: "Please enter your email address",
                email: "Please enter a valid email (e.g. name@example.com)"
            },
            password: {
                required: "Please enter your password",
                minlength: "Password must be at least 6 characters long"
            }
        },
        errorElement: 'div',
        errorPlacement: function(error, element) {
            error.addClass('text-danger small mt-1');
            error.insertAfter(element);
        },
        highlight: function(element) {
            $(element).addClass('is-invalid').removeClass('is-valid');
        },
        unhighlight: function(element) {
            $(element).addClass('is-valid').removeClass('is-invalid');
        }
    });
});
</script>

<?php include 'footer.php'; ?>

</body>
</html>