<?php
$conn = new mysqli("localhost", "root", "", "perfume_palace");

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM products WHERE id=$id");
    header("Location: admin_products.php");
}

// STATUS TOGGLE
if (isset($_GET['status'])) {
    $id = $_GET['status'];
    $res = $conn->query("SELECT status FROM products WHERE id=$id");
    $row = $res->fetch_assoc();

    $newStatus = ($row['status'] == 'Active') ? 'Inactive' : 'Active';

    $conn->query("UPDATE products SET status='$newStatus' WHERE id=$id");
    header("Location: admin_products.php");
}

$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
:root {
    --sidebar-bg:#020617;
    --main-bg:#0b0f1a;
    --card-bg:#111827;
    --accent:#06b6d4;
    --border:#1e293b;
}

body {
    background:var(--main-bg);
    color:white;
    margin:0;
}

/* SIDEBAR */
.sidebar {
    width:250px;
    height:100vh;
    position:fixed;
    background:var(--sidebar-bg);
    border-right:1px solid var(--border);
}

.sidebar h2 {
    text-align:center;
    color:var(--accent);
    padding:25px;
}

.sidebar a {
    display:block;
    padding:15px 25px;
    color:#94a3b8;
    text-decoration:none;
}

.sidebar a:hover,
.sidebar a.active {
    background:var(--accent);
    color:black;
}

/* HEADER */
.header {
    margin-left:250px;
    padding:15px 30px;
    background:var(--sidebar-bg);
    border-bottom:1px solid var(--border);
    display:flex;
    justify-content:space-between;
}

/* MAIN */
.main {
    margin-left:250px;
    padding:30px;
}

.table-box {
    background:var(--card-bg);
    padding:20px;
    border-radius:10px;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>ADMIN</h2>

    <a href="#" class="active"><i class="bi bi-box"></i> Products</a>
    <a href="#"><i class="bi bi-cart"></i> Orders</a>
    <a href="#"><i class="bi bi-people"></i> Users</a>
    <a href="#"><i class="bi bi-box-arrow-left"></i> Logout</a>
</div>

<!-- HEADER -->
<div class="header">
    <h4>Product Management</h4>
    <div>
        <span class="text-info fw-bold">Admin</span>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main">

<div class="table-box">

<table class="table table-dark table-hover">
<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = $products->fetch_assoc()): ?>
<tr>
<td>#<?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td class="text-info">₹<?= $row['price'] ?></td>

<td>
<a href="?status=<?= $row['id'] ?>" 
   class="btn btn-sm <?= $row['status']=='Active'?'btn-success':'btn-secondary' ?>">
   <?= $row['status'] ?>
</a>
</td>

<td>
<button class="btn btn-info btn-sm viewBtn" data-id="<?= $row['id'] ?>">View</button>

<button class="btn btn-warning btn-sm editBtn" data-id="<?= $row['id'] ?>">Edit</button>

<a href="?delete=<?= $row['id'] ?>" 
   onclick="return confirm('Delete?')" 
   class="btn btn-danger btn-sm">Delete</a>
</td>

</tr>
<?php endwhile; ?>

</table>

</div>
</div>

<!-- VIEW MODAL -->
<div class="modal fade" id="viewModal">
<div class="modal-dialog">
<div class="modal-content p-3" id="viewContent"></div>
</div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal">
<div class="modal-dialog">
<div class="modal-content p-3" id="editContent"></div>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

<script>
// VIEW
$('.viewBtn').click(function(){
    let id = $(this).data('id');
    $('#viewModal').modal('show');
    $('#viewContent').load('view_product.php?id=' + id);
});

// EDIT
$('.editBtn').click(function(){
    let id = $(this).data('id');

    $('#editModal').modal('show');

    $('#editContent').load('edit_product.php?id=' + id, function(){

        $('#editForm').validate({
            rules:{
                name:"required",
                price:"required",
                stock:"required"
            },

            submitHandler:function(form){

                let data = new FormData(form);

                $.ajax({
                    url:"update_product.php",
                    type:"POST",
                    data:data,
                    processData:false,
                    contentType:false,
                    success:function(){
                        alert("Updated ✅");
                        location.reload();
                    }
                });

                return false;
            }
        });

    });
});
</script>

</body>
</html>