<?php
session_start();

// 1. એડમિન ચેક
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}

// ડેટાબેઝ કનેક્શન
$conn = new mysqli("localhost", "root", "", "perfume_palace");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* ================= AJAX OPERATIONS ================= */
if (isset($_POST['action'])) {
    
    // Delete Offer
    if ($_POST['action'] == "delete_offer") {
        $id = intval($_POST['offer_id']);
        $conn->query("DELETE FROM offers WHERE id=$id");
        exit("success");
    }

    // Add / Edit Offer
    if ($_POST['action'] == "add_offer" || $_POST['action'] == "edit_offer") {
        $name     = mysqli_real_escape_string($conn, $_POST['offer_name']);
        $discount = intval($_POST['discount_percent']);
        $code     = mysqli_real_escape_string($conn, $_POST['promo_code']);
        $expiry   = $_POST['expiry_date'];
        $status   = $_POST['status'];
        $id       = isset($_POST['offer_id']) ? intval($_POST['offer_id']) : 0;

        if ($_POST['action'] == "add_offer") {
            $sql = "INSERT INTO offers (offer_name, discount_percent, promo_code, expiry_date, status) 
                    VALUES ('$name', $discount, '$code', '$expiry', '$status')";
        } else {
            $sql = "UPDATE offers SET offer_name='$name', discount_percent=$discount, 
                    promo_code='$code', expiry_date='$expiry', status='$status' WHERE id=$id";
        }

        if($conn->query($sql)) { echo "success"; } else { echo "Error: " . $conn->error; }
        exit;
    }

    // Toggle Status
    if ($_POST['action'] == "change_status") {
        $id = intval($_POST['offer_id']);
        $new = ($_POST['current_status'] == "Active") ? "Expired" : "Active";
        $conn->query("UPDATE offers SET status='$new' WHERE id=$id");
        exit("success");
    }
}

/* ================= PAGINATION LOGIC ================= */
$limit = 1; // એક પેજ પર કેટલા રેકોર્ડ બતાવવા છે
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// કુલ રેકોર્ડ ગણવા માટે સાચી ક્વેરી (ટેબલનું નામ 'offers' વાપરવું)
$count_res = $conn->query("SELECT COUNT(*) AS total FROM offers");
$total_data = $count_res->fetch_assoc();
$total_records = $total_data['total'];
$total_pages = ceil($total_records / $limit);

// ડેટા ફેચ કરવા માટે સાચી ક્વેરી (LIMIT/OFFSET સાથે)
$offers_result = $conn->query("SELECT * FROM offers ORDER BY id DESC LIMIT $limit OFFSET $offset");
?>

