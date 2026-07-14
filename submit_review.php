<?php
// submit_review.php
session_start();
include 'db.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first!']);
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = intval($_POST['product_id']);
$rating = intval($_POST['rating']);
$title = mysqli_real_escape_string($con, $_POST['title'] ?? '');
$comment = mysqli_real_escape_string($con, $_POST['comment']);
$review_id = intval($_POST['review_id'] ?? 0);

// Validate
if($product_id <= 0 || $rating < 1 || $rating > 5 || empty($comment)) {
    echo json_encode(['success' => false, 'message' => 'Please fill all required fields!']);
    exit;
}

// Handle image upload
$image_path = '';
if(isset($_FILES['review_image']) && $_FILES['review_image']['error'] == 0) {
    $target_dir = "uploads/reviews/";
    if(!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $image_name = time() . '_' . $user_id . '_' . basename($_FILES['review_image']['name']);
    $image_path = $target_dir . $image_name;
    
    // Validate image type
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
    
    if(in_array($ext, $allowed)) {
        move_uploaded_file($_FILES['review_image']['tmp_name'], $image_path);
    } else {
        $image_path = '';
    }
}

if($review_id > 0) {
    // Update existing review
    $query = "UPDATE reviews SET rating = $rating, title = '$title', comment = '$comment'";
    if($image_path) {
        $query .= ", image = '$image_path'";
    }
    $query .= " WHERE id = $review_id AND user_id = $user_id";
    
    if(mysqli_query($con, $query)) {
        echo json_encode(['success' => true, 'message' => 'Review updated successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating review!']);
    }
} else {
    // Check if user already reviewed
    $check_query = "SELECT id FROM reviews WHERE user_id = $user_id AND product_id = $product_id";
    $check_result = mysqli_query($con, $check_query);
    
    if(mysqli_num_rows($check_result) > 0) {
        echo json_encode(['success' => false, 'message' => 'You have already reviewed this product!']);
        exit;
    }
    
    // Insert new review
    $query = "INSERT INTO reviews (user_id, product_id, rating, title, comment, image, status, created_at) 
              VALUES ($user_id, $product_id, $rating, '$title', '$comment', '$image_path', 'pending', NOW())";
    
    if(mysqli_query($con, $query)) {
        echo json_encode(['success' => true, 'message' => 'Review submitted! Waiting for admin approval.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . mysqli_error($con)]);
    }
}
?>