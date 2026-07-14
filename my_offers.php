<?php
session_start();
include_once 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$now = date('Y-m-d H:i:s');

// Get all active coupons
$coupons_query = "SELECT * FROM coupons 
                  WHERE status = 'active' 
                  AND valid_from <= '$now' 
                  AND valid_until >= '$now'
                  ORDER BY min_order_amount ASC";
$coupons_result = mysqli_query($con, $coupons_query);

// Get user's used coupons
$used_query = "SELECT coupon_id FROM user_coupons WHERE user_id = $user_id";
$used_result = mysqli_query($con, $used_query);
$used_coupons = [];
while($row = mysqli_fetch_assoc($used_result)) {
    $used_coupons[] = $row['coupon_id'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Offers | Perfume Palace</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #0a192f;
            color: #fff;
            display: flex;
            min-height: 100vh;
        }
        .main { margin-left: 280px; padding: 60px; width: calc(100% - 280px); }
        .offers-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 25px; }
        .offer-card {
            background: #1a2a4a;
            border-radius: 15px;
            padding: 20px;
            position: relative;
            transition: 0.3s;
            border-left: 4px solid #3a86ff;
        }
        .offer-card.used { opacity: 0.6; border-left-color: #6c757d; }
        .offer-card:hover:not(.used) { transform: translateY(-5px); }
        .offer-code {
            font-size: 24px;
            font-weight: bold;
            font-family: monospace;
            color: #3a86ff;
            letter-spacing: 2px;
        }
        .offer-discount {
            font-size: 18px;
            color: #28a745;
            margin: 10px 0;
        }
        .offer-min {
            font-size: 14px;
            color: #a0aec0;
        }
        .offer-max {
            font-size: 12px;
            color: #ffc107;
        }
        .offer-valid {
            font-size: 12px;
            color: #a0aec0;
            margin-top: 10px;
        }
        .badge-used {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #6c757d;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
        }
        .copy-btn {
            background: #3a86ff;
            border: none;
            color: white;
            padding: 5px 15px;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
        }
        .copy-btn:hover { background: #0056b3; }
    </style>
</head>
<body>
<?php include 'sidebar1.php'; ?>

<div class="main">
    <h2><i class="fas fa-tag"></i> My Offers & Coupons</h2>
    <p class="text-muted mb-4">Click on any coupon code to copy and use at checkout</p>
    
    <div class="offers-grid">
        <?php if(mysqli_num_rows($coupons_result) > 0): ?>
            <?php while($coupon = mysqli_fetch_assoc($coupons_result)): 
                $is_used = in_array($coupon['id'], $used_coupons);
                $discount_text = ($coupon['discount_type'] == 'percentage') 
                    ? $coupon['discount_value'] . '% OFF' 
                    : '₹' . $coupon['discount_value'] . ' OFF';
            ?>
                <div class="offer-card <?php echo $is_used ? 'used' : ''; ?>">
                    <?php if($is_used): ?>
                        <span class="badge-used"><i class="fas fa-check"></i> Already Used</span>
                    <?php endif; ?>
                    
                    <div class="offer-code"><?php echo $coupon['code']; ?></div>
                    <div class="offer-discount"><?php echo $discount_text; ?></div>
                    <div class="offer-min">Minimum Order: ₹<?php echo number_format($coupon['min_order_amount']); ?></div>
                    <?php if($coupon['max_discount_amount']): ?>
                        <div class="offer-max">Maximum Discount: ₹<?php echo number_format($coupon['max_discount_amount']); ?></div>
                    <?php endif; ?>
                    <div class="offer-valid">
                        <i class="fas fa-calendar-alt"></i> Valid till: <?php echo date('d M Y', strtotime($coupon['valid_until'])); ?>
                    </div>
                    <?php if(!$is_used): ?>
                        <button class="copy-btn" onclick="copyCoupon('<?php echo $coupon['code']; ?>')">
                            <i class="fas fa-copy"></i> Copy Code
                        </button>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-tag fa-3x text-muted mb-3"></i>
                    <h4>No offers available right now</h4>
                    <p>Check back later for exciting discounts!</p>
                    <a href="shop.php" class="btn btn-primary">Continue Shopping</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function copyCoupon(code) {
    navigator.clipboard.writeText(code).then(function() {
        Swal.fire({
            icon: 'success',
            title: 'Copied!',
            text: 'Coupon code ' + code + ' copied to clipboard',
            showConfirmButton: false,
            timer: 1500
        });
    });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>