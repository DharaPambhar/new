<?php
session_start();
include_once 'db_config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user_id']) || !isset($_GET['order_id'])) {
    header("Location: orders.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = mysqli_real_escape_string($con, $_GET['order_id']);

// Get order details with product_id from order_items table
$order_query = mysqli_query($con, "SELECT o.*, oi.product_id 
                                   FROM orders o 
                                   LEFT JOIN order_items oi ON o.id = oi.order_id 
                                   WHERE o.id = '$order_id' AND o.user_id = '$user_id'");
$order_data = mysqli_fetch_assoc($order_query);

// Check if order exists and is paid
if (!$order_data || ($order_data['status'] != 'Paid' && $order_data['status'] != 'Completed')) {
    echo "<div style='text-align: center; padding: 50px;'>Order not found or payment pending. <a href='orders.php'>Back to Orders</a></div>";
    exit();
}

$product_id = $order_data['product_id'] ?? 0;

// If product_id not found in order_items, try to get from products by name
if ($product_id == 0 && !empty($order_data['product_name'])) {
    $product_name_search = mysqli_real_escape_string($con, $order_data['product_name']);
    $product_query = mysqli_query($con, "SELECT id FROM products WHERE name LIKE '%$product_name_search%' LIMIT 1");
    if ($product = mysqli_fetch_assoc($product_query)) {
        $product_id = $product['id'];
    }
}

// Handle review submission
$success_message = '';
$error_message = '';

if (isset($_POST['submit_review'])) {
    $rating = (int)$_POST['rating'];
    $title = mysqli_real_escape_string($con, trim($_POST['title']));
    $comment = mysqli_real_escape_string($con, trim($_POST['comment']));
    $status = 'approved';
    
    // Validate
    if ($product_id <= 0) {
        $error_message = "Invalid product! Product ID not found.";
    } elseif ($rating < 1 || $rating > 5) {
        $error_message = "Please select a valid rating (1-5 stars)!";
    } elseif (empty($comment)) {
        $error_message = "Please write your review!";
    } elseif (strlen($comment) < 5) {
        $error_message = "Your review must be at least 5 characters long!";
    } else {
        // Check if already reviewed
        $check_query = "SELECT id FROM reviews WHERE user_id = '$user_id' AND product_id = '$product_id'";
        $check_result = mysqli_query($con, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error_message = "You have already reviewed this product!";
        } else {
            // Insert review with product_id
            $insert_query = "INSERT INTO reviews (user_id, product_id, rating, title, comment, status, created_at) 
                             VALUES ('$user_id', '$product_id', '$rating', '$title', '$comment', '$status', NOW())";
            
            if (mysqli_query($con, $insert_query)) {
                $success_message = "Review submitted successfully! Thank you for your feedback.";
                // Redirect to index.php after 2 seconds
                echo "<script>
                        setTimeout(function() {
                            window.location.href = 'index.php';
                        }, 2000);
                      </script>";
            } else {
                $error_message = "Database error: " . mysqli_error($con);
            }
        }
    }
    
    if ($error_message) {
        echo "<script>alert('Error: $error_message');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Review | Perfume Palace</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #0a192f 0%, #1a2a4a 100%);
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0; 
            padding: 20px; 
        }
        
        .review-card { 
            background: white; 
            color: #333; 
            padding: 40px; 
            border-radius: 24px; 
            width: 550px; 
            max-width: 100%; 
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: fadeInUp 0.5s ease;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        h2 { 
            margin-top: 0; 
            color: #0a192f; 
            text-align: center; 
            font-size: 28px;
            font-weight: 700;
        }
        
        .order-info { 
            background: #e8f0fe; 
            padding: 12px; 
            border-radius: 12px; 
            margin-bottom: 20px; 
            text-align: center; 
            font-size: 14px; 
            color: #3a86ff;
            font-weight: 600;
        }
        
        label { 
            font-weight: 600; 
            display: block; 
            margin-bottom: 8px; 
            margin-top: 20px; 
            color: #0a192f;
            font-size: 14px;
        }
        
        input[type="text"], textarea { 
            width: 100%; 
            border: 2px solid #e0e0e0; 
            border-radius: 12px; 
            padding: 12px 15px; 
            font-family: 'Inter', sans-serif; 
            margin-bottom: 5px; 
            box-sizing: border-box;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        input[type="text"]:focus, textarea:focus {
            border-color: #3a86ff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(58,134,255,0.1);
        }

        /* Star Rating */
        .rating { 
            display: flex; 
            flex-direction: row-reverse; 
            justify-content: center; 
            gap: 12px; 
            margin: 15px 0 10px; 
        }
        
        .rating input { 
            display: none; 
        }
        
        .rating label { 
            font-size: 45px; 
            color: #ddd; 
            cursor: pointer; 
            transition: 0.2s;
            margin: 0;
        }
        
        .rating input:checked ~ label { 
            color: #ffc107; 
        }
        
        .rating label:hover, 
        .rating label:hover ~ label { 
            color: #ffdb70; 
        }

        .btn-submit { 
            background: linear-gradient(135deg, #3a86ff, #2666cc);
            color: white; 
            border: none; 
            padding: 14px 25px; 
            border-radius: 12px; 
            width: 100%; 
            cursor: pointer; 
            font-weight: 700; 
            font-size: 16px; 
            transition: all 0.3s ease; 
            margin-top: 25px;
        }
        
        .btn-submit:hover { 
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(58,134,255,0.4);
        }
        
        .btn-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
        
        .back-link { 
            display: block; 
            text-align: center; 
            margin-top: 20px; 
            color: #888; 
            text-decoration: none; 
            font-size: 14px;
            transition: color 0.3s ease;
        }
        
        .back-link:hover { 
            color: #3a86ff; 
        }
        
        .error { 
            color: #dc2626; 
            font-size: 12px; 
            margin-top: 5px; 
            display: block; 
        }
        
        input.error, textarea.error { 
            border-color: #dc2626 !important; 
        }
        
        .rating-error { 
            color: #dc2626; 
            font-size: 12px; 
            text-align: center; 
            margin-top: 5px; 
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body>

<div class="review-card">
    <h2><i class="fas fa-star" style="color: #ffc107;"></i> Write a Review</h2>
    
    <div class="order-info">
        <i class="fas fa-shopping-bag"></i> Order #<?php echo htmlspecialchars($order_id); ?>
    </div>
    
    <?php if($success_message): ?>
        <div class="success-message">
            <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            <p style="margin-top: 10px; font-size: 13px;">Redirecting to home page...</p>
        </div>
    <?php endif; ?>

    <form method="POST" id="reviewForm">
        <label>Rating <span style="color: red;">*</span></label>
        <div class="rating">
            <input type="radio" name="rating" value="5" id="star5"><label for="star5">★</label>
            <input type="radio" name="rating" value="4" id="star4"><label for="star4">★</label>
            <input type="radio" name="rating" value="3" id="star3"><label for="star3">★</label>
            <input type="radio" name="rating" value="2" id="star2"><label for="star2">★</label>
            <input type="radio" name="rating" value="1" id="star1"><label for="star1">★</label>
        </div>
        <div id="ratingError" class="rating-error"></div>

        <label>Review Title <span style="color: #999;">(Optional)</span></label>
        <input type="text" name="title" id="title" placeholder="e.g. Amazing Scent!, Very Long Lasting">

        <label>Your Comment <span style="color: red;">*</span></label>
        <textarea name="comment" id="comment" rows="5" placeholder="Share your experience with this product..."></textarea>

        <button type="submit" name="submit_review" class="btn-submit" id="submitBtn">
            <i class="fas fa-paper-plane"></i> Submit Review
        </button>
    </form>
    
    <a href="orders.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Orders</a>
</div>

<script>
$(document).ready(function() {
    $("#reviewForm").validate({
        rules: {
            rating: { required: true },
            comment: { required: true, minlength: 5, maxlength: 500 }
        },
        messages: {
            rating: { required: "Please select a rating" },
            comment: { 
                required: "Please write your review", 
                minlength: "Your review must be at least 5 characters long",
                maxlength: "Your review cannot exceed 500 characters"
            }
        },
        errorElement: "span",
        errorClass: "error",
        highlight: function(element) {
            $(element).addClass("error");
        },
        unhighlight: function(element) {
            $(element).removeClass("error");
        },
        submitHandler: function(form) {
            $("#submitBtn").prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Submitting...');
            form.submit();
        }
    });
    
    $('.rating label').on('click', function() {
        setTimeout(function() {
            if ($('input[name="rating"]:checked').length > 0) {
                $('#ratingError').html('');
            }
        }, 100);
    });
});
</script>

</body>
</html>