<!DOCTYPE html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <title>Offers Management | Admin</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
        #search { padding:12px; width:320px; background:#020617; border:1px solid #334155; color:white; border-radius:8px; outline:none; margin-bottom: 20px; }
        #search:focus { border-color: var(--accent); }

        /* TABLE (તમારા પહેલાના સ્ટ્રક્ચર મુજબ) */
        .table-box { background:var(--card); padding:20px; border-radius:12px; box-shadow: 0 4px 6px rgba(0,0,0,0.2); }
        table { width:100%; border-collapse:collapse; }
        th { background:var(--accent); color:black; padding:15px; text-align:center; font-size: 14px; }
        td { padding:15px; text-align:center; border-bottom: 1px solid #334155; font-size: 14px; }

        /* BUTTONS */
        .btn { padding:8px 15px; border:none; border-radius:6px; cursor:pointer; font-weight:bold; transition: 0.2s; font-size: 13px; text-decoration: none; display: inline-block; }
        .btn-add { background:var(--accent); color:black; margin-bottom:15px; }
        .btn-view { background:var(--success); color:white; }
        .btn-edit { background: #f59e0b; color:white; }
        .btn-delete { background: var(--danger); color:white; }
        
        /* STATUS STYLES */
        .status-btn { border:none; padding:6px 12px; border-radius:20px; cursor:pointer; font-size:12px; font-weight:bold; transition: 0.3s; }
        .active-status { background: #064e3b; color: #6ee7b7; border: 1px solid #059669; }
        .expired-status { background: #7f1d1d; color: #fca5a5; border: 1px solid #dc2626; }

        /* MODALS */
        .modal { display:none; position:fixed; width:100%; height:100%; background:rgba(0,0,0,0.85); z-index:2000; top:0; left:0; backdrop-filter: blur(5px); align-items: center; justify-content: center; }
        .modal-content { background:#1e293b; margin: auto; padding:30px; width:450px; border-radius:15px; border:1px solid var(--accent); color: white; max-height: 85vh; overflow-y: auto; position: relative; }
        .close { float:right; font-size:28px; cursor:pointer; color: #94a3b8; }
        .close:hover { color:white; }

        label { display:block; margin-top:15px; font-size:13px; color:var(--accent); font-weight: bold; }
        input, textarea, select { width:100%; padding:12px; margin-top:5px; background:#020617; border:1px solid #334155; color:white; border-radius:8px; box-sizing: border-box; }

        #msgBox { position:fixed; top:20px; right:20px; padding:15px 25px; border-radius:8px; display:none; z-index:9999; font-weight:bold; box-shadow: 0 5px 15px rgba(0,0,0,0.3); background: var(--success); color: white; }
    </style>
</head>
<body>
<?php include_once 'admin_sidebar.php';?>

<div id="msgBox"></div>

<!-- <div class="sidebar">
    <h2>ADMIN</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="users.php">Users</a>
    <a href="products.php">Products</a>
    <a href="orders.php">Orders</a>
    <a href="offers.php" class="active">Offers</a>
    <a href="messages.php">Messages</a>
    <a href="manage_about.php">Manage About</a>
    <a href="logout.php">Logout</a>
</div> -->

<div class="main">
    <div class="header">
        <div>
            <h2 style="margin:0;">Offers Management</h2>
            <small style="color:#94a3b8;">Manage promotional codes and discounts</small>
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

    <input type="text" id="search" placeholder="🔍 Search by name or promo code...">
    <br>
    <button class="btn btn-add" onclick="openAddModal()">+ Create New Offer</button>

    <div class="table-box">
        <table id="offerTable">
            <thead>
                <tr>
                    <th>Offer Name</th>
                    <th>Discount</th>
                    <th>Promo Code</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="offerTableBody">
                <?php if($offers_result->num_rows > 0): ?>
                    <?php while($row = $offers_result->fetch_assoc()): ?>
                    <tr>
                        <td><b><?= htmlspecialchars($row['offer_name']) ?></b></td>
                        <td><?= $row['discount_percent'] ?>%</td>
                        <td><code style="background:#020617; padding:5px; border-radius:4px; border: 1px solid #334155;"><?= htmlspecialchars($row['promo_code']) ?></code></td>
                        <td><?= date('d M Y', strtotime($row['expiry_date'])) ?></td>
                        <td>
                            <button onclick="changeStatus(<?= $row['id'] ?>, '<?= $row['status'] ?>')" 
                                    class="status-btn <?= ($row['status']=='Active')?'active-status':'expired-status' ?>">
                                <?= $row['status'] ?>
                            </button>
                        </td>
                        <td>
                            <button class="btn btn-view" onclick='viewOffer(<?= json_encode($row) ?>)'>View</button>
                            <button class="btn btn-edit" onclick='openEditModal(<?= json_encode($row) ?>)'>Edit</button>
                            <button class="btn btn-delete" onclick="deleteOffer(<?= $row['id'] ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align:center;">No offers found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <?php if($total_pages > 1) { include_once 'pagination.php'; } ?>
    </div>
</div>

<div id="viewModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="$('#viewModal').fadeOut(200)">&times;</span>
        <h3 style="color:var(--accent);">Offer Details</h3>
        <hr style="border:0; border-top:1px solid #334155; margin-bottom:15px;">
        <div id="viewContent" style="line-height: 2;"></div>
        <br>
        <button class="btn btn-add" style="width:100%" onclick="$('#viewModal').fadeOut(200)">Close</button>
    </div>
</div>

<div id="offerModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="$('#offerModal').fadeOut(200)">&times;</span>
        <h3 id="modalTitle" style="color:var(--accent);">Create Offer</h3>
        <form id="offerForm">
            <input type="hidden" name="offer_id" id="off_id">
            <input type="hidden" name="action" id="formAction">
            
            <label>Offer Name</label>
            <input type="text" name="offer_name" id="off_name" required>
            
            <label>Discount %</label>
            <input type="number" name="discount_percent" id="off_discount" required>
            
            <label>Promo Code</label>
            <input type="text" name="promo_code" id="off_code" required>
            
            <label>Expiry Date</label>
            <input type="date" name="expiry_date" id="off_expiry" required>
            
            <label>Status</label>
            <select name="status" id="off_status">
                <option value="Active">Active</option>
                <option value="Expired">Expired</option>
            </select>

            <button type="submit" class="btn btn-add" style="width:100%; margin-top:25px; height:45px;">Save Offer</button>
        </form>
    </div>
</div>

<script>
function showMsg(m) {
    $("#msgBox").stop().hide().text(m).fadeIn(200);
    setTimeout(() => $("#msgBox").fadeOut(500), 2500);
}

$(document).ready(function(){
    // Profile Dropdown
    $("#profileToggle").click(function(e){
        e.stopPropagation();
        $("#myDropdown").fadeToggle(200);
    });
    $(document).click(function(){ $("#myDropdown").fadeOut(200); });

    // JavaScript રિયલ-ટાઇમ સર્ચ (તમારા પહેલાના કોડ મુજબ)
    $("#search").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#offerTableBody tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

    // Form Submit
    $("#offerForm").submit(function(e){
        e.preventDefault();
        $.post("offers.php", $(this).serialize(), function(res){
            if(res.trim() == "success") {
                showMsg("Offer Saved Successfully!");
                setTimeout(()=> location.reload(), 1000);
            } else { alert(res); }
        });
    });
});

function viewOffer(d) {
    let html = `
        <p><b>Name:</b> ${d.offer_name}</p>
        <p><b>Discount:</b> ${d.discount_percent}%</p>
        <p><b>Promo Code:</b> <span style="color:var(--accent)">${d.promo_code}</span></p>
        <p><b>Expiry:</b> ${d.expiry_date}</p>
        <p><b>Status:</b> ${d.status}</p>
    `;
    $("#viewContent").html(html);
    $("#viewModal").css('display', 'flex').hide().fadeIn(200);
}

function openAddModal() {
    $("#offerForm")[0].reset();
    $("#off_id").val("");
    $("#formAction").val("add_offer");
    $("#modalTitle").text("Create New Offer");
    $("#offerModal").css('display', 'flex').hide().fadeIn(200);
}

function openEditModal(d) {
    $("#formAction").val("edit_offer");
    $("#off_id").val(d.id);
    $("#off_name").val(d.offer_name);
    $("#off_discount").val(d.discount_percent);
    $("#off_code").val(d.promo_code);
    $("#off_expiry").val(d.expiry_date);
    $("#off_status").val(d.status);
    $("#modalTitle").text("Edit Offer Details");
    $("#offerModal").css('display', 'flex').hide().fadeIn(200);
}

function deleteOffer(id) {
    if(confirm("Confirm: Are you sure you want to delete this offer?")) {
        $.post("offers.php", {action:"delete_offer", offer_id:id}, function(){ 
            showMsg("Offer Deleted");
            setTimeout(()=> location.reload(), 800);
        });
    }
}

function changeStatus(id, s) {
    let nextStatus = (s == "Active") ? "Expired" : "Active";
    
    if(confirm("Change status to " + nextStatus + "?")) {
        $.post("offers.php", {action: "change_status", offer_id: id, current_status: s}, function(res) {
            showMsg("Status Updated to " + nextStatus);
            setTimeout(()=> location.reload(), 800);
        });
    }
}
</script>

</body>
</html>