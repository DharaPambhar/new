<?php
session_start();

// 1. ચેક કરો કે એડમિન લોગિન છે કે નહીં
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}

// ડેટાબેઝ કનેક્શન
$conn = new mysqli("localhost", "root", "", "perfume_palace");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ૨. પેજિનેશન લોજિક (Pagination)
$limit = 3; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// ટોટલ યુઝર્સ ગણો
$count_res = $conn->query("SELECT COUNT(*) AS total FROM users");
$total_rows = $count_res->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $limit);

// યુઝર્સ ફેચ કરો (Pagination સાથે)
$users = $conn->query("SELECT * FROM users ORDER BY id ASC LIMIT $limit OFFSET $offset");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users Management | Admin</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --dark:#0f172a;
            --card:#1e293b;
            --accent:#06b6d4;
            --text:#e2e8f0;
            --danger: #ef4444;
            --success: #22c55e;
        }
        /* Validation Error Styles */
        /* ===== VALIDATION FIX ===== */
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
/* Error message text */
/* ✅ ONLY error text (NO RED BOX) */
label.error {
    color: #ef4444;
    font-size: 12px;
    margin-top: 4px;
    display: inline-block;   /* 🔥 IMPORTANT */
    background: none;        /* 🔥 REMOVE RED BG */
    padding: 0;              /* 🔥 REMOVE BOX EFFECT */
}

/* ✅ Input red border only */
input.error,
select.error {
    border: 1px solid #ef4444 !important;
    background: transparent !important; /* 🔥 REMOVE RED FILL */
}

