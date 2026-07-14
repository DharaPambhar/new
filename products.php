<?php
session_start();

// 1. સહી સેશન વેરિએબલ ચેક કરો
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}

// ડેટાબેઝ કનેક્શન
$conn = new mysqli("localhost", "root", "", "perfume_palace");

// કનેક્શન ચેક કરો
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Pagination Logic
$limit = 5; 
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$products = $conn->query("SELECT * FROM products ORDER BY id ASC LIMIT $limit OFFSET $offset");
$total_res = $conn->query("SELECT COUNT(*) AS total FROM products");
$total_pages = ceil($total_res->fetch_assoc()['total'] / $limit);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products Management | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <style>
        :root { 
            --dark: #0f172a; 
            --card: #1e293b; 
            --accent: #06b6d4; 
            --text: #e2e8f0; 
            --danger: #ef4444; 
            --success: #22c55e; 
            --review: #8b5cf6;
            --review-hover: #7c3aed;
        }
        body { 
            margin: 0; 
            display: flex; 
            background: var(--dark); 
            color: var(--text); 
            font-family: 'Segoe UI', sans-serif; 
        }

        /* SIDEBAR */
        .sidebar { 
            width: 250px; 
            background: #020617; 
            height: 100vh; 
            position: fixed; 
            z-index: 100;
            box-shadow: 4px 0 10px rgba(0,0,0,0.3);
        }

        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid #1e293b;
            margin-bottom: 10px;
        }

        .sidebar-header h2 {
            color: var(--accent);
            margin: 0;
            font-size: 1.5rem;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .sidebar-menu {
            padding: 10px;
        }

        .sidebar a { 
            display: flex;
            align-items: center;
            padding: 14px 18px; 
            color: #94a3b8; 
            text-decoration: none; 
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar a i {
            margin-right: 15px;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .sidebar a:hover { 
            background: rgba(6, 182, 212, 0.1); 
            color: var(--accent); 
            padding-left: 25px;
        }

        .sidebar a.active { 
            background: var(--accent); 
            color: #0f172a; 
            box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
        }

        .sidebar a.active i {
            color: #0f172a;
        }

        /* MAIN CONTENT */
        .main { 
            flex: 1; 
            padding: 30px; 
            margin-left: 250px; 
        }
        
        .header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 30px; 
        }
        
        /* PROFILE DROPDOWN */
        .profile-container { 
            position: relative; 
            cursor: pointer; 
        }
        
        .profile { 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            padding: 8px 15px; 
            background: #1e293b; 
            border-radius: 8px; 
            border: 1px solid #334155; 
        }
        
        .profile img { 
            width: 40px; 
            height: 40px; 
            border-radius: 50%; 
            border: 2px solid var(--accent); 
            object-fit: cover; 
        }
        
        .dropdown-menu { 
            display: none; 
            position: absolute; 
            right: 0; 
            top: 60px; 
            background: #1e293b; 
            min-width: 180px; 
            box-shadow: 0px 10px 20px rgba(0,0,0,0.5); 
            border-radius: 8px; 
            z-index: 1000; 
            border: 1px solid #334155; 
            overflow: hidden; 
        }
        
        .dropdown-menu a { 
            color: white; 
            padding: 12px 16px; 
            text-decoration: none; 
            display: block; 
        }
        
        .dropdown-menu a:hover { 
            background: var(--accent); 
            color: black; 
        }

        /* TABLE & UI */
        #search { 
            padding: 12px; 
            width: 320px; 
            background: #020617; 
            border: 1px solid #334155; 
            color: white; 
            border-radius: 8px; 
            outline: none; 
            margin-bottom: 20px; 
        }
        
        .table-box { 
            background: var(--card); 
            padding: 20px; 
            border-radius: 12px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.2); 
            overflow-x: auto;
        }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
            min-width: 800px;
        }
        
        th { 
            background: var(--accent); 
            color: black; 
            padding: 15px; 
            text-align: center; 
        }
        
        td { 
            padding: 15px; 
            text-align: center; 
            border-bottom: 1px solid #334155; 
        }

        /* BUTTONS */
        .btn { 
            padding: 6px 12px; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            font-weight: bold; 
            transition: 0.2s; 
            font-size: 12px; 
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
        }
        
        .btn-add { 
            background: var(--accent); 
            color: black; 
            margin-bottom: 15px; 
            padding: 10px 20px;
        }
        
        .btn-view { 
            background: var(--success); 
            color: white; 
        }
        
        .btn-edit { 
            background: #f59e0b; 
            color: white; 
        }
        
        .btn-delete { 
            background: var(--danger); 
            color: white; 
        }
        
        .btn-review {
            background: var(--review);
            color: white;
        }
        
        .btn-review:hover {
            background: var(--review-hover);
            transform: translateY(-2px);
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }

        .status { 
            padding: 5px 12px; 
            border-radius: 20px; 
            border: 1px solid; 
            cursor: pointer; 
            font-size: 11px; 
            font-weight: bold; 
        }
        
        .Active { 
            background: #064e3b; 
            color: #6ee7b7; 
            border-color: #059669; 
        }
        
        .Inactive { 
            background: #7f1d1d; 
            color: #fca5a5; 
            border-color: #dc2626; 
        }

        /* MODALS */
        .modal { 
            display: none; 
            position: fixed; 
            width: 100%; 
            height: 100%; 
            background: rgba(0,0,0,0.85); 
            z-index: 2000; 
            top: 0; 
            left: 0; 
            backdrop-filter: blur(5px); 
            align-items: center; 
            justify-content: center; 
        }
        
        .modal-content { 
            background: #1e293b; 
            padding: 30px; 
            width: 450px; 
            border-radius: 15px; 
            border: 1px solid var(--accent); 
            color: white; 
            max-height: 85vh; 
            overflow-y: auto; 
            position: relative; 
        }
        
        .close { 
            float: right; 
            font-size: 28px; 
            cursor: pointer; 
            color: #94a3b8; 
        }
        
        input, select { 
            width: 100%; 
            padding: 12px; 
            margin-top: 5px; 
            background: #020617; 
            border: 1px solid #334155; 
            color: white; 
            border-radius: 8px; 
            box-sizing: border-box; 
        }
        
        label { 
            display: block; 
            margin-top: 15px; 
            font-size: 13px; 
            color: var(--accent); 
            font-weight: bold; 
        }

        #msgBox { 
            position: fixed; 
            top: 20px; 
            right: 20px; 
            padding: 15px 25px; 
            border-radius: 8px; 
            display: none; 
            z-index: 9999; 
            font-weight: bold; 
            background: var(--success); 
            color: white; 
        }
        
        .error {
            color: #ef4444;
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }
        
        input.error, select.error {
            border-color: #ef4444 !important;
        }
        
        /* COUPON BANNER STYLES */
        @keyframes fadeOut {
            0% { opacity: 1; transform: translateY(0); }
            70% { opacity: 0.7; }
            100% { opacity: 0; transform: translateY(-20px); visibility: hidden; }
        }
        
        .coupon-badge {
            display: inline-block;
            background: #020617;
            border: 1px solid #334155;
            border-radius: 50px;
            padding: 6px 14px;
            margin: 4px 6px 4px 0;
            font-size: 12px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .coupon-badge:hover {
            border-color: #06b6d4;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(6,182,212,0.2);
        }
        
        .copy-notification {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #06b6d4;
            color: #0f172a;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            z-index: 9999;
            animation: fadeOut 2s ease;
        }
        
        /* Actions column */
        .actions-cell {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            justify-content: center;
        }
        
        .review-badge {
            background: var(--review);
            border-radius: 10px;
            padding: 2px 6px;
            font-size: 10px;
            margin-left: 5px;
        }
    </style>
</head>
<body>

<div id="msgBox"></div>

<!-- SIDEBAR -->
<?php include 'admin_sidebar.php'; ?>

<div class="main">
    <div class="header">
        <div>
            <h2 style="margin:0;">Products Management</h2>
            <small style="color:#94a3b8;">Manage stock and details</small>
        </div>
        <div class="profile-container" id="profileToggle">
            <div class="profile">
                <div style="text-align: right;">
                    <small style="color:#94a3b8;">Welcome,</small><br>
                    <b><?php echo $_SESSION['user_name'] ?? 'Admin'; ?></b>
                </div>
                <img src="uploads/admin.jpg" alt="Profile">
            </div>
            <div class="dropdown-menu" id="myDropdown">
                <a href="profile_view.php">👁️ View Profile</a>
                <a href="profile_edit.php">✏️ Edit Profile</a>
                <hr style="border:0; border-top:1px solid #334155; margin:0;">
                <a href="logout.php" style="color: var(--danger);">🔒 Logout</a>
            </div>
        </div>
    </div>

    <!-- ========== COUPON BANNER START ========== -->
    <div class="coupon-banner" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); border-left: 5px solid #06b6d4; padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                <div style="background: #06b6d4; width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-gift" style="font-size: 24px; color: #0f172a;"></i>
                </div>
                <div>
                    <strong style="color: #06b6d4; font-size: 16px;">🎉 Active Coupons & Offers</strong>
                    <div style="margin-top: 8px;">
                        <?php
                        // Get active coupons from database
                        $active_coupons = mysqli_query($conn, "SELECT code, description, discount_value, discount_type, valid_until FROM coupons WHERE status='active' AND valid_until > NOW() ORDER BY id DESC LIMIT 5");
                        
                        if(mysqli_num_rows($active_coupons) > 0):
                            while($coupon = mysqli_fetch_assoc($active_coupons)):
                                $discount_text = ($coupon['discount_type'] == 'percentage') ? $coupon['discount_value'].'% OFF' : '₹'.$coupon['discount_value'].' OFF';
                                $expiry_date = date('d M', strtotime($coupon['valid_until']));
                                $days_left = (strtotime($coupon['valid_until']) - time()) / (60*60*24);
                                $expiry_color = ($days_left <= 3) ? '#ef4444' : '#475569';
                        ?>
                            <span class="coupon-badge" onclick="copyCouponCode('<?php echo $coupon['code']; ?>')">
                                <i class="fas fa-ticket-alt" style="color: #06b6d4; margin-right: 5px;"></i>
                                <strong style="color: #fbbf24;"><?php echo $coupon['code']; ?></strong>
                                <span style="color: #94a3b8;">(<?php echo $discount_text; ?>)</span>
                                <small style="color: <?php echo $expiry_color; ?>; margin-left: 5px;">
                                    <?php echo ($days_left <= 3) ? '⚠️ ' : ''; ?>
                                    until <?php echo $expiry_date; ?>
                                </small>
                            </span>
                        <?php 
                            endwhile;
                        else:
                        ?>
                            <span style="color: #94a3b8; font-size: 13px;">No active coupons. <a href="manage_coupons.php" style="color: #06b6d4;">Create one →</a></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div style="margin-top: 10px;">
                <a href="manage_coupons.php" style="background: #06b6d4; color: #0f172a; padding: 8px 18px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: bold; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-plus-circle"></i> Manage Coupons
                </a>
            </div>
        </div>
    </div>
    <!-- ========== COUPON BANNER END ========== -->

    <input type="text" id="search" placeholder="🔍 Search products...">
    <br>
    <button class="btn btn-add" onclick="openAdd()"><i class="fas fa-plus"></i> Add New Product</button>

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Details</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="productTableBody">
                <?php while($row = $products->fetch_assoc()): 
                    // Get review count for this product
                    $review_count_query = "SELECT COUNT(*) as count FROM reviews WHERE product_id = " . $row['id'] . " AND status = 'approved'";
                    $review_count_result = mysqli_query($conn, $review_count_query);
                    $review_count = mysqli_fetch_assoc($review_count_result)['count'];
                    
                    // Get average rating
                    $avg_rating_query = "SELECT AVG(rating) as avg FROM reviews WHERE product_id = " . $row['id'] . " AND status = 'approved'";
                    $avg_rating_result = mysqli_query($conn, $avg_rating_query);
                    $avg_rating = round(mysqli_fetch_assoc($avg_rating_result)['avg'] ?? 0, 1);
                ?>
                <tr id="row_<?php echo $row['id']; ?>">
                    <td>#<?php echo $row['id']; ?></td>
                    <td><img src="<?php echo $row['image']; ?>" style="width:40px; height:40px; border-radius:5px; object-fit:cover;" onerror="this.src='https://via.placeholder.com/40'"></td>
                    <td>
                        <b><?php echo htmlspecialchars($row['name']); ?></b><br>
                        <small><?php echo htmlspecialchars($row['brand']); ?></small>
                        <?php if($review_count > 0): ?>
                            <br>
                            <small class="review-badge">
                                <i class="fas fa-star" style="color: #fbbf24;"></i> <?php echo $avg_rating; ?> (<?php echo $review_count; ?> reviews)
                            </small>
                        <?php endif; ?>
                     </td>
                    <td style="color:var(--accent)">₹<?php echo number_format($row['price'], 2); ?></td>
                    <td><?php echo $row['stock']; ?></td>
                    <td>
                        <button class="status <?php echo $row['status']; ?>" onclick="toggleStatus(<?php echo $row['id']; ?>, '<?php echo $row['status']; ?>')">
                            <?php echo $row['status']; ?>
                        </button>
                    </td>
                    <td>
                        <div class="actions-cell">
                            <button class="btn btn-view" onclick='viewProduct(<?php echo json_encode($row); ?>)'>
                                <i class="fas fa-eye"></i> View
                            </button>
                            <button class="btn btn-edit" onclick='editProduct(<?php echo json_encode($row); ?>)'>
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-delete" onclick="deleteProduct(<?php echo $row['id']; ?>)">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                            <a href="reviews.php?product_id=<?php echo $row['id']; ?>" class="btn btn-review">
                                <i class="fas fa-star"></i> Reviews 
                                <?php if($review_count > 0): ?>
                                    <span style="background: rgba(255,255,255,0.2); padding: 2px 6px; border-radius: 10px; font-size: 10px;"><?php echo $review_count; ?></span>
                                <?php endif; ?>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <div id="paginationContainer" style="margin-top:20px; text-align:center;">
            <?php if($total_pages > 1): ?>
                <a href="?page=<?php echo ($page > 1) ? $page-1 : 1; ?>" style="padding:8px 12px; background:#1e293b; color:var(--accent); text-decoration:none; border-radius:5px; margin:2px;">Prev</a>
                
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" style="padding:8px 12px; background:<?php echo $page==$i ? 'var(--accent)' : '#1e293b'; ?>; color:<?php echo $page==$i ? 'black' : 'white'; ?>; text-decoration:none; border-radius:5px; margin:2px;"><?php echo $i; ?></a>
                <?php endfor; ?>

                <a href="?page=<?php echo ($page < $total_pages) ? $page+1 : $total_pages; ?>" style="padding:8px 12px; background:#1e293b; color:var(--accent); text-decoration:none; border-radius:5px; margin:2px;">Next</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- VIEW MODAL -->
