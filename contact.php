<?php
include 'layout.php';
include 'db_config.php';

$success_msg = "";
$error_msg = "";
$name_err = $email_err = $message_err = "";
$name = $email = $message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $is_valid = true;
    
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Name validation
    if (empty($name)) {
        $name_err = "Please enter your full name";
        $is_valid = false;
    }
    
    // Email validation
    if (empty($email)) {
        $email_err = "Please enter your email address";
        $is_valid = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email_err = "Please enter a valid email address";
        $is_valid = false;
    }
    
    // Message validation
    if (empty($message)) {
        $message_err = "Please enter your message";
        $is_valid = false;
    }
    
    if ($is_valid) {
        $name_safe = mysqli_real_escape_string($con, $name);
        $email_safe = mysqli_real_escape_string($con, $email);
        $message_safe = mysqli_real_escape_string($con, $message);
        
        $sql = "INSERT INTO contact_messages (name, email, message, created_at, status) 
                VALUES ('$name_safe', '$email_safe', '$message_safe', NOW(), 'Unread')";
        
        if (mysqli_query($con, $sql)) {
            $success_msg = "Thank you! Your message has been received successfully.";
            $name = $email = $message = "";
            $name_err = $email_err = $message_err = "";
        } else {
            $error_msg = "Database Error: " . mysqli_error($con);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Perfume Palace</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --deep-navy: #0a192f;
            --card-navy: #112240;
            --electric-blue: #0077ff;
            --soft-blue: #f0f7ff;                          
            --text-silver: #a8b2d1;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--soft-blue); 
            color: #1e293b;
            margin: 0;
        }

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

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: var(--electric-blue) !important;
        }

        .contact-hero { 
            padding: 100px 0 160px 0; 
            background: linear-gradient(135deg, #f9fafc 0%, #fbfcfd 100%);
            color: #0a192f;
            text-align: center;
        }

        .contact-hero h1 { 
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            margin-bottom: 15px;
        }
        
        .contact-hero p { color: var(--text-silver); font-size: 1.1rem; }

        .contact-card {
            background: var(--card-navy);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.3);
            margin-top: -100px; 
            margin-bottom: 80px;
            border: 1px solid rgba(0, 119, 255, 0.1);
        }

        .info-panel {
            background: rgba(0, 0, 0, 0.2);
            padding: 50px !important;
            color: white;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        .info-item { display: flex; align-items: center; margin-bottom: 30px; }
        
        .info-icon-box {
            background: rgba(0, 119, 255, 0.2);
            width: 50px; height: 50px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 12px; font-size: 1.3rem; margin-right: 20px;
            border: 1px solid var(--electric-blue);
        }

        .form-panel { padding: 50px !important; }

        .form-panel h3 { color: white; font-family: 'Playfair Display', serif; }

        .form-label { font-weight: 600; font-size: 0.9rem; color: var(--text-silver); }

        .form-control {
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 12px 15px;
            border-radius: 12px;
            background-color: rgba(10, 25, 47, 0.5);
            color: white !important;
            transition: 0.3s;
        }

        .form-control::placeholder { color: #4b5563; }

        .form-control:focus {
            border-color: var(--electric-blue);
            box-shadow: 0 0 0 4px rgba(0, 119, 255, 0.1);
            background-color: rgba(10, 25, 47, 0.8);
        }

        /* Error styles - field ni niche error batave */
        .error-border {
            border-color: #ef4444 !important;
        }
        
        .error-text {
            color: #ef4444;
            font-size: 0.8rem;
            margin-top: 5px;
            display: block;
        }
        
        .error-text i {
            margin-right: 5px;
        }

        .btn-custom { 
            background: var(--electric-blue); 
            color: #fff; 
            padding: 15px;
            font-weight: 600;
            border-radius: 12px;
            transition: 0.3s;
            border: none;
            width: 100%;
            margin-top: 10px;
        }

        .btn-custom:hover { 
            background: #0056b3; 
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 119, 255, 0.3);
        }
        
        .alert-custom {
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 25px;
        }
        
        .alert-success-custom {
            background-color: #dcfce7;
            color: #166534;
            border-left: 4px solid #22c55e;
        }

        @media (max-width: 768px) {
            .contact-hero h1 { font-size: 2.5rem; }
            .contact-card { margin-top: 20px; border-radius: 15px; margin-bottom: 40px;}
            .info-panel, .form-panel { padding: 30px !important; }
        }
    </style>
</head>
<body>

<!-- <nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">Perfume Palace</a>
        <button class="navbar-toggler navbar-dark" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
            </ul>
        </div>
    </div>
</nav> -->

<section class="contact-hero">
    <div class="container">
        <h1>Connect With Us 💎</h1>
        <p>Have questions about our premium collection? Feel free to reach out.</p>
    </div>
</section>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            <div class="contact-card shadow-lg">
                <div class="row g-0">
                    
                    <div class="col-md-5 info-panel">
                        <h3 class="display-6 fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Contact Info</h3>
                        <p class="mb-5" style="color: var(--text-silver);">We love to hear from our customers. Reach out to us for any inquiries or feedback.</p>
                        
                        <div class="info-item">
                            <div class="info-icon-box">📍</div>
                            <div>
                                <h6 class="mb-0 fw-bold">Our Location</h6>
                                <small style="color: var(--text-silver);">Rajkot, Gujarat, India</small>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon-box">✉️</div>
                            <div>
                                <h6 class="mb-0 fw-bold">Email Support</h6>
                                <small style="color: var(--text-silver);">support@perfumepalace.com</small>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon-box">📞</div>
                            <div>
                                <h6 class="mb-0 fw-bold">Call Center</h6>
                                <small style="color: var(--text-silver);">+91 98765 43210</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-7 form-panel">
                        <h3 class="mb-4 fw-bold">Send a Message</h3>

                        <!-- Success Message -->
                        <?php if($success_msg != ""): ?>
                            <div id="successAlert" class="alert-custom alert-success-custom">
                                <i class="fas fa-check-circle me-2"></i> <?php echo $success_msg; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Contact Form - Error field ni niche batashe -->
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="name" class="form-control <?php echo $name_err ? 'error-border' : ''; ?>" 
                                           placeholder="John Doe" value="<?php echo htmlspecialchars($name); ?>">
                                    <?php if($name_err): ?>
                                        <div class="error-text"><i class="fas fa-exclamation-circle"></i> <?php echo $name_err; ?></div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email" class="form-control <?php echo $email_err ? 'error-border' : ''; ?>" 
                                           placeholder="john@example.com" value="<?php echo htmlspecialchars($email); ?>">
                                    <?php if($email_err): ?>
                                        <div class="error-text"><i class="fas fa-exclamation-circle"></i> <?php echo $email_err; ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">How can we help you?</label>
                                <textarea name="message" class="form-control <?php echo $message_err ? 'error-border' : ''; ?>" 
                                          rows="4" placeholder="Type your message here..."><?php echo htmlspecialchars($message); ?></textarea>
                                <?php if($message_err): ?>
                                    <div class="error-text"><i class="fas fa-exclamation-circle"></i> <?php echo $message_err; ?></div>
                                <?php endif; ?>
                            </div>

                            <button type="submit" class="btn-custom">Send Message Now</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    // Success message auto hide after 5 seconds
    if($('#successAlert').length > 0) {
        setTimeout(function() {
            $('#successAlert').fadeOut(500);
        }, 5000);
    }
});
</script>

</body>
</html>