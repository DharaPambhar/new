<?php
session_start();
include_once 'db_config.php';
include_once 'coupon_functions.php';

$order_id = $_GET['order_id'] ?? 0;
$user_id = $_SESSION['user_id'] ?? 0;
$order_number = $_GET['order_number'] ?? '';

if ($order_id > 0 && $user_id > 0) {
    // Get order details first
    $order_query = mysqli_query($con, "SELECT * FROM orders WHERE id = '$order_id' AND user_id = '$user_id'");
    $order_details = mysqli_fetch_assoc($order_query);
    
    if ($order_details) {
        // Update order status to 'Paid' (Important)
        mysqli_query($con, "UPDATE orders SET status = 'Paid', payment_status = 'paid', updated_at = NOW() WHERE id = '$order_id' AND user_id = '$user_id'");
        
        // Apply coupon if exists
        if (isset($order_details['coupon_id']) && $order_details['coupon_id'] > 0) {
            // Check if coupon already applied to user_coupons
            $check_used = mysqli_query($con, "SELECT * FROM user_coupons WHERE user_id = '$user_id' AND coupon_id = '{$order_details['coupon_id']}' AND order_id = '$order_id'");
            
            if (mysqli_num_rows($check_used) == 0) {
                // Update coupon usage count
                mysqli_query($con, "UPDATE coupons SET used_count = used_count + 1 WHERE id = '{$order_details['coupon_id']}'");
                
                // Insert into user_coupons table
                mysqli_query($con, "INSERT INTO user_coupons (user_id, coupon_id, order_id) VALUES ('$user_id', '{$order_details['coupon_id']}', '$order_id')");
            }
        }
        
        // Clear cart
        mysqli_query($con, "DELETE FROM cart WHERE user_id = '$user_id'");
        
        // Clear coupon session
        unset($_SESSION['applied_coupon']);
        unset($_SESSION['discount_amount']);
        unset($_SESSION['coupon_id']);
    }
}

// Get updated order details for display
$order_query = mysqli_query($con, "SELECT * FROM orders WHERE id = '$order_id' AND user_id = '$user_id'");
$order = mysqli_fetch_assoc($order_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success | Perfume Palace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            min-height: 100vh; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        .success-card { 
            background: white; 
            padding: 40px; 
            border-radius: 20px; 
            text-align: center; 
            max-width: 550px; 
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .success-icon { 
            width: 80px; 
            height: 80px; 
            background: #28a745; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin: 0 auto 20px; 
            animation: scaleIn 0.3s ease 0.2s both;
        }
        @keyframes scaleIn {
            from { transform: scale(0); }
            to { transform: scale(1); }
        }
        .success-icon i { 
            font-size: 45px; 
            color: white; 
        }
        .order-details {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
        }
        .order-details table {
            width: 100%;
        }
        .order-details td {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .order-details td:last-child {
            text-align: right;
            font-weight: 600;
        }
        .discount-row {
            color: #28a745;
        }
        .total-row {
            font-size: 18px;
            font-weight: bold;
            border-top: 2px solid #ddd;
        }
        .btn-custom {
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 600;
            margin: 5px;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
        }
        .btn-primary-custom {
            background: #3a86ff;
            color: white;
            border: none;
        }
        .btn-primary-custom:hover {
            background: #2666cc;
        }
        .btn-outline-custom {
            background: transparent;
            color: #3a86ff;
            border: 2px solid #3a86ff;
        }
        .btn-outline-custom:hover {
            background: #3a86ff;
            color: white;
        }
        .coupon-badge {
            background: #d4edda;
            color: #155724;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="success-card">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        
        <h2 class="text-success mb-3">Payment Successful!</h2>
        <p class="text-muted">Thank you for your purchase. Your order has been placed successfully.</p>
        
        <?php if($order): ?>
        <div class="order-details">
            <table>
                <tr>
                    <td><i class="fas fa-receipt"></i> Order ID:</td>
                    <td><strong>#<?php echo $order['id']; ?></strong></td>
                </tr>
                <?php if(!empty($order['order_number'])): ?>
                <tr>
                    <td><i class="fas fa-hashtag"></i> Order Number:</td>
                    <td><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td><i class="fas fa-calendar"></i> Order Date:</td>
                    <td><?php echo date('d M Y, h:i A', strtotime($order['order_date'] ?? 'now')); ?></td>
                </tr>
                <tr>
                    <td><i class="fas fa-box"></i> Product:</td>
                    <td><?php echo htmlspecialchars($order['product_name']); ?></td>
                </tr>
                <tr>
                    <td><i class="fas fa-cubes"></i> Quantity:</td>
                    <td><?php echo $order['quantity']; ?></td>
                </tr>
                <tr>
                    <td><i class="fas fa-rupee-sign"></i> Subtotal:</td>
                    <td>₹<?php echo number_format($order['amount'], 2); ?></td>
                </tr>
                <?php if(isset($order['discount_amount']) && $order['discount_amount'] > 0): ?>
                <tr class="discount-row">
                    <td><i class="fas fa-tag"></i> Discount:</td>
                    <td>- ₹<?php echo number_format($order['discount_amount'], 2); ?></td>
                </tr>
                <?php endif; ?>
                <tr class="total-row">
                    <td><i class="fas fa-rupee-sign"></i> Total Paid:</td>
                    <td><strong class="text-success">₹<?php echo number_format($order['final_amount'] ?? $order['amount'], 2); ?></strong></td>
                </tr>
            </table>
        </div>
        
        <?php if(isset($order['coupon_id']) && $order['coupon_id'] > 0): ?>
        <div class="coupon-badge">
            <i class="fas fa-gift"></i> Coupon Applied! You saved ₹<?php echo number_format($order['discount_amount'], 2); ?>
        </div>
        <?php endif; ?>
        
        <?php endif; ?>
        
        <div class="mt-4">
            <a href="orders.php" class="btn btn-custom btn-primary-custom">
                <i class="fas fa-box"></i> View My Orders
            </a>
            <a href="shop.php" class="btn btn-custom btn-outline-custom">
                <i class="fas fa-shopping-bag"></i> Continue Shopping
            </a>
        </div>
        
        <div class="mt-3">
            <small class="text-muted">
                <i class="fas fa-envelope"></i> Order confirmation has been sent to your email.
            </small>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>