<div id="viewModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="$('#viewModal').fadeOut(200)">&times;</span>
        <h3 style="color:var(--accent);">Product Specifications</h3>
        <hr style="border:0; border-top:1px solid #334155; margin-bottom:15px;">
        <div id="viewBody" style="line-height: 2;"></div>
        <br>
        <button class="btn btn-add" style="width:100%" onclick="$('#viewModal').fadeOut(200)">Close</button>
    </div>
</div>

<!-- ADD/EDIT PRODUCT MODAL -->
<div id="productModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="$('#productModal').fadeOut(200)">&times;</span>
        <h3 id="modalTitle">Add Product</h3>
        <form id="productForm" enctype="multipart/form-data">
            <input type="hidden" name="id" id="prod_id">
            <input type="hidden" name="action" value="save_product">
            
            <label>Product Name *</label>
            <input type="text" name="name" id="name" required>

            <label>Brand *</label>
            <input type="text" name="brand" id="brand" required>

            <label>Price (₹) *</label>
            <input type="number" name="price" id="price" step="0.01" required>

            <label>Stock *</label>
            <input type="number" name="stock" id="stock" required>

            <label>Status</label>
            <select name="status" id="status">
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>

            <label>Product Image</label>
            <input type="file" name="image" id="imageInput" accept="image/*">
            <img id="imgPrev" style="width:60px; height:60px; margin-top:10px; display:none; border-radius:5px;">

            <button type="submit" class="btn btn-add" style="width:100%; margin-top:20px;">Save Product</button>
        </form>
    </div>
