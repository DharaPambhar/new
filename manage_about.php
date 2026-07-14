<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost","root","","perfume_palace");

// Flash message
$msg = $_SESSION['msg'] ?? "";
unset($_SESSION['msg']);

// Save
if(isset($_POST['save'])){
    $id = $_POST['id'];
    $title = $conn->real_escape_string($_POST['title']);
    $text = $conn->real_escape_string($_POST['text']);

    if($id){
        $conn->query("UPDATE about_content SET section_title='$title', section_text='$text' WHERE id=$id");
        $_SESSION['msg']="Updated Successfully ✅";
    }else{
        $conn->query("INSERT INTO about_content(section_title,section_text) VALUES('$title','$text')");
        $_SESSION['msg']="Added Successfully ➕";
    }

    header("Location: manage_about.php");
    exit();
}

// Delete
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM about_content WHERE id=$id");
    $_SESSION['msg']="Deleted Successfully 🗑️";
    header("Location: manage_about.php");
    exit();
}

// Edit
$edit=['id'=>'','section_title'=>'','section_text'=>''];
if(isset($_GET['edit'])){
    $id=(int)$_GET['edit'];
    $res=$conn->query("SELECT * FROM about_content WHERE id=$id");
    if($res->num_rows) $edit=$res->fetch_assoc();
}

