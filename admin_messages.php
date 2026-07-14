<?php
// ૧. ડેટાબેઝ કનેક્શન
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "perfume_palace";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ૨. મેસેજ ડિલીટ કરવાની પ્રોસેસ
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM contact_messages WHERE id = $id");
    header("Location: admin_contact.php?status=deleted");
    exit();
}

// ૩. મેસેજ ફેચ કરો
$sql = "SELECT * FROM contact_messages ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Contact Messages</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --sidebar-color: #0a192f;
            --electric-blue: #0077ff;
            --bg-light: #f4f7fe;
        }

        body { background-color: var(--bg-light); font-family: 'Inter', sans-serif; overflow-x: hidden; }

        /* SIDEBAR STYLE */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: var(--sidebar-color);
            position: fixed;
            transition: 0.3s;
            z-index: 1000;
        }
        .sidebar-header { padding: 20px; text-align: center; color: white; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .nav-link { color: #a8b2d1; padding: 15px 25px; transition: 0.3s; display: flex; align-items: center; text-decoration: none; }
        .nav-link i { margin-right: 15px; font-size: 1.1rem; }
        .nav-link:hover, .nav-link.active { background: rgba(0, 119, 255, 0.1); color: var(--electric-blue); border-left: 4px solid var(--electric-blue); }

        /* MAIN CONTENT AREA */
        .main-content { margin-left: 260px; padding: 20px; transition: 0.3s; }

        /* TOP NAVBAR / HEADER */
        .top-navbar {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .user-profile { display: flex; align-items: center; gap: 10px; cursor: pointer; }
        .user-img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid var(--electric-blue); }

        /* TABLE CARD STYLE */
        .table-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: none;
        }
        .table thead { background: #f8f9fa; border-radius: 10px; }
        .table th { border: none; padding: 15px; color: #64748b; font-weight: 600; text-transform: uppercase; font-size: 0.8rem; }
        .table td { padding: 15px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; color: #1e293b; }

        .action-btn { width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; transition: 0.3s; border: none; }
        .btn-delete { background: #fff1f1; color: #ef4444; }
        .btn-delete:hover { background: #ef4444; color: white; }

        @media (max-width: 992px) {
            .sidebar { margin-left: -260px; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <h4>Perfume Palace</h4>
    </div>
    <div class="mt-4">
        <a href="admin_dashboard.php" class="nav-link"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="admin_products.php" class="nav-link"><i class="fa-solid fa-box"></i> Products</a>
        <a href="admin_orders.php" class="nav-link"><i class="fa-solid fa-cart-shopping"></i> Orders</a>
        <a href="admin_contact.php" class="nav-link active"><i class="fa-solid fa-envelope"></i> Messages</a>
        <a href="logout.php" class="nav-link mt-5 text-danger"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
</div>

<div class="main-content">
    
    <div class="top-navbar">
        <h5 class="m-0 fw-bold">Customer Messages</h5>
        <div class="user-profile">
            <div class="text-end d-none d-md-block">
                <p class="m-0 fw-bold" style="font-size: 0.9rem;">Admin Account</p>
                <small class="text-muted">Administrator</small>
            </div>
            <img src="https://ui-avatars.com/api/?name=Admin&background=0077ff&color=fff" class="user-img" alt="Profile">
        </div>
    </div>

    <div class="container-fluid">
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="m-0 fw-bold text-navy">Inquiry List</h5>
                <?php if(isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
                    <span class="badge bg-danger p-2 px-3">Message Deleted!</span>
                <?php endif; ?>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold">#<?= $row['id']; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="p-2 bg-light rounded-circle me-2 text-primary" style="width: 35px; height:35px; display:flex; align-items:center; justify-content:center;">
                                            <i class="fa-solid fa-user"></i>
                                        </div>
                                        <?= htmlspecialchars($row['name']); ?>
                                    </div>
                                </td>
                                <td><a href="mailto:<?= $row['email']; ?>" class="text-decoration-none text-primary"><?= htmlspecialchars($row['email']); ?></a></td>
                                <td>
                                    <p class="m-0 text-muted" style="max-width: 250px; font-size: 0.9rem;">
                                        <?= nl2br(htmlspecialchars($row['message'])); ?>
                                    </p>
                                </td>
                                <td class="text-muted" style="font-size: 0.85rem;">
                                    <i class="fa-regular fa-calendar-days me-1"></i> Recently
                                </td>
                                <td class="text-center">
                                    <a href="admin_contact.php?delete_id=<?= $row['id']; ?>" 
                                       class="action-btn btn-delete" 
                                       onclick="return confirm('Do you want to delete this inquiry?')">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="opacity-25 mb-3" alt="">
                                    <p class="text-muted">No messages received yet.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>