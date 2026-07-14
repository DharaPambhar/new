<?php 
session_start();
include_once 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// fetch orders
$query = mysqli_query($con, "SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders | Perfume Palace</title>

    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root {
            --sidebar-bg: #030a15;
            --main-bg: #0a192f;
            --accent-blue: #3a86ff;
            --menu-hover: rgba(255,255,255,0.08);
            --text-gray: #a0aec0;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--main-bg);
            color: #fff;
            display: flex;
            min-height: 100vh;
        }

        /* MAIN CONTENT */
        .main { 
            margin-left: 280px; 
            padding: 60px; 
            width: calc(100% - 280px);
        }

        h2 {
            margin-bottom: 25px;
            font-size: 2.2rem;
            font-weight: 700;
        }

        /* TABLE */
        .table-container {
            width: 100%;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: var(--accent-blue);
            color: #fff;
            padding: 20px;
            text-align: left;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;
        }

        td {
            padding: 22px 20px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 15px;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        /* BADGES */
        .badge-paid {
            background: #28a745;
            color: #fff;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .badge-pending {
            background: #ffc107;
            color: #000;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        
        .badge-discount {
            background: #17a2b8;
            color: #fff;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
            margin-left: 8px;
        }

        /* REVIEW BUTTON STYLE */
        .btn-review {
            background: #3a86ff;
            color: white;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 8px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-review:hover {
            background: #1e60cc;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(58, 134, 255, 0.3);
            color: #fff;
        }

        .btn-review i {
            font-size: 10px;
        }
        
        .order-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .amount-strikethrough {
            text-decoration: line-through;
            font-size: 13px;
            color: #999;
            display: block;
        }
        
        .final-amount {
            font-weight: bold;
            color: #28a745;
        }
    </style>
</head>

<body>

<?php include 'sidebar1.php'; ?>

<div class="main">

    <h2><i class="fas fa-box"></i> My Orders</h2>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Amount</th>
                    <th>Discount</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Address</th>
                </tr>
            </thead>

            <tbody>
                <?php 
                if(mysqli_num_rows($query) > 0):
                    while($row = mysqli_fetch_assoc($query)):
                        
                        // Calculate values
                        $original_amount = $row['amount'];
                        $discount_amount = $row['discount_amount'] ?? 0;
                        $final_amount = $row['final_amount'] ?? $original_amount;
                        
                        // Status check (Paid or Completed or Pending)
                        $is_paid = ($row['status'] == 'Paid' || $row['status'] == 'Completed');
                ?>
                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td>
                        ₹<?php echo number_format($original_amount, 2); ?>
                        <?php if($discount_amount > 0): ?>
                            <span class="badge-discount">-₹<?php echo number_format($discount_amount, 2); ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($discount_amount > 0): ?>
                            <span class="text-success">₹<?php echo number_format($discount_amount, 2); ?></span>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong class="final-amount">₹<?php echo number_format($final_amount, 2); ?></strong>
                    </td>
                    <td>
                        <div class="order-actions">
                            <?php if($is_paid): ?>
                                <span class="badge-paid"><i class="fas fa-check-circle"></i> Paid</span>
                                <a href="add_review.php?order_id=<?php echo $row['id']; ?>" class="btn-review">
                                    <i class="fas fa-star"></i> Review
                                </a>
                            <?php else: ?>
                                <span class="badge-pending"><i class="fas fa-clock"></i> Pending</span>
                            <?php endif; ?>
                        </div>
                     </td>
                    <td><?php echo htmlspecialchars($row['address'] ?? 'N/A'); ?></td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="8" style="text-align:center; padding:30px;">
                        <i class="fas fa-shopping-bag fa-3x text-muted mb-3 d-block"></i>
                        <h5>No orders found</h5>
                        <p class="text-muted">You haven't placed any orders yet.</p>
                        <a href="shop.php" class="btn btn-primary mt-2">Start Shopping</a>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>