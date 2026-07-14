<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "perfume_palace");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* ================= AJAX Backend Actions ================= */
if(isset($_POST['action'])){
    if($_POST['action']=="delete_order"){
        $stmt = $conn->prepare("DELETE FROM orders WHERE id=?");
        $stmt->bind_param("i",$_POST['order_id']);
        $stmt->execute();
        exit("deleted");
    }

    if($_POST['action']=="add_order"){
        $stmt = $conn->prepare("INSERT INTO orders(user_id,product_name,quantity,amount,status) VALUES(?,?,?,?,?)");
        $stmt->bind_param("issds", $_POST['user_id'], $_POST['product_name'], $_POST['quantity'], $_POST['amount'], $_POST['status']);
        $stmt->execute();
        exit("added");
    }

    if($_POST['action']=="edit_order"){
        $stmt = $conn->prepare("UPDATE orders SET user_id=?,product_name=?,quantity=?,amount=?,status=? WHERE id=?");
        $stmt->bind_param("issdsi", $_POST['user_id'], $_POST['product_name'], $_POST['quantity'], $_POST['amount'], $_POST['status'], $_POST['order_id']);
        $stmt->execute();
        exit("updated");
    }

    if($_POST['action']=="change_status"){
        $id=$_POST['order_id'];
        $current=$_POST['current_status'];
        $new = ($current=="Pending")?"Shipped": (($current=="Shipped")?"Delivered":"Pending");
        $stmt=$conn->prepare("UPDATE orders SET status=? WHERE id=?");
        $stmt->bind_param("si",$new,$id);
        $stmt->execute();
        exit("status");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders Management | Admin</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Add this line below -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <style>
        :root {
            --dark:#0f172a; --card:#1e293b; --accent:#06b6d4; --text:#e2e8f0; --danger: #ef4444; --success: #22c55e;
        }

        body { margin:0; display:flex; background:var(--dark); color:var(--text); font-family: 'Segoe UI', sans-serif; }

        /* SIDEBAR */
        .sidebar { width:220px; background:#020617; height:100vh; position: fixed; z-index: 100; border-right: 1px solid #1e293b; }
        .sidebar h2 { text-align:center; color:var(--accent); padding: 20px 0; letter-spacing: 2px; }
        .sidebar a { display:block; padding:15px 25px; color:#94a3b8; text-decoration:none; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background:var(--accent); color:black; font-weight: bold; }
/* SIDEBAR UPDATED */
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
    padding-left: 25px; /* સ્લાઇડ ઇફેક્ટ */
}

.sidebar a.active { 
    background: var(--accent); 
    color: #0f172a; 
    box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
}

.sidebar a.active i {
    color: #0f172a;
}

/* MAIN CONTENT ADJUSTMENT */
.main { flex:1; padding:20px; margin-left: 250px; }
        /* MAIN CONTENT */
        .main { flex:1; padding:30px; margin-left: 220px; }

        /* HEADER & PROFILE */
        .header { display:flex; justify-content:space-between; align-items: center; margin-bottom: 30px; }
        .profile-container { position: relative; cursor: pointer; }
        .profile { display:flex; align-items:center; gap:12px; padding: 8px 15px; background: #1e293b; border-radius: 8px; border: 1px solid #334155; }
        .profile img { width:40px; height:40px; border-radius:50%; border:2px solid var(--accent); object-fit: cover; }

        .dropdown-menu {
            display: none; position: absolute; right: 0; top: 60px; background: #1e293b;
            min-width: 180px; box-shadow: 0px 10px 20px rgba(0,0,0,0.5); border-radius: 8px;
            z-index: 1000; overflow: hidden; border: 1px solid #334155;
        }
        .dropdown-menu a { color: white; padding: 12px 16px; text-decoration: none; display: block; font-size: 14px; }
        .dropdown-menu a:hover { background-color: var(--accent); color: black; }

        /* SEARCH BOX */
        #ajaxSearch { padding:12px; width:320px; background:#020617; border:1px solid #334155; color:white; border-radius:8px; outline:none; margin-bottom: 20px; }
        #ajaxSearch:focus { border-color: var(--accent); }

        /* TABLE */
        .table-box { background:var(--card); padding:20px; border-radius:12px; box-shadow: 0 4px 6px rgba(0,0,0,0.2); }
        table { width:100%; border-collapse:collapse; }
        th { background:var(--accent); color:black; padding:15px; text-align:center; }
        td { padding:15px; text-align:center; border-bottom: 1px solid #334155; }

        /* BUTTONS */
        .btn { padding:8px 15px; border:none; border-radius:6px; cursor:pointer; font-weight:bold; transition: 0.2s; font-size: 13px; }
        .btn-add { background:var(--accent); color:black; margin-bottom:15px; }
        .btn-view { background:var(--success); color:white; }
        .btn-edit { background: #f59e0b; color:white; }
        .btn-delete { background: var(--danger); color:white; }
        
        /* STATUS STYLES */
        .status { padding:5px 12px; border-radius:20px; border: 1px solid; cursor: pointer; font-size: 12px; font-weight: bold; min-width: 90px; }
        .pending { background: #7c2d12; color: #fdba74; border-color: #9a3412; }
        .shipped { background: #1e3a8a; color: #93c5fd; border-color: #1e40af; }
        .delivered { background: #064e3b; color: #6ee7b7; border-color: #059669; }

        /* PAGINATION AJAX STYLE */
        .pagination-wrapper { margin-top: 20px; text-align: center; }
        .pg-btn { padding: 8px 16px; margin: 0 4px; background: #020617; border: 1px solid #334155; color: white; cursor: pointer; border-radius: 5px; transition: 0.3s; }
        .pg-btn:hover { border-color: var(--accent); }
        .active-pg { background: var(--accent); color: black; font-weight: bold; }

        /* MODALS */
        .modal { display:none; position:fixed; width:100%; height:100%; background:rgba(0,0,0,0.85); z-index:2000; top:0; left:0; backdrop-filter: blur(5px); align-items: center; justify-content: center; }
        .modal-content { background:#1e293b; margin: auto; padding:30px; width:450px; border-radius:15px; border:1px solid var(--accent); color: white; max-height: 85vh; overflow-y: auto; position: relative; }
        .close { float:right; font-size:28px; cursor:pointer; color: #94a3b8; }

        label { display:block; margin-top:15px; font-size:13px; color:var(--accent); font-weight: bold; }
        input, select { width:100%; padding:12px; margin-top:5px; background:#020617; border:1px solid #334155; color:white; border-radius:8px; box-sizing: border-box; }

        #msgBox { position:fixed; top:20px; right:20px; padding:15px 25px; border-radius:8px; display:none; z-index:9999; font-weight:bold; box-shadow: 0 5px 15px rgba(0,0,0,0.3); background: var(--success); color:white; }

        .error {
    color: #ef4444;
    font-size: 12px;
    margin-top: 5px;
}

input.error, select.error {
    border-color: #ef4444;
}
    </style>
</head>

<body>
<?php include_once 'admin_sidebar.php';?>

<div id="msgBox"></div>

<!-- <div class="sidebar">
    <div class="sidebar-header">
        <h2>ADMIN</h2>
    </div>
    
    <div class="sidebar-menu">
        <a href="admin_dashboard.php" >
            <i class="fas fa-chart-line"></i> Dashboard
        </a>
        <a href="users.php">
            <i class="fas fa-users"></i> Users
        </a>
        <a href="products.php">
            <i class="fas fa-bottle-droplet"></i> Products
        </a>
        <a href="orders.php" class="active">
            <i class="fas fa-shopping-cart" ></i> Orders
        </a> -->
        <!-- <a href="offers.php">
            <i class="fas fa-tag"></i> Offers
        </a> -->
        <!-- <a href="messages.php">
            <i class="fas fa-envelope"></i> Messages
        </a>
        <a href="manage_about.php">
            <i class="fas fa-info-circle"></i> Manage About
        </a>
        <a href="index.php" target="_blank" rel="noopener noreferrer"><span>🌐</span> View Website</a>
        <a href="setting.php">
    <i class="fas fa-cog"></i> Settings
</a>
        
        <div style="margin-top: 30px; border-top: 1px solid #1e293b; padding-top: 10px;">
            <a href="logout.php" style="color: #ef4444;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</div> -->

<div class="main">
    <div class="header">
        <div>
            <h2 style="margin:0;">Orders Management</h2>
            <small style="color:#94a3b8;">Track and update customer orders</small>
        </div>
        
        <div class="profile-container" id="profileToggle">
            <div class="profile">
                <div style="text-align: right;">
                    <small style="color:#94a3b8;">Welcome,</small><br>
                    <b><?= $_SESSION['user_name'] ?? 'Admin' ?></b>
                </div>
                <img src="uploads/admin.jpg" alt="Admin">
            </div>
            <div class="dropdown-menu" id="myDropdown">
                <a href="profile_view.php">👁️ View Profile</a>
                <a href="profile_edit.php">✏️ Edit Profile</a>
                <hr style="border:0; border-top:1px solid #334155; margin:0;">
                <a href="logout.php" style="color: var(--danger);">🔒 Logout</a>
            </div>
        </div>
    </div>

    <input type="text" id="ajaxSearch" placeholder="🔍 Instant Search (ID, Product, Status)...">
    <br>
    <button class="btn btn-add" onclick="openAdd()">+ Add New Order</button>

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User ID</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="orderTableBody">
                </tbody>
        </table>
        <div id="paginationBody" class="pagination-wrapper"></div>
    </div>
</div>

<div id="modal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3 id="modalTitle">Order Details</h3>
        <form id="orderForm">
            <input type="hidden" name="order_id" id="oid">
            <input type="hidden" name="action" id="action">

            <label>User ID</label>
            <input type="text" name="user_id" id="user" >

            <label>Product Name</label>
            <input type="text" name="product_name" id="product_name" >

            <label>Quantity</label>
            <input type="number" name="quantity" id="quantity" >

            <label>Total Amount</label>
            <input type="text" name="amount" id="amount" required>

            <label>Order Status</label>
            <select name="status" id="status">
                <option>Pending</option>
                <option>Shipped</option>
                <option>Delivered</option>
            </select>

            <button type="submit" class="btn btn-add" style="width:100%; margin-top:20px; height:45px;">Save Order</button>
        </form>
    </div>
</div>

<div id="viewModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeView()">&times;</span>
        <h3>Order Invoice Details</h3>
        <hr style="border:0; border-top:1px solid var(--accent); margin-bottom:15px;">
        <div id="viewContent" style="line-height: 2;"></div>
        <br>
        <button class="btn btn-add" style="width:100%" onclick="closeView()">Done</button>
    </div>
</div>

<script>
$(document).ready(function() {
    loadData(1);

    // Profile Dropdown Toggle
    $("#profileToggle").click(function(e){
        e.stopPropagation();
        $("#myDropdown").fadeToggle(200);
    });
    
    $(document).click(function(){ $("#myDropdown").fadeOut(200); });

    // AJAX Search
    $("#ajaxSearch").on("keyup", function() {
        loadData(1);
    });

    // ✅ FORM VALIDATION (Consolidated)
    $("#orderForm").validate({
        rules: {
            user_id: { required: true, digits: true },
            product_name: { required: true, minlength: 3 },
            quantity: { required: true, digits: true, min: 1 },
            amount: { required: true, number: true, min: 1 },
            status: { required: true }
        },
        messages: {
            user_id: { required: "Enter User ID", digits: "Numbers only" },
            product_name: "Enter product name (min 3 chars)",
            quantity: "Enter valid quantity",
            amount: "Enter valid amount",
            status: "Select a status"
        },
        errorClass: "error",
        submitHandler: function(form) {
            $.ajax({
                url: "orders.php",
                type: "POST",
                data: $(form).serialize(),
                success: function(response) {
                    showMsg("Order Saved Successfully ✅");
                    closeModal();
                    loadData(1);
                    form.reset();
                },
                error: function() {
                    alert("Error saving data");
                }
            });
        }
    });
});

/* --- Functions (Outside Ready) --- */

function loadData(page) {
    let searchVal = $("#ajaxSearch").val();
    $.ajax({
        url: "fetch_orders.php",
        type: "POST",
        data: { page: page, search: searchVal },
        dataType: "json",
        success: function(res) {
            $("#orderTableBody").html(res.table);
            $("#paginationBody").html(res.pagination);
        }
    });
}

function showMsg(text){
    $("#msgBox").text(text).fadeIn();
    setTimeout(()=>$("#msgBox").fadeOut(), 3000);
}

function closeModal(){ $("#modal").fadeOut(200); }
function closeView(){ $("#viewModal").fadeOut(200); }

function openAdd(){
    $("#modal").css("display", "flex").hide().fadeIn(200);
    $("#modalTitle").text("Add New Order");
    $("#action").val("add_order");
    $("#oid").val(""); // Clear ID for new orders
    $("#orderForm")[0].reset();
}

function editData(d){
    $("#modal").css("display", "flex").hide().fadeIn(200);
    $("#modalTitle").text("Edit Order Details");
    $("#action").val("edit_order");
    $("#oid").val(d.id);
    $("#user").val(d.user_id);
    $("#product_name").val(d.product_name);
    $("#quantity").val(d.quantity);
    $("#amount").val(d.amount);
    $("#status").val(d.status);
}

function viewData(d){
    $("#viewModal").css("display", "flex").hide().fadeIn(200);
    $("#viewContent").html(`
        <p><b>Order ID:</b> #${d.id}</p>
        <p><b>User ID:</b> ${d.user_id}</p>
        <p><b>Product:</b> ${d.product_name}</p>
        <p><b>Quantity:</b> ${d.quantity}</p>
        <p><b>Total Amount:</b> $${d.amount}</p>
        <p><b>Current Status:</b> <span class="status ${d.status.toLowerCase()}">${d.status}</span></p>
    `);
}

function deleteOrder(id){
    if(confirm("Are you sure? This order will be deleted permanently.")){
        $.post("orders.php",{action:"delete_order", order_id:id}, function(){
            showMsg("Order Deleted Successfully");
            loadData(1);
        });
    }
}

function changeStatus(id, current){
    $.post("orders.php", {action:"change_status", order_id:id, current_status:current}, function(){
        showMsg("Status Updated!");
        loadData(1);
    });
}
</script>
  
    
</body>
</html>