</div>

<script>
// Show message function
function showMsg(m) {
    $("#msgBox").text(m).fadeIn();
    setTimeout(() => $("#msgBox").fadeOut(), 2000);
}

// Copy coupon code function
function copyCouponCode(code) {
    navigator.clipboard.writeText(code).then(function() {
        let notification = document.createElement('div');
        notification.className = 'copy-notification';
        notification.innerHTML = '✓ Copied: ' + code;
        document.body.appendChild(notification);
        setTimeout(() => notification.remove(), 2000);
    }).catch(function(err) {
        alert('Press Ctrl+C to copy: ' + code);
    });
}

// View product
function viewProduct(p) {
    let data = (typeof p === 'string') ? JSON.parse(p) : p;
    let html = `
        <div style="text-align:center; margin-bottom:20px;">
            <img src="${data.image}" style="width:150px; height:150px; object-fit:cover; border-radius:15px; border:2px solid var(--accent);" onerror="this.src='https://via.placeholder.com/150'">
        </div>
        <table style="width:100%; color:white; border:none;">
            <tr><td style="text-align:left; border:none;"><b>Product:</b></td><td style="text-align:left; border:none;">${data.name}</td></tr>
            <tr><td style="text-align:left; border:none;"><b>Brand:</b></td><td style="text-align:left; border:none;">${data.brand}</td></tr>
            <tr><td style="text-align:left; border:none;"><b>Price:</b></td><td style="text-align:left; border:none; color:var(--accent);">₹${parseFloat(data.price).toFixed(2)}</td></tr>
            <tr><td style="text-align:left; border:none;"><b>Stock:</b></td><td style="text-align:left; border:none;">${data.stock} Units</td></tr>
            <tr><td style="text-align:left; border:none;"><b>Status:</b></td><td style="text-align:left; border:none;"><span class="status ${data.status}">${data.status}</span></td></tr>
        </table>
    `;
    $("#viewBody").html(html);
    $("#viewModal").css('display', 'flex').hide().fadeIn(200);
}

