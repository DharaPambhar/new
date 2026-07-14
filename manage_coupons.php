<?php
// admin/manage_coupons.php
session_start();
include '../db.php';

// Check if admin logged in
if(!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: ../new');
    exit;
}

// Add new coupon
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_coupon'])) {
    $code = strtoupper(mysqli_real_escape_string($con, $_POST['code']));
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $discount_type = $_POST['discount_type'];
    $discount_value = floatval($_POST['discount_value']);
    $min_order_amount = floatval($_POST['min_order_amount']);
    $max_discount_amount = !empty($_POST['max_discount_amount']) ? floatval($_POST['max_discount_amount']) : 'NULL';
    $usage_limit = intval($_POST['usage_limit']);
    $valid_from = date('Y-m-d H:i:s', strtotime($_POST['valid_from']));
    $valid_until = date('Y-m-d H:i:s', strtotime($_POST['valid_until']));
    
    $query = "INSERT INTO coupons (code, description, discount_type, discount_value, min_order_amount, max_discount_amount, usage_limit, valid_from, valid_until) 
              VALUES ('$code', '$description', '$discount_type', $discount_value, $min_order_amount, $max_discount_amount, $usage_limit, '$valid_from', '$valid_until')";
    
    if(mysqli_query($con, $query)) {
        $success = "Coupon added successfully!";
    } else {
        $error = "Error: " . mysqli_error($con);
    }
}

// Get all coupons
$coupons = mysqli_query($con, "SELECT * FROM coupons ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Coupons</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2><i class="fas fa-ticket-alt"></i> Coupon Management</h2>
        
        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <!-- Add Coupon Form -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">Add New Coupon</div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-3">
                            <label>Coupon Code*</label>
                            <input type="text" name="code" class="form-control" required placeholder="WELCOME20">
                        </div>
                        <div class="col-md-3">
                            <label>Description</label>
                            <input type="text" name="description" class="form-control" placeholder="20% off on first order">
                        </div>
                        <div class="col-md-2">
                            <label>Discount Type</label>
                            <select name="discount_type" class="form-control">
                                <option value="percentage">Percentage (%)</option>
                                <option value="fixed">Fixed (₹)</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Discount Value*</label>
                            <input type="number" name="discount_value" class="form-control" required step="0.01">
                        </div>
                        <div class="col-md-2">
                            <label>Min Order (₹)</label>
                            <input type="number" name="min_order_amount" class="form-control" value="0">
                        </div>
                        <div class="col-md-2">
                            <label>Max Discount (₹)</label>
                            <input type="number" name="max_discount_amount" class="form-control" placeholder="Optional">
                        </div>
                        <div class="col-md-2">
                            <label>Usage Limit</label>
                            <input type="number" name="usage_limit" class="form-control" value="1">
                        </div>
                        <div class="col-md-2">
                            <label>Valid From</label>
                            <input type="datetime-local" name="valid_from" class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <label>Valid Until</label>
                            <input type="datetime-local" name="valid_until" class="form-control" required>
                        </div>
                        <div class="col-md-2 mt-4">
                            <button type="submit" name="add_coupon" class="btn btn-primary">Add Coupon</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Coupons List -->
        <div class="card">
            <div class="card-header">All Coupons</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr><th>Code</th><th>Type</th><th>Value</th><th>Min Order</th><th>Used</th><th>Valid Till</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($coupons)): ?>
                        <tr>
                            <td><strong><?php echo $row['code']; ?></strong></td>
                            <td><?php echo $row['discount_type'] == 'percentage' ? $row['discount_value'].'%' : '₹'.$row['discount_value']; ?></td>
                            <td><?php echo $row['discount_type'] == 'percentage' ? $row['discount_value'].'% OFF' : '₹'.$row['discount_value'].' OFF'; ?></td>
                            <td>₹<?php echo number_format($row['min_order_amount']); ?></td>
                            <td><?php echo $row['used_count']; ?>/<?php echo $row['usage_limit']; ?></td>
                            <td><?php echo date('d M Y', strtotime($row['valid_until'])); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $row['status'] == 'active' ? 'success' : 'danger'; ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>