/* OPTIONAL clean focus */
input:focus, select:focus {
    border-color: #06b6d4;
    box-shadow: 0 0 4px rgba(6,182,212,0.4);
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

        /* CONTROLS */
        #search { padding:12px; width:320px; background:#020617; border:1px solid #334155; color:white; border-radius:8px; outline:none; margin-bottom: 20px; }
        #search:focus { border-color: var(--accent); }

        /* TABLE */
        .table-box { background:var(--card); padding:20px; border-radius:12px; box-shadow: 0 4px 6px rgba(0,0,0,0.2); }
        table { width:100%; border-collapse:collapse; }
        th { background:var(--accent); color:black; padding:15px; text-align:center; font-size: 14px; }
        td { padding:15px; text-align:center; border-bottom: 1px solid #334155; font-size: 14px; }
        tr:hover { background: rgba(255,255,255,0.02); }

        /* BUTTONS */
        .btn { padding:8px 15px; border:none; border-radius:6px; cursor:pointer; font-weight:bold; transition: 0.2s; font-size: 13px; }
        .btn-add { background:var(--accent); color:black; margin-bottom:15px; }
        .btn-view { background:var(--success); color:white; }
        .btn-edit { background: #f59e0b; color:white; }
        .btn-delete { background: var(--danger); color:white; }
        
        .status-active { background: #064e3b; color: #6ee7b7; padding:5px 10px; border-radius:20px; border: 1px solid #059669; cursor: pointer; }
        .status-inactive { background: #7f1d1d; color: #fca5a5; padding:5px 10px; border-radius:20px; border: 1px solid #dc2626; cursor: pointer; }

        /* MODALS (તમારી જૂની સ્ટાઇલ મુજબ) */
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
        }
        .modal-content { 
            background: #1e293b; 
            margin: 2% auto; 
            padding: 30px; 
            width: 450px; 
            border-radius: 15px; 
            border: 1px solid var(--accent); 
            color: white; 
            position: relative;
            max-height: 85vh;
            overflow-y: auto;
        }
        .modal-content::-webkit-scrollbar { width: 6px; }
        .modal-content::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 10px; }
        
        .close { float:right; font-size:28px; cursor:pointer; color: #94a3b8; }
        .close:hover { color: white; }

        label { display:block; margin-top:15px; font-size:13px; color:var(--accent); font-weight: bold; }
        input, select { width:100%; padding:12px; margin-top:5px; background:#020617; border:1px solid #334155; color:white; border-radius:8px; box-sizing: border-box; }

        /* PAGINATION */
        .pagination { margin-top: 20px; text-align: center; }
        .pagination a { color: white; padding: 8px 16px; text-decoration: none; border: 1px solid #334155; margin: 0 4px; border-radius: 5px; background: #1e293b; transition: 0.3s; }
        .pagination a:hover, .pagination a.active { background: var(--accent); color: black; border-color: var(--accent); font-weight: bold; }

        /* MESSAGE BOX */
        #msgBox { position:fixed; top:20px; right:20px; padding:15px 25px; border-radius:8px; display:none; z-index:9999; font-weight:bold; box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
        .success { background:var(--success); color:white; }
        .error { background:var(--danger); color:white; }
    </style>
</head>

<body>
<div id="msgBox"></div>
<?php include_once 'admin_sidebar.php';?>
<!-- <div class="sidebar">
    <div class="sidebar-header">
        <h2>ADMIN</h2>
    </div>
    
    <div class="sidebar-menu">
        <a href="admin_dashboard.php" >
            <i class="fas fa-chart-line"></i> Dashboard
        </a>
        <a href="users.php" class="active">
            <i class="fas fa-users"></i> Users
        </a>
        <a href="products.php">
            <i class="fas fa-bottle-droplet"></i> Products
        </a>
        <a href="orders.php">
            <i class="fas fa-shopping-cart"></i> Orders
        </a>
        <a href="offers.php">
            <i class="fas fa-tag"></i> Offers
        </a> 
        <a href="messages.php">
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
        <div><h2 style="margin:0;">Users Management</h2></div>
        <div class="profile-container" id="profileToggle">
            <div class="profile">
                <div style="text-align: right;">
                    <small style="color:#94a3b8;">Welcome,</small><br>
                    <b><?php echo $_SESSION['user_name'] ?? 'Admin'; ?></b>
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

    <input type="text" id="search" placeholder="🔍 Search by name, email or city...">
    <br>
    <button class="btn btn-add" onclick="openAdd()">+ Add New User</button>

    <div class="table-box">
        <table id="userTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Profile</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row=$users->fetch_assoc()){ ?>
                <tr>
                    <td>#<?= $row['id'] ?></td>
                    <td>
                        <img src="<?= !empty($row['image']) ? $row['image'] : 'default.png' ?>" 
                             style="width:45px; height:45px; border-radius:50%; object-fit:cover; border:1px solid #334155;">
                    </td>
                    <td><b><?= $row['name'] ?></b></td>
                    <td><?= $row['email'] ?></td>
                    <td>
                        <button class="<?= $row['status']=='active'?'status-active':'status-inactive' ?>"
                                onclick="toggleStatus(<?= $row['id'] ?>,'<?= $row['status'] ?>')">
                            <?= ucfirst($row['status']) ?>
                        </button>
                    </td>
                    <td>
                        <button class="btn btn-view" onclick="viewUser(<?= $row['id'] ?>)">View</button>
                        <button class="btn btn-edit" onclick="editUser(<?= $row['id'] ?>)">Edit</button>
                        <button class="btn btn-delete" onclick="deleteUser(<?= $row['id'] ?>)">Delete</button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="pagination">
            <?php if($page > 1): ?>
                <a href="?page=<?= $page-1 ?>">« Previous</a>
            <?php endif; ?>

            <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>

            <?php if($page < $total_pages): ?>
                <a href="?page=<?= $page+1 ?>">Next »</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div id="viewModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3>User Details</h3>
        <hr style="border:1px solid var(--accent); margin-bottom:20px;">
        <div id="viewData"></div>
    </div>
</div>

<div id="userModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3 id="title">Add User</h3>
        <form id="userForm" enctype="multipart/form-data">
            <input type="hidden" name="id" id="id">
            
            <label>Full Name</label>
            <input type="text" name="name" id="name" required placeholder="John Doe">

            <label>Email Address</label>
            <input type="email" name="email" id="email" required placeholder="john@example.com">

            <label>Date of Birth</label>
            <input type="date" name="dob" id="dob">

            <label>City</label>
            <input type="text" name="city" id="city" placeholder="Mumbai">

            <label>Role</label>
            <select name="role" id="role">
                <option value="user">Customer / User</option>
                <option value="admin">Administrator</option>
            </select>

            <label>Profile Image</label>
            <input type="file" name="image" id="image" accept="image/*">

            <button type="submit" class="btn btn-add" style="width:100%; margin-top:25px; height:45px;">Save User Details</button>
        </form>
    </div>
</div>

<script>
function showMsg(text, type = "success") {
    $("#msgBox").removeClass("success error").addClass(type).text(text).fadeIn();
    setTimeout(() => $("#msgBox").fadeOut(), 3000);
}

function closeModal() {
    $(".modal").fadeOut(200);
}

function openAdd() {
    $("#userForm")[0].reset();
    $("#id").val("");
    $("#title").text("Add New User");

    // ✅ RESET VALIDATION PROPERLY
    let validator = $("#userForm").validate();
    validator.resetForm();

    $("#userForm").find(".error").removeClass("error");
    $("#userForm").find("label.error").remove();

    $("#userModal").fadeIn(200);
}

$(document).ready(function(){

    // PROFILE DROPDOWN
    $("#profileToggle").click(function(e){
        e.stopPropagation();
        $("#myDropdown").fadeToggle(200);
    });

    $(document).click(function(){
        $("#myDropdown").fadeOut(200);
    });

    // SEARCH
    $("#search").on("keyup", function(){
        let value = $(this).val().toLowerCase();
        $("#userTable tbody tr").filter(function(){
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    // ✅ VALIDATION (ONLY ONE TIME)
    $("#userForm").validate({
        ignore: [],

        rules: {
            name: { required: true, minlength: 3 },
            email: { required: true, email: true },
            dob: { required: true },
            city: { required: true }
        },

        messages: {
            name: { required: "Enter full name", minlength: "Minimum 3 characters" },
            email: { required: "Enter email", email: "Invalid email" },
            dob: "Select DOB",
            city: "Enter city"
        },

        errorClass: "error",

        highlight: function(el){
            $(el).addClass("error");
        },

        unhighlight: function(el){
            $(el).removeClass("error");
        },

        submitHandler: function(form){
            let formData = new FormData(form);

            $.ajax({
                url: "save_user.php",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(){
                    showMsg("User Saved ✅");
                    closeModal();
                    setTimeout(() => location.reload(), 800);
                },
                error: function(){
                    showMsg("Error ❌", "error");
                }
            });

            return false;
        }
    });

});

// GLOBAL FUNCTIONS

function viewUser(id){
    $.post("get_user.php", {id:id}, function(data){
        $("#viewData").html(data);
        $("#viewModal").fadeIn(200);
    });
}

function editUser(id){
    $.post("get_user.php", {id:id, edit:true}, function(data){

        let u = JSON.parse(data);

        $("#id").val(u.id);
        $("#name").val(u.name);
        $("#email").val(u.email);
        $("#dob").val(u.dob);
        $("#city").val(u.city);
        $("#role").val(u.role);

        $("#title").text("Edit User");

        // ✅ RESET ERROR
        let validator = $("#userForm").validate();
        validator.resetForm();

        $("#userForm").find(".error").removeClass("error");
        $("#userForm").find("label.error").remove();

        $("#userModal").fadeIn(200);
    });
}

function deleteUser(id){
    if(confirm("Are you sure?")){
        $.post("delete_user.php", {id:id}, function(){
            showMsg("Deleted", "error");
            setTimeout(() => location.reload(), 800);
        });
    }
}

function toggleStatus(id, status){
    let newStatus = status == 'active' ? 'inactive' : 'active';

    if(confirm("Change status?")){
        $.post("toggle_status.php", {id:id, status:newStatus}, function(){
            showMsg("Status Updated");
            setTimeout(() => location.reload(), 800);
        });
    }
}
</script>
</body>
</html>