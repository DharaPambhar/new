<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', 'error_log.txt');

session_start();
include_once 'db_config.php';
include_once 'payment_config.php';
include_once 'coupon_functions.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Cart total
$cart_q = mysqli_query(
    $con,
    "SELECT c.quantity, p.price 
     FROM cart c 
     JOIN products p ON c.product_id = p.id 
     WHERE c.user_id = $user_id"
);

$total = 0;
$cart_items_count = 0;
while($row = mysqli_fetch_assoc($cart_q)) {
    $total += ($row['price'] * $row['quantity']);
    $cart_items_count++;
}

if ($total <= 0 || $cart_items_count <= 0) {
    header("Location: cart.php");
    exit();
}

// Get applied coupon from session
$applied_coupon = isset($_SESSION['applied_coupon']) ? $_SESSION['applied_coupon'] : null;
$discount_amount = isset($_SESSION['discount_amount']) ? $_SESSION['discount_amount'] : 0;
$final_total = $total - $discount_amount;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout | Perfume Palace</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
body { background:#f8f9fa; }
.checkout-container { max-width:600px; margin:40px auto; }
.card { border:none; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.08); }
.btn-pay { background:#2c3e50; color:#fff; padding:12px; border-radius:8px; width:100%; border:none; font-weight:600; }
.btn-pay:hover { background:#1a252f; }
.btn-apply { background:#28a745; color:#fff; border:none; padding:8px 20px; border-radius:8px; cursor:pointer; }
.btn-apply:hover { background:#218838; }
.btn-remove-coupon { background:#dc3545; color:#fff; border:none; padding:5px 12px; border-radius:6px; font-size:12px; cursor:pointer; }
.coupon-row { display:flex; gap:10px; margin-top:10px; }
.coupon-input { flex:1; padding:10px; border:1px solid #ddd; border-radius:8px; }
.discount-box { background:#d4edda; color:#155724; padding:12px; border-radius:8px; margin:15px 0; }
</style>
</head>

<body>

<div class="container checkout-container">
<div class="card p-4">

<h4 class="mb-4"><i class="fas fa-lock"></i> Secure Checkout</h4>

<!-- COUPON SECTION -->
<div class="mb-3">
    <label class="form-label fw-bold"><i class="fas fa-tag"></i> Apply Coupon / Offer</label>
    
    <?php if($applied_coupon): ?>
        <div class="discount-box">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong><i class="fas fa-check-circle"></i> Coupon Applied!</strong><br>
                    Code: <strong><?php echo htmlspecialchars($applied_coupon['code']); ?></strong><br>
                    Discount: ₹<?php echo number_format($discount_amount, 2); ?>
                </div>
                <button type="button" id="removeCouponBtn" class="btn-remove-coupon">
                    <i class="fas fa-times"></i> Remove
                </button>
            </div>
        </div>
    <?php else: ?>
        <div class="coupon-row">
            <input type="text" id="coupon_code" class="coupon-input" placeholder="Enter coupon code" autocomplete="off">
            <button type="button" id="applyCouponBtn" class="btn-apply">Apply</button>
        </div>
        <div id="couponMessage" class="small mt-2"></div>
    <?php endif; ?>
</div>

<!-- ADDRESS DROPDOWN -->
<div class="mb-3">
    <label class="form-label fw-bold">Delivery Address</label>
    <select id="address_selector" class="form-select">
        <option value="">-- Select Delivery Address --</option>
        <?php
        $addr_q = mysqli_query($con, "SELECT * FROM addresses WHERE user_id='$user_id' ORDER BY id DESC");
        if (mysqli_num_rows($addr_q) > 0) {
            while ($addr = mysqli_fetch_assoc($addr_q)) {
                $address = trim($addr['address_line1']);
                $city = trim($addr['address_line2']);
                $full_address = !empty($address) ? $address : $city;
                if (!empty($address) && !empty($city)) {
                    $full_address = $address . ", " . $city;
                }
                echo "<option value='{$addr['id']}'>" . htmlspecialchars($full_address) . "</option>";
            }
        } else {
            echo "<option disabled>No saved addresses found</option>";
        }
        ?>
        <option value="new_entry" class="text-primary fw-bold">+ Add New Address</option>
    </select>
</div>

<!-- NEW ADDRESS FORM -->
<div id="new_address_form" style="display:none;" class="p-3 bg-light rounded mb-3">
    <textarea id="new_address" class="form-control mb-2" placeholder="Street Address, Area, House No." rows="2"></textarea>
    <div class="row g-2">
        <div class="col-md-6">
            <input type="text" id="new_city" class="form-control" placeholder="City">
        </div>
        <div class="col-md-6">
            <input type="text" id="new_state" class="form-control" placeholder="State">
        </div>
    </div>
</div>

<!-- TOTAL -->
<div class="border-top pt-3 mt-3">
    <div class="d-flex justify-content-between mb-2">
        <span>Subtotal:</span>
        <span>₹<?php echo number_format($total, 2); ?></span>
    </div>
    <?php if($discount_amount > 0): ?>
    <div class="d-flex justify-content-between mb-2 text-success">
        <span>Discount:</span>
        <span>- ₹<?php echo number_format($discount_amount, 2); ?></span>
    </div>
    <?php endif; ?>
    <div class="d-flex justify-content-between mb-4">
        <span><strong>Total Amount:</strong></span>
        <h4 class="text-success">₹<?php echo number_format($final_total, 2); ?></h4>
    </div>
    <button id="payBtn" class="btn-pay"><i class="fas fa-credit-card"></i> PROCEED TO PAY</button>
</div>

</div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>

<script>
const cashfree = Cashfree({ mode: "<?php echo CF_JS_ENV; ?>" });

$('#address_selector').on('change', function() {
    if ($(this).val() === 'new_entry') {
        $('#new_address_form').slideDown();
    } else {
        $('#new_address_form').slideUp();
    }
});

// ========== APPLY COUPON ==========
$('#applyCouponBtn').click(function() {
    const couponCode = $('#coupon_code').val().trim().toUpperCase();
    if (!couponCode) {
        Swal.fire('Warning', 'Please enter coupon code', 'warning');
        return;
    }
    
    $(this).prop('disabled', true);
    $('#couponMessage').html('<i class="fas fa-spinner fa-spin"></i> Applying coupon...');
    
    $.ajax({
        url: 'apply_coupon.php',
        type: 'POST',
        data: { coupon_code: couponCode },
        dataType: 'json',
        timeout: 30000,
        success: function(response) {
            console.log('Response:', response);
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Coupon Applied!',
                    text: response.message,
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    location.reload();
                });
            } else {
                $('#couponMessage').html('<span class="text-danger">' + response.message + '</span>');
                $('#applyCouponBtn').prop('disabled', false);
            }
        },
        error: function(xhr, status, error) {
            console.log('Status:', status);
            console.log('Error:', error);
            console.log('Response:', xhr.responseText);
            
            // Show exact error
            $('#couponMessage').html('<span class="text-danger">Error: ' + xhr.status + ' - ' + xhr.responseText + '</span>');
            $('#applyCouponBtn').prop('disabled', false);
            
            Swal.fire({
                icon: 'error',
                title: 'Error Details',
                html: '<pre>' + (xhr.responseText || 'No response text') + '</pre>',
                confirmButtonColor: '#3085d6'
            });
        }
    });
});

// ========== REMOVE COUPON ==========
$('#removeCouponBtn').click(function() {
    $.ajax({
        url: 'remove_coupon.php',
        type: 'POST',
        success: function() {
            location.reload();
        }
    });
});

// ========== PAYMENT ==========
$('#payBtn').click(function() {
    const addrId = $('#address_selector').val();

    if (!addrId) {
        Swal.fire('Required', 'Please select address', 'warning');
        return;
    }

    if (addrId === 'new_entry') {
        const newAddress = $('#new_address').val().trim();
        const newCity = $('#new_city').val().trim();
        if (!newAddress && !newCity) {
            Swal.fire('Warning', 'Please enter address or city', 'warning');
            return;
        }
    }

    $(this).prop('disabled', true);
    
    Swal.fire({
        title: 'Processing...',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });

    $.ajax({
        url: 'place_order_cashfree.php',
        type: 'POST',
        data: {
            address_type: (addrId === 'new_entry') ? 'new' : 'saved',
            address_id: addrId,
            new_address: $('#new_address').val(),
            new_city: $('#new_city').val(),
            new_state: $('#new_state').val()
        },
        dataType: 'json',
        timeout: 60000,
        success: function(res) {
            console.log('Payment Response:', res);
            if (res.success) {
                Swal.close();
                cashfree.checkout({
                    paymentSessionId: res.payment_session_id,
                    returnUrl: "<?php echo APP_URL; ?>/order_success.php?order_id=" + res.order_id
                });
            } else {
                $('#payBtn').prop('disabled', false);
                Swal.fire('Error', res.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            $('#payBtn').prop('disabled', false);
            console.error('Payment Error:', status, error);
            console.error('Response:', xhr.responseText);
            
            let errorMsg = 'Network Error. Please try again.';
            if (xhr.responseText) {
                try {
                    const errRes = JSON.parse(xhr.responseText);
                    errorMsg = errRes.message || errorMsg;
                } catch(e) {
                    errorMsg = 'Server error. Check console for details.';
                }
            }
            Swal.fire('Error', errorMsg, 'error');
        }
    });
});
</script>

</body>
</html>