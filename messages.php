<?php
session_start();

// 1. Session Check: Must be admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}

// 2. Database Connection
$conn = new mysqli("localhost", "root", "", "perfume_palace");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 3. Pagination Logic
$limit = 10; 
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch messages (Newest first)
$messages = $conn->query("SELECT * FROM contact_messages ORDER BY id DESC LIMIT $limit OFFSET $offset");

// Get total for pagination
$total_res = $conn->query("SELECT COUNT(*) AS total FROM contact_messages");
$total_data = $total_res->fetch_assoc();
$total_pages = ceil($total_data['total'] / $limit);
?>

<!DOCTYPE html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <title>Messages Management | Admin</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --dark:#0f172a; --card:#1e293b; --accent:#06b6d4; --text:#e2e8f0; --danger:#ef4444; --success:#22c55e; }
        body { margin:0; display:flex; background:var(--dark); color:var(--text); font-family: 'Segoe UI', sans-serif; }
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
        .sidebar { width:220px; background:#020617; height:100vh; position: fixed; border-right: 1px solid #1e293b; }
        .sidebar h2 { text-align:center; color:var(--accent); padding: 20px 0; letter-spacing: 2px; }
        .sidebar a { display:block; padding:15px 25px; color:#94a3b8; text-decoration:none; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background:var(--accent); color:black; font-weight: bold; }

        /* MAIN */
        .main { flex:1; padding:30px; margin-left: 220px; }
        .header { display:flex; justify-content:space-between; align-items: center; margin-bottom: 30px; }
        
        /* PROFILE DROPDOWN */
        .profile-container { position: relative; cursor: pointer; }
        .profile { display:flex; align-items:center; gap:12px; padding: 8px 15px; background: #1e293b; border-radius: 8px; border: 1px solid #334155; }
        .profile img { width:40px; height:40px; border-radius:50%; border:2px solid var(--accent); object-fit: cover; }
        .dropdown-menu { display: none; position: absolute; right: 0; top: 60px; background: #1e293b; min-width: 180px; box-shadow: 0px 10px 20px rgba(0,0,0,0.5); border-radius: 8px; z-index: 1000; border: 1px solid #334155; overflow: hidden; }
        .dropdown-menu a { color: white; padding: 12px 16px; text-decoration: none; display: block; }
        .dropdown-menu a:hover { background: var(--accent); color: black; }

        /* TABLE */
        .table-box { background:var(--card); padding:20px; border-radius:12px; box-shadow: 0 4px 6px rgba(0,0,0,0.2); }
        table { width:100%; border-collapse:collapse; }
        th { background:var(--accent); color:black; padding:15px; text-align:left; }
        td { padding:15px; text-align:left; border-bottom: 1px solid #334155; }

        .unread { border-left: 4px solid var(--accent); background: rgba(6, 182, 212, 0.05); font-weight: bold; }
        .btn { padding:8px 15px; border:none; border-radius:6px; cursor:pointer; font-weight:bold; transition: 0.2s; font-size: 13px; }
        .btn-view { background:var(--success); color:white; }
        .btn-delete { background: var(--danger); color:white; }

        /* MODAL */
        .modal { display:none; position:fixed; width:100%; height:100%; background:rgba(0,0,0,0.85); z-index:2000; top:0; left:0; backdrop-filter: blur(5px); align-items: center; justify-content: center; }
        .modal-content { background:#1e293b; padding:30px; width:450px; border-radius:15px; border:1px solid var(--accent); color: white; }
        
        #msgBox { position:fixed; top:20px; right:20px; padding:15px 25px; border-radius:8px; display:none; z-index:9999; font-weight:bold; background: var(--success); color: white; }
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
        <a href="orders.php">
            <i class="fas fa-shopping-cart"></i> Orders
        </a> -->
        <!-- <a href="offers.php">
            <i class="fas fa-tag"></i> Offers
        </a> -->
        <!-- <a href="messages.php" class="active">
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
            <h2 style="margin:0;">User Inquiries</h2>
            <small style="color:#94a3b8;">Manage contact form messages</small>
        </div>
        <div class="profile-container" id="profileToggle">
            <div class="profile">
                <div style="text-align: right;">
                    <small style="color:#94a3b8;">Welcome,</small><br>
                    <b><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></b>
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
    <div style="margin-bottom:15px; display:flex; justify-content:space-between;">
    <input type="text" id="searchInput" placeholder="Search by name, email, subject..." 
    style="padding:10px; width:300px; border-radius:6px; border:1px solid #334155; background:#020617; color:white;">
</div>
    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if($messages->num_rows > 0): ?>
                    <?php while($row = $messages->fetch_assoc()): 
                        $m_status = $row['status'] ?? 'Unread';
                        $unread_class = ($m_status == 'Unread') ? 'unread' : '';
                    ?>
                    <tr id="msg_<?= $row['id'] ?>" class="<?= $unread_class ?>">
                        <td><?= $row['id'] ?></td>
                        <td><b><?= htmlspecialchars($row['name']) ?></b></td>
                        <td><small style="color:#94a3b8;"><?= htmlspecialchars($row['email']) ?></small></td>
                        <td>
                            <span id="stat_text_<?= $row['id'] ?>" style="color: <?= ($m_status == 'Unread') ? 'var(--accent)' : '#94a3b8' ?>;">
                                <?= $m_status ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-view" onclick='viewMessage(<?= json_encode($row) ?>)'>Read</button>
                            <button class="btn btn-delete" onclick="deleteMessage(<?= $row['id'] ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align:center;">No messages found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="viewModal" class="modal">
    <div class="modal-content">
        <h3 style="color:var(--accent);">Message Detail</h3>
        <hr style="border:0; border-top:1px solid #334155; margin-bottom:15px;">
        <div id="viewBody" style="line-height: 1.6;"></div>
        <br>
        <button class="btn btn-view" style="width:100%" onclick="$('#viewModal').fadeOut(200)">Close</button>
    </div>
</div>

<script>
$(document).ready(function(){
    $("#profileToggle").click(function(e){ e.stopPropagation(); $("#myDropdown").fadeToggle(200); });
    $(document).click(function(){ $("#myDropdown").fadeOut(200); });
});

function showMsg(m) {
    $("#msgBox").text(m).fadeIn();
    setTimeout(() => $("#msgBox").fadeOut(), 2000);
}

function viewMessage(m) {
    let html = `
        <p><b>From:</b> ${m.name}</p>
        <p><b>Email:</b> ${m.email}</p>
        <p><b>Subject:</b> ${m.subject || 'N/A'}</p>
        <hr style="border-top:1px solid #334155;">
        <div style="background:#020617; padding:15px; border-radius:8px; border:1px solid #334155; max-height:200px; overflow-y:auto;">
            ${m.message}
        </div>
    `;
    $("#viewBody").html(html);
    $("#viewModal").css('display','flex').hide().fadeIn(200);

    if(m.status === 'Unread') {
        $.post("message_actions.php", { action: 'mark_read', id: m.id }, function() {
            $(`#msg_${m.id}`).removeClass('unread');
            $(`#stat_text_${m.id}`).text('Read').css('color', '#94a3b8');
            m.status = 'Read'; 
        });
    }
}

function deleteMessage(id) {
    if(confirm("Delete this message?")){
        $.post("message_actions.php", {action: 'delete_msg', id: id}, function(){
            showMsg("Message Deleted");
            $("#msg_"+id).fadeOut();
        });
    }
}
$("#searchInput").on("keyup", function(){
    let search = $(this).val();

    $.ajax({
        url: "message_actions.php",
        method: "POST",
        data: { action: "search", search: search },
        success: function(data){
            $("tbody").html(data);
        }
    });
});
</script>
<?php include_once'pagination.php' ; ?>
</body>
</html>