$data=$conn->query("SELECT * FROM about_content ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage About</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script>

<style>
:root { --dark:#0f172a; --card:#1e293b; --accent:#06b6d4; --text:#e2e8f0; }

body { margin:0; display:flex; background:var(--dark); color:var(--text); font-family:sans-serif; }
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
/* SIDEBAR */
.sidebar { width:220px; background:#020617; height:100vh; position:fixed; }
.sidebar h2 { text-align:center; color:var(--accent); padding:20px 0; }
.sidebar a { display:block; padding:15px; color:white; text-decoration:none; }
.sidebar a:hover, .active { background:var(--accent); color:black; }

/* MAIN */
.main { flex:1; margin-left:220px; padding:20px; }

/* HEADER */
.header {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

/* RIGHT SIDE */
.header-right {
    display:flex;
    align-items:center;
    gap:15px;
}

/* PROFILE */
.profile {
    display:flex;
    align-items:center;
    gap:10px;
    padding:8px 15px;
    background:#1e293b;
    border-radius:8px;
    border:1px solid #334155;
}

.profile img {
    width:40px;
    height:40px;
    border-radius:50%;
    border:2px solid var(--accent);
}

.profile-container { position:relative; cursor:pointer; }

.dropdown-menu {
    display:none;
    position:absolute;
    right:0;
    top:60px;
    background:#1e293b;
    min-width:180px;
    border-radius:8px;
    border:1px solid #334155;
}

.dropdown-menu a {
    display:block;
    padding:10px;
    color:white;
    text-decoration:none;
}

.dropdown-menu a:hover { background:var(--accent); color:black; }

/* BOX */
.box { background:var(--card); padding:20px; border-radius:10px; margin-bottom:20px; }

/* INPUT */
input,textarea {
    width:100%; padding:10px; margin:10px 0;
    background:#020617; border:1px solid #334155; color:white;
}

/* SEARCH */
#search { width:200px; padding:10px; }

/* BUTTON */
.btn { padding:8px 15px; border:none; border-radius:5px; cursor:pointer; }
.btn-add { background:var(--accent); color:black; }
.btn-edit { background:#22c55e; color:white; }
.btn-del { background:#ef4444; color:white; }
.btn-view { background:#3b82f6; color:white; }

/* TABLE */
table { width:100%; border-collapse:collapse; }
th { background:var(--accent); color:black; padding:12px; }
td { padding:12px; border-bottom:1px solid #334155; }

/* MSG */
#msg {
    position:fixed;
    top:20px;
    right:20px;
    background:#22c55e;
    padding:10px;
    border-radius:5px;
    display:none;
}

/* MODAL */
#viewModal {
    display:none;
    position:fixed;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.8);
    justify-content:center;
    align-items:center;
}
.modal-box {
    background:#1e293b;
    padding:20px;
    border-radius:10px;
    width:400px;
}
</style>
</head>

<body>
<?php include_once 'admin_sidebar.php';?>

<div id="msg"><?= $msg ?></div>
<!-- 
<div class="sidebar">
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
        <a href="orders.php">
            <i class="fas fa-shopping-cart"></i> Orders
        </a> -->
        <!-- <a href="offers.php">
            <i class="fas fa-tag"></i> Offers
        </a> -->
        <!-- <a href="messages.php">
            <i class="fas fa-envelope"></i> Messages
        </a>
        <a href="manage_about.php" class="active">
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

<!-- HEADER -->
<div class="header">
    <h2>Manage About</h2>

    <div class="header-right">

        <button type="button" class="btn btn-add" onclick="toggleForm()">➕ Add</button>

        <input type="text" id="search" placeholder="Search...">

        <div class="profile-container" id="profileToggle">
            <div class="profile">
                <div>
                    <small>Welcome</small><br>
                    <b><?= $_SESSION['user_name'] ?></b>
                </div>
                <img src="uploads/admin.jpg">
            </div>

            <div class="dropdown-menu" id="myDropdown">
                <a href="profile_view.php">View Profile</a>
                <a href="profile_edit.php">Edit Profile</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>

    </div>
</div>

<!-- FORM -->
<div class="box" id="formBox" style="<?= $edit['id']?'display:block':'display:none' ?>">
<form method="POST" id="aboutForm">
<input type="hidden" name="id" value="<?= $edit['id'] ?>">
<input type="text" name="title" value="<?= $edit['section_title'] ?>" placeholder="Title" required>
<textarea name="text" required><?= $edit['section_text'] ?></textarea>
<button type="submit" class="btn btn-add" name="save">Save</button>
</form>
</div>

<!-- TABLE -->
<div class="box">
<table>
<thead>
<tr>
<th>Title</th>
<th>Text</th>
<th>Action</th>
</tr>
</thead>

<tbody id="data">
<?php while($r=$data->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($r['section_title']) ?></td>
<td><?= substr(htmlspecialchars($r['section_text']),0,60) ?>...</td>
<td>
<button type="button" class="btn btn-view" onclick='viewData(<?= json_encode($r) ?>)'>View</button>
<a href="?edit=<?= $r['id'] ?>" class="btn btn-edit">Edit</a>
<a href="?delete=<?= $r['id'] ?>" class="btn btn-del" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

</div>

<!-- MODAL -->
<div id="viewModal">
<div class="modal-box">
<h3 id="vTitle"></h3>
<p id="vText"></p>
<button class="btn btn-add" onclick="closeModal()">Close</button>
</div>
</div>

<script>

// Toggle form
function toggleForm(){ $("#formBox").toggle(); }

// View modal
function viewData(data){
    $("#vTitle").text(data.section_title);
    $("#vText").text(data.section_text);
    $("#viewModal").css("display","flex");
}

// Close modal
function closeModal(){ $("#viewModal").hide(); }

// Profile dropdown
$("#profileToggle").click(function(e){
    e.stopPropagation();
    $("#myDropdown").toggle();
});
$(document).click(function(){ $("#myDropdown").hide(); });

// Search
$("#search").on("keyup", function(){
    let value = $(this).val().toLowerCase();
    $("#data tr").filter(function(){
        $(this).toggle($(this).text().toLowerCase().indexOf(value)>-1);
    });
});

// Validation
$("#aboutForm").validate({
    rules:{
        title:{ required:true, minlength:3 },
        text:{ required:true, minlength:10 }
    }
});

// Flash msg
$(document).ready(function(){
    if($("#msg").text().trim()!=""){
        $("#msg").fadeIn().delay(2000).fadeOut();
    }
});

</script>

</body>
</html>