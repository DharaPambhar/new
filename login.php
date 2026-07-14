<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db_config.php'; 

$error_message = "";

if (isset($_POST['login_btn'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = strtolower(trim($user['role']));
            
            // Role based redirect
            if ($_SESSION['role'] == 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();
        } else {
            $error_message = "Invalid password!";
        }
    } else {
        $error_message = "Email not found!";
    }
}

$is_homepage = true; 
include 'layout.php'; 
?>

<!-- તમારો login form HTML એ જ રાખો... -->




<!-- બાકીનો HTML એ જ રાખો... -->

<section class="py-5" style="background-color: #f0f7ff; min-height: 80vh; display: flex; align-items: center;">
    <div class="container">
        <div class="row align-items-center">
            
            <div class="col-lg-6 d-none d-lg-block text-center">
                <h1 style="font-family: 'Playfair Display', serif; color: #0a192f; font-size: 3.5rem;">Welcome Back 🌸</h1>
                <p class="text-muted mb-4">Login to explore our luxury fragrances collection.</p>
                <img src="https://images.pexels.com/photos/7703038/pexels-photo-7703038.jpeg" 
                     alt="Perfume" 
                     class="img-fluid shadow-lg" 
                     style="border-radius: 30px; max-width: 80%; border: 5px solid white;">
            </div>

            <div class="col-lg-5 offset-lg-1">
                <div class="card border-0 shadow-lg" style="border-radius: 20px; background: #0a192f; color: white;">
                    <div class="card-body p-5">
                        <h3 class="text-center mb-4" style="font-family: 'Playfair Display', serif; font-weight: 700;">Login</h3>
                        
                        <?php if($error_message != ""): ?>
                            <div class="alert alert-danger py-2 small text-center" style="border-radius: 10px;">
                                <i class="fa-solid fa-circle-exclamation me-2"></i> <?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>

                        <form id="loginForm" method="POST" action="login.php">
                            <div class="mb-3">
                                <label class="form-label" style="color: #cbd5e1;">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="name@example.com" required
                                       style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; padding: 12px; border-radius: 10px;">
                            </div>

                            <div class="mb-4">
                                <label class="form-label" style="color: #cbd5e1;">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required
                                       style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; padding: 12px; border-radius: 10px;">
                                <div class="text-end mt-2">
                                    <a href="#" class="small text-info text-decoration-none" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">Forgot Password?</a>
                                </div>
                            </div>

                            <button type="submit" name="login_btn" class="btn btn-primary w-100 fw-bold" 
                                    style="background: #0077ff; border: none; padding: 12px; border-radius: 10px;">
                                Login Now
                            </button>

                            <div class="text-center mt-4">
                                <p style="color: #cbd5e1; font-size: 0.9rem;">
                                    Don't have an account? <a href="register.php" style="color: #0077ff; font-weight: 600; text-decoration: none;">Register Now</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'forgot_password.php'; ?>

<?php include_once 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<script>
$(document).ready(function() {
    $("#loginForm").validate({
        rules: {
            email: { required: true, email: true },
            password: { required: true, minlength: 6 }
        },
        messages: {
            email: { required: "Please Enter email", email: "Invalid email" },
            password: { required: " Please Enter password", minlength: "Min 6 chars" }
        },
        errorElement: 'div',
        errorClass: 'text-danger small mt-1'
    });
});
</script>