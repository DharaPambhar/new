<?php
// includes/coupon_functions.php

function validateCoupon($code, $user_id, $cart_total) {
    global $con;
    
    $code = mysqli_real_escape_string($con, trim($code));
    
    // Check if coupon exists and is active
    $query = "SELECT * FROM coupons WHERE code = '$code' AND status = 'active'";
    $result = mysqli_query($con, $query);
    
    if(mysqli_num_rows($result) == 0) {
        return ['valid' => false, 'message' => 'Invalid coupon code!'];
    }
    
    $coupon = mysqli_fetch_assoc($result);
    
    // Check expiry
    $now = date('Y-m-d H:i:s');
    if($now < $coupon['valid_from'] || $now > $coupon['valid_until']) {
        return ['valid' => false, 'message' => 'Coupon has expired!'];
    }
    
    // Check usage limit
    if($coupon['used_count'] >= $coupon['usage_limit']) {
        return ['valid' => false, 'message' => 'Coupon usage limit reached!'];
    }
    
    // Check minimum order amount
    if($cart_total < $coupon['min_order_amount']) {
        return ['valid' => false, 'message' => 'Minimum order amount of ₹' . number_format($coupon['min_order_amount']) . ' required!'];
    }
    
    // Check if user already used this coupon
    $user_check = "SELECT * FROM user_coupons WHERE user_id = $user_id AND coupon_id = " . $coupon['id'];
    $user_result = mysqli_query($con, $user_check);
    if(mysqli_num_rows($user_result) > 0) {
        return ['valid' => false, 'message' => 'You have already used this coupon!'];
    }
    
    return ['valid' => true, 'coupon' => $coupon, 'message' => 'Coupon applied successfully!'];
}

function calculateDiscount($cart_total, $coupon) {
    $discount = 0;
    
    if($coupon['discount_type'] == 'percentage') {
        $discount = ($cart_total * $coupon['discount_value'] / 100);
        // Apply max discount limit if exists
        if($coupon['max_discount_amount'] && $discount > $coupon['max_discount_amount']) {
            $discount = $coupon['max_discount_amount'];
        }
    } else { // fixed
        $discount = $coupon['discount_value'];
        // Discount cannot exceed cart total
        if($discount > $cart_total) {
            $discount = $cart_total;
        }
    }
    
    return $discount;
}

function applyCoupon($coupon_id, $user_id, $order_id) {
    global $con;
    
    // Update coupon usage count
    $update_coupon = "UPDATE coupons SET used_count = used_count + 1 WHERE id = $coupon_id";
    mysqli_query($con, $update_coupon);
    
    // Record user coupon usage
    $insert_user = "INSERT INTO user_coupons (user_id, coupon_id, order_id) VALUES ($user_id, $coupon_id, " . ($order_id ? $order_id : 'NULL') . ")";
    mysqli_query($con, $insert_user);
    
    return true;
}
?>