<?php
// reviews.php
session_start();
include_once 'db_config.php';

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_id = $_SESSION['user_id'] ?? 0;

// Get product ID from URL
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;

// If no product ID, show all products with reviews
if($product_id == 0) {
    header('Location: shop.php');
    exit;
}

// Get product details
$product_query = "SELECT * FROM products WHERE id = $product_id AND status = 'Active'";
$product_result = mysqli_query($con, $product_query);
$product = mysqli_fetch_assoc($product_result);

if(!$product) {
    header('Location: shop.php');
    exit;
}

// ========== CHECK IF USER HAS PURCHASED THIS PRODUCT ==========
$has_purchased = false;
$order_details = null;

if($is_logged_in) {
    // Check if user has purchased this product (order status = Completed/Paid)
    $purchase_query = "SELECT o.id, o.order_date, o.final_amount 
                       FROM orders o 
                       JOIN order_items oi ON o.id = oi.order_id 
                       WHERE o.user_id = $user_id 
                       AND oi.product_id = $product_id 
                       AND o.status = 'Completed' 
                       AND o.payment_status = 'paid'
                       LIMIT 1";
    $purchase_result = mysqli_query($con, $purchase_query);
    
    if(mysqli_num_rows($purchase_result) > 0) {
        $has_purchased = true;
        $order_details = mysqli_fetch_assoc($purchase_result);
    }
}

// Get all approved reviews for this product
$reviews_query = "SELECT r.*, u.name as user_name, u.email 
                  FROM reviews r 
                  JOIN users u ON r.user_id = u.id 
                  WHERE r.product_id = $product_id AND r.status = 'approved'
                  ORDER BY r.created_at DESC";
$reviews_result = mysqli_query($con, $reviews_query);

// Get average rating
$avg_query = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews 
              FROM reviews 
              WHERE product_id = $product_id AND status = 'approved'";
$avg_result = mysqli_query($con, $avg_query);
$avg_data = mysqli_fetch_assoc($avg_result);
$avg_rating = round($avg_data['avg_rating'] ?? 0, 1);
$total_reviews = $avg_data['total_reviews'] ?? 0;

