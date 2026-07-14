<?php
session_start();
include 'db_config.php'; 
require_once 'mailer1.php'; 
$message = "";

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($con, $_POST['fullname']); 
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $dob = mysqli_real_escape_string($con, $_POST['dob']);
    $city = mysqli_real_escape_string($con, $_POST['city']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $gender = isset($_POST['gender']) ? mysqli_real_escape_string($con, $_POST['gender']) : ""; 
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    if($password !== $confirmPassword){
        $message = "<div class='alert alert-warning'>Passwords do not match!</div>";
    } else {
        $check_email = mysqli_query($con, "SELECT email FROM users WHERE email='$email'");
        if(mysqli_num_rows($check_email) > 0){
            $message = "<div class='alert alert-warning'>This email is already registered!</div>";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Image Upload Logic
            $profile_image = '';
            if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
                $uploads_dir = 'uploads/';
                if(!is_dir($uploads_dir)){ mkdir($uploads_dir, 0755, true); }
                $file_name = time().'_'.basename($_FILES['image']['name']);
                move_uploaded_file($_FILES['image']['tmp_name'], $uploads_dir . $file_name);
                $profile_image = $file_name;
            }

            $sql = "INSERT INTO users (name, email, dob, city, address, gender, password, role, image) 
                    VALUES ('$name', '$email', '$dob', '$city', '$address', '$gender', '$hashed_password', 'user', '$profile_image')";
            
            if(mysqli_query($con, $sql)){
                $subject = "Welcome to Perfume Palace!";
                $body = "
                    <div style='font-family: Arial, sans-serif; border: 1px solid #ddd; padding: 20px;'>
                        <h2 style='color: #0077ff;'>Hi $name,</h2>
                        <p>Thank you for registering at <b>Perfume Palace</b>.</p>
                        <p>Your account details:</p>
                        <ul>
                            <li><b>Name:</b> $name</li>
                            <li><b>Email:</b> $email</li>
                            <li><b>City:</b> $city</li>
                        </ul>
                        <p>You can now log in and explore our exclusive collection.</p>
                        <br>
                        <p>Best Regards,<br><b>Perfume Palace Team</b></p>
                    </div>
                ";

                if(sendEmail($email, $subject, $body)){
                    echo "<script>alert('Registration Successful! Confirmation email sent.'); window.location.href='login.php';</script>";
                } else {
                    echo "<script>alert('Registered successfully, but failed to send email.'); window.location.href='login.php';</script>";
                }
                exit();
            } else {
                $message = "<div class='alert alert-danger'>Database Error: ".mysqli_error($con)."</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Perfume Palace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root { --deep-navy: #0a192f; --electric-blue: #0077ff; --soft-blue: #f0f7ff; --text-main: #1e293b; }
        body { font-family: 'Inter', sans-serif; background-color: var(--soft-blue); color: var(--text-main); }
        
        /* Navbar */
        .navbar { background: var(--deep-navy); padding: 15px 0; border-bottom: 2px solid var(--electric-blue); }
        .navbar .navbar-brand { font-family: 'Playfair Display', serif; color: #fff !important; font-size: 1.5rem; letter-spacing: 1px; }
        .navbar .nav-link { color: #cbd5e1 !important; font-weight: 500; transition: 0.3s; margin: 0 5px; }
        .navbar .nav-link:hover, .navbar .nav-link.active { color: var(--electric-blue) !important; }
        
        /* Register Form */
        .register-section { padding: 60px 20px; }
        .register-card { background: #0a192f; border-radius: 20px; padding: 40px; color: white; max-width: 650px; margin: 0 auto; box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
        .form-label { color: #cbd5e1; font-weight: 500; }
        .btn-register { background: var(--electric-blue); color: white; border: none; padding: 12px; border-radius: 10px; width: 100%; font-weight: 600; }
        .btn-reset { background: transparent; border: 1px solid #475569; color: #cbd5e1; padding: 12px; border-radius: 10px; width: 100%; }
        
        /* Validation Errors */
        label.error { color: #ff6b6b; font-size: 0.85rem; margin-top: 5px; font-weight: 400; }
        input.error, textarea.error { border: 1px solid #ff6b6b !important; }
    </style>
</head>
<body>

<?php include 'layout.php'; ?>

<!-- <nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">Perfume Palace</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link active" href="register.php">Register</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
      </ul>
    </div>
  </div>
</nav> -->

<section class="register-section">
    <div class="register-card">
        <h2 class="text-center mb-4" style="font-family: 'Playfair Display';">Create Account</h2>
        
        <?php echo $message; ?>

        <form id="registrationForm" action="" method="POST" enctype="multipart/form-data">
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="fullname" class="form-control" placeholder="Enter Name">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="email@example.com">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="dob" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">City</label>
                    <input type="text" name="city" class="form-control" placeholder="Your City">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Gender</label>
                <div class="d-flex gap-3 mt-1">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" id="male" value="Male">
                        <label class="form-check-label" for="male">Male</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" id="female" value="Female">
                        <label class="form-check-label" for="female">Female</label>
                    </div>
                </div>
                <div id="gender-error"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2" placeholder="Full Address"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Profile Photo (Optional)</label>
                <input type="file" name="profile_image" class="form-control" accept="image/*">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="******">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="confirmPassword" class="form-control" placeholder="******">
                </div>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" name="register" class="btn btn-register">Register</button>
                <button type="reset" class="btn btn-reset">Reset</button>
            </div>

            <p class="text-center mt-3">
                Already have an account? <a href="login.php" style="color: var(--electric-blue);">Login here</a>
            </p>
        </form>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

<script>
$(document).ready(function() {
    $("#registrationForm").validate({
        rules: {
            fullname: { required: true, minlength: 3 },
            email: { required: true, email: true },
            dob: { required: true },
            city: { required: true },
            gender: { required: true },
            address: { required: true, minlength: 10 },
            password: { required: true, minlength: 6 },
            confirmPassword: { required: true, equalTo: "#password" }
        },
        messages: {
            fullname: { required: "Please enter your full name", minlength: "Name must be at least 3 characters long" },
            email: { required: "Email address is required", email: "Please enter a valid email address" },
            dob: "Please select your date of birth",
            city: "Please enter your city",
            gender: "Please select your gender",
            address: { required: "Full address is required", minlength: "Address must be at least 10 characters long" },
            password: { required: "Password is required", minlength: "Password must be at least 6 characters long" },
            confirmPassword: { required: "Please re-type your password", equalTo: "Passwords do not match" }
        },
        errorPlacement: function(error, element) {
            if (element.attr("name") == "gender") {
                error.appendTo("#gender-error");
            } else {
                error.insertAfter(element);
            }
        }
    });
});
</script>

<?php include 'footer.php'; ?>

</body>
</html>