// Open add product modal
function openAdd() {
    $("#modalTitle").text("Add New Product");
    $("#productForm")[0].reset();
    $("#prod_id").val("");
    $("#imgPrev").hide();
    $("#productModal").css('display', 'flex').hide().fadeIn(200);
}

// Edit product
function editProduct(p) {
    $("#modalTitle").text("Edit Product");
    $("#prod_id").val(p.id);
    $("#name").val(p.name);
    $("#brand").val(p.brand);
    $("#price").val(p.price);
    $("#stock").val(p.stock);
    $("#status").val(p.status);
    $("#imgPrev").attr('src', p.image).show();
    $("#productModal").css('display', 'flex').hide().fadeIn(200);
}

// Toggle product status
function toggleStatus(id, s) {
    let next = s == 'Active' ? 'Inactive' : 'Active';
    if(confirm("Change status to " + next + "?")) {
        $.post("product_actions.php", {action: 'toggle_status', id: id, status: next}, function() {
            showMsg("Status Updated!");
            setTimeout(() => location.reload(), 800);
        });
    }
}

// Delete product
function deleteProduct(id) {
    if(confirm("Delete product permanently? This action cannot be undone!")) {
        $.post("product_actions.php", {action: 'delete', id: id}, function() {
            showMsg("Product Deleted Successfully!");
            $("#row_" + id).fadeOut();
        });
    }
}