// Get user's existing review (only if they have purchased)
$user_review = null;
if($is_logged_in && $has_purchased) {
    $user_review_query = "SELECT * FROM reviews WHERE user_id = $user_id AND product_id = $product_id";
    $user_review_result = mysqli_query($con, $user_review_query);
    $user_review = mysqli_fetch_assoc($user_review_result);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews - <?php echo htmlspecialchars($product['name']); ?> | Perfume Palace</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <!-- jQuery and Validation Plugin -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --deep-navy: #0a192f;
            --electric-blue: #0077ff;
            --card-navy: #112240;
            --soft-blue: #f0f7ff;
            --text-silver: #cbd5e1;
            --gold: #ffd700;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--soft-blue);
        }

        .navbar {
            background: var(--deep-navy) !important;
            padding: 15px 0;
            border-bottom: 2px solid var(--electric-blue);
        }

        .product-info {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .product-image {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 15px;
        }

        /* Rating Stars */
        .rating-stars {
            display: inline-flex;
            gap: 5px;
            direction: ltr;
        }
        
        .rating-stars input {
            display: none;
        }
        
        .rating-stars label {
            font-size: 30px;
            color: #ddd;
            cursor: pointer;
            transition: 0.2s;
        }
        
        .rating-stars label:hover,
        .rating-stars label:hover ~ label,
        .rating-stars input:checked ~ label {
            color: var(--gold);
        }
        
        .rating-stars .star-group {
            display: inline-flex;
            flex-direction: row-reverse;
            gap: 5px;
        }

        /* Review Card */
        .review-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            transition: 0.3s;
            border: 1px solid #e0e0e0;
        }
        
        .review-card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        
        .reviewer-name {
            font-weight: 600;
            color: var(--deep-navy);
        }
        
        .verified-badge {
            background: #28a745;
            color: white;
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 20px;
            margin-left: 8px;
        }
        
        .review-date {
            font-size: 12px;
            color: #999;
        }
        
        .review-rating {
            color: var(--gold);
            font-size: 14px;
            letter-spacing: 2px;
        }
        
        .review-title {
            font-weight: 600;
            margin-top: 10px;
            color: var(--deep-navy);
        }
        
        .review-comment {
            color: #666;
            line-height: 1.6;
            margin-top: 10px;
        }
        
        .review-images img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            margin-right: 10px;
            cursor: pointer;
            transition: 0.3s;
        }
        
        .review-images img:hover {
            transform: scale(1.05);
        }

        /* Write Review Form */
        .write-review {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin-top: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .write-review h4 {
            color: var(--deep-navy);
            margin-bottom: 20px;
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #ddd;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--electric-blue);
            box-shadow: 0 0 0 0.2rem rgba(0,119,255,0.25);
        }
        
        .btn-submit-review {
            background: var(--electric-blue);
            color: white;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            border: none;
            transition: 0.3s;
        }
        
        .btn-submit-review:hover {
            background: #005fcc;
            transform: translateY(-2px);
        }
        
        .btn-submit-review:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* Rating Summary */
        .rating-summary {
            background: linear-gradient(135deg, var(--deep-navy), var(--card-navy));
            border-radius: 20px;
            padding: 25px;
            color: white;
            margin-bottom: 30px;
        }
        
        .big-rating {
            font-size: 48px;
            font-weight: bold;
            color: var(--gold);
        }
        
        .rating-bar {
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            height: 8px;
            overflow: hidden;
        }
        
        .rating-bar-fill {
            background: var(--gold);
            height: 100%;
            border-radius: 10px;
        }

        /* Purchase Required Box */
        .purchase-required {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
        }
        
        .purchase-required i {
            font-size: 50px;
            color: #ffc107;
            margin-bottom: 15px;
        }

        /* Image Modal */
        .image-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            padding-top: 50px;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.9);
        }
        
        .image-modal img {
            margin: auto;
            display: block;
            max-width: 90%;
            max-height: 90%;
        }
        
        .image-modal .close {
            position: absolute;
            top: 15px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .btn-submit-review {
            background: #0a192f !important;
            color: #ffffff !important;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 700;
            border: 2px solid #0a192f !important;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-submit-review i {
            color: #eceef0;
            margin-right: 8px;
        }
        
        .btn-submit-review:hover {
            background: #0a192f !important;
            color: #ffffff !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(10,25,47,0.2);
        }
    </style>
</head>
<body>
    <?php include_once 'layout.php'; ?>
    
    <div class="container my-5">
        <!-- Product Info -->
        <div class="product-info">
            <div class="row align-items-center">
                <div class="col-md-2 text-center">
                    <img src="<?php echo $product['image']; ?>" class="product-image" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.src='https://via.placeholder.com/200'">
                </div>
                <div class="col-md-7">
                    <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                    <p class="text-muted"><?php echo htmlspecialchars($product['brand']); ?></p>
                    <div class="mb-2">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star <?php echo $i <= round($avg_rating) ? 'text-warning' : 'text-muted'; ?>"></i>
                        <?php endfor; ?>
                        <span class="ms-2">(<?php echo $total_reviews; ?> reviews)</span>
                    </div>
                    <h4 class="text-primary">₹<?php echo number_format($product['price']); ?></h4>
                </div>
                <div class="col-md-3 text-end">
                    <a href="product_detail.php?id=<?php echo $product_id; ?>" class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> Back to Product
                    </a>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Left Column: Reviews List -->
            <div class="col-md-8">
                <h3 class="mb-4">
                    <i class="fas fa-comments"></i> Customer Reviews 
                    <span class="badge bg-primary"><?php echo $total_reviews; ?></span>
                </h3>
                
                <?php if(mysqli_num_rows($reviews_result) > 0): ?>
                    <?php while($review = mysqli_fetch_assoc($reviews_result)): ?>
                        <div class="review-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="reviewer-name">
                                        <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($review['user_name']); ?>
                                        <span class="verified-badge"><i class="fas fa-check-circle"></i> Verified Purchase</span>
                                    </div>
                                    <div class="review-date">
                                        <?php echo date('F d, Y', strtotime($review['created_at'])); ?>
                                    </div>
                                </div>
                                <div class="review-rating">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?php echo $i <= $review['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            
                            <?php if($review['title']): ?>
                                <div class="review-title">
                                    "<?php echo htmlspecialchars($review['title']); ?>"
                                </div>
                            <?php endif; ?>
                            
                            <div class="review-comment">
                                <?php echo nl2br(htmlspecialchars($review['comment'])); ?>
                            </div>
                            
                            <?php if($review['image']): ?>
                                <div class="review-images mt-3">
                                    <img src="<?php echo $review['image']; ?>" alt="Review image" onclick="showImageModal(this.src)">
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="text-center p-5 bg-white rounded">
                        <i class="fas fa-star fa-3x text-muted mb-3"></i>
                        <h5>No reviews yet</h5>
                        <p class="text-muted">Be the first to review this product!</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Right Column: Rating Summary & Write Review -->
            <div class="col-md-4">
                <!-- Rating Summary -->
                <div class="rating-summary">
                    <div class="text-center">
                        <div class="big-rating"><?php echo $avg_rating; ?></div>
                        <div class="mb-2">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?php echo $i <= round($avg_rating) ? 'text-warning' : 'text-muted'; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <div><?php echo $total_reviews; ?> global ratings</div>
                    </div>
                    <hr class="my-3">
                    <?php
                    // Get rating distribution
                    $dist_query = "SELECT rating, COUNT(*) as count FROM reviews WHERE product_id = $product_id AND status = 'approved' GROUP BY rating ORDER BY rating DESC";
                    $dist_result = mysqli_query($con, $dist_query);
                    $ratings_count = [];
                    for($i = 5; $i >= 1; $i--) {
                        $ratings_count[$i] = 0;
                    }
                    while($dist = mysqli_fetch_assoc($dist_result)) {
                        $ratings_count[$dist['rating']] = $dist['count'];
                    }
                    ?>
                    <?php for($i = 5; $i >= 1; $i--): ?>
                        <?php $percent = $total_reviews > 0 ? ($ratings_count[$i] / $total_reviews * 100) : 0; ?>
                        <div class="d-flex align-items-center mb-2">
                            <div style="width: 40px;"><?php echo $i; ?> <i class="fas fa-star text-warning fa-sm"></i></div>
                            <div class="flex-grow-1 mx-2">
                                <div class="rating-bar">
                                    <div class="rating-bar-fill" style="width: <?php echo $percent; ?>%"></div>
                                </div>
                            </div>
                            <div style="width: 45px;"><?php echo $ratings_count[$i]; ?></div>
                        </div>
                    <?php endfor; ?>
                </div>
                
                <!-- Write Review Form - Only if purchased -->
                <div class="write-review">
                    <h4>
                        <i class="fas fa-pen-alt"></i> 
                        <?php echo $user_review ? 'Edit Your Review' : 'Write a Review'; ?>
                    </h4>
                    
                    <?php if(!$is_logged_in): ?>
                        <!-- Not Logged In -->
                        <div class="text-center p-4 bg-light rounded">
                            <i class="fas fa-lock fa-2x text-muted mb-3"></i>
                            <p>Please login to write a review</p>
                            <a href="login.php?redirect=reviews.php?product_id=<?php echo $product_id; ?>" class="btn btn-primary">Login Now</a>
                        </div>
                        
                    <?php elseif($is_logged_in && !$has_purchased): ?>
                        <!-- Logged In but Not Purchased -->
                        <div class="purchase-required">
                            <i class="fas fa-shopping-cart"></i>
                            <h5>Purchase Required!</h5>
                            <p>You can only review products you have purchased.</p>
                            <a href="shop.php" class="btn btn-primary mt-2">
                                <i class="fas fa-shopping-bag"></i> Continue Shopping
                            </a>
                        </div>
                        
                    <?php elseif($is_logged_in && $has_purchased): ?>
                        <!-- Can Write Review (Purchased) -->
                        <form id="reviewForm" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                            <input type="hidden" name="review_id" value="<?php echo $user_review['id'] ?? ''; ?>">
                            <input type="hidden" name="order_id" value="<?php echo $order_details['id'] ?? ''; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Your Rating <span class="text-danger">*</span></label>
                                <div class="rating-stars">
                                    <div class="star-group">
                                        <?php for($i = 5; $i >= 1; $i--): ?>
                                            <input type="radio" name="rating" value="<?php echo $i; ?>" id="star<?php echo $i; ?>" <?php echo ($user_review && $user_review['rating'] == $i) ? 'checked' : ''; ?>>
                                            <label for="star<?php echo $i; ?>"><i class="fas fa-star"></i></label>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <div id="ratingError" class="rating-error"></div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Review Title</label>
                                <input type="text" class="form-control" name="title" id="title" placeholder="Summarize your experience" value="<?php echo htmlspecialchars($user_review['title'] ?? ''); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Your Review <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="comment" id="comment" rows="4" placeholder="Share your thoughts about this perfume..."><?php echo htmlspecialchars($user_review['comment'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Upload Image (Optional)</label>
                                <input type="file" class="form-control" name="review_image" id="review_image" accept="image/*">
                                <small class="text-muted">Allowed: JPG, PNG, GIF, WEBP (Max 2MB)</small>
                                <?php if($user_review && $user_review['image']): ?>
                                    <div class="mt-2">
                                        <img src="<?php echo $user_review['image']; ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px;">
                                        <small class="text-muted ms-2">Current image</small>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <button type="submit" class="btn-submit-review" id="submitBtn">
                                <i class="fas fa-paper-plane"></i> 
                                <?php echo $user_review ? 'Update Review' : 'Submit Review'; ?>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Image Modal -->
    <div id="imageModal" class="image-modal">
        <span class="close" onclick="closeImageModal()">&times;</span>
        <img id="modalImage" src="">
    </div>
    
    <?php include_once 'footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
function showImageModal(src) {
    document.getElementById('modalImage').src = src;
    document.getElementById('imageModal').style.display = 'block';
}

function closeImageModal() {
    document.getElementById('imageModal').style.display = 'none';
}

$(document).ready(function(){
    $("#reviewForm").on("submit", function(e){
        e.preventDefault();

        let isValid = true;

        // Clear old errors
        $(".error").remove();

        // Rating
        if ($('input[name="rating"]:checked').length === 0) {
            $("#ratingError").html('<div class="error text-danger">Please select rating</div>');
            isValid = false;
        }

        // Comment
        let comment = $("#comment").val().trim();
        if (comment === "") {
            $("#comment").after('<div class="error text-danger">Review is required</div>');
            isValid = false;
        } else if (comment.length < 5) {
            $("#comment").after('<div class="error text-danger">Minimum 5 characters required</div>');
            isValid = false;
        }

        // Title
        let title = $("#title").val().trim();
        if (title.length > 100) {
            $("#title").after('<div class="error text-danger">Max 100 characters allowed</div>');
            isValid = false;
        }

        // Image
        let file = $("#review_image")[0].files[0];
        if (file) {
            let size = file.size / 1024 / 1024;
            let types = ['image/jpeg','image/png','image/gif','image/webp'];

            if (!types.includes(file.type)) {
                $("#review_image").after('<div class="error text-danger">Invalid file type</div>');
                isValid = false;
            }

            if (size > 2) {
                $("#review_image").after('<div class="error text-danger">Max size 2MB</div>');
                isValid = false;
            }
        }

        if (!isValid) return;

        // Button loading
        let btn = $("#submitBtn");
        btn.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Submitting...');

        let formData = new FormData(this);

        $.ajax({
            url: "submit_review.php",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,

            success: function(res){
                try {
                    let data = JSON.parse(res);

                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Thank You!',
                            text: data.message || 'Your review has been submitted successfully!',
                            confirmButtonColor: '#0a192f'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message || 'Error occurred',
                            confirmButtonColor: '#0a192f'
                        });
                        btn.prop("disabled", false).html('<i class="fas fa-paper-plane"></i> Submit Review');
                    }

                } catch(e){
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Invalid response from server',
                        confirmButtonColor: '#0a192f'
                    });
                    btn.prop("disabled", false).html('<i class="fas fa-paper-plane"></i> Submit Review');
                }
            },

            error: function(){
                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: 'Please try again',
                    confirmButtonColor: '#0a192f'
                });
                btn.prop("disabled", false).html('<i class="fas fa-paper-plane"></i> Submit Review');
            }
        });

    });
});

// Close modal on outside click
window.onclick = function(event) {
    if (event.target == document.getElementById('imageModal')) {
        closeImageModal();
    }
}
</script>
</body>
</html>