// Image preview
$("#imageInput").change(function() {
    if(this.files && this.files[0]) {
        let reader = new FileReader();
        reader.onload = function(e) {
            $("#imgPrev").attr('src', e.target.result).show();
        };
        reader.readAsDataURL(this.files[0]);
    }
});

$(document).ready(function() {
    // Profile dropdown toggle
    $("#profileToggle").click(function(e) { 
        e.stopPropagation(); 
        $("#myDropdown").fadeToggle(200); 
    });
    
    $(document).click(function() { 
        $("#myDropdown").fadeOut(200); 
    });

    // Search functionality
    $("#search").keyup(function() {
        let val = $(this).val();
        if(val.length > 0) {
            $("#paginationContainer").hide(); 
            $.post("product_actions.php", {action: 'search_db', query: val}, function(res) {
                $("#productTableBody").html(res);
            });
        } else {
            location.reload(); 
        }
    });

    // Product Form Validation
    $("#productForm").validate({
        rules: {
            name: { required: true, minlength: 2 },
            brand: { required: true },
            price: { required: true, number: true, min: 1 },
            stock: { required: true, digits: true, min: 0 }
        },
        messages: {
            name: { required: "Please enter product name", minlength: "Name must be at least 2 characters" },
            price: { required: "Please enter price", number: "Please enter valid price", min: "Price must be greater than 0" },
            stock: { required: "Enter stock quantity", digits: "Only numbers allowed", min: "Stock cannot be negative" }
        },
        submitHandler: function(form) {
            let formData = new FormData(form);
            $.ajax({
                url: "product_actions.php",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) { 
                    showMsg("Product Saved Successfully! ✅"); 
                    setTimeout(() => location.reload(), 1000); 
                },
                error: function() {
                    showMsg("Error saving product! ❌");
                }
            });
        }
    });
});
</script>
</body>
</html>