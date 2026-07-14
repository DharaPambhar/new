
<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "perfume_palace");

$success = "";
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $city = trim($_POST['city']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if($name=="" || $email=="" || $city=="" || $password==""){
        $error = "All fields required!";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Invalid email!";
    }
    else{

        $check = $conn->query("SELECT * FROM users WHERE email='$email'");
        if($check->num_rows > 0){
            $error = "Email already exists!";
        } else {

            $pass = md5($password);

            $query = "INSERT INTO users (name,email,city,password,role) 
                      VALUES ('$name','$email','$city','$pass','$role')";

            if($conn->query($query)){
                $success = "User added successfully!";
            } else {
                $error = "Error adding user!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add User</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
:root {
    --dark:#0f172a;
    --card:#1e293b;
    --accent:#06b6d4;
    --text:#e2e8f0;
}

body {
    margin:0;
    display:flex;
    background:var(--dark);
    color:var(--text);
    font-family:sans-serif;
}

/* Sidebar */
.sidebar {
    width:220px;
    background:#020617;
    height:100vh;
}

.sidebar h2 {
    text-align:center;
    color:var(--accent);
}

.sidebar a {
    display:block;
    padding:12px;
    color:white;
    text-decoration:none;
}

.sidebar a:hover {
    background:var(--accent);
    color:black;
}

/* Main */
.main {
    flex:1;
    padding:20px;
}

/* Form Box */
.form-box {
    background:var(--card);
    padding:20px;
    border-radius:8px;
    max-width:400px;
}

/* Inputs */
input, select {
    width:100%;
    padding:10px;
    margin-bottom:10px;
    border:none;
    border-radius:5px;
    background:#020617;
    color:white;
}

/* Button */
.btn {
    background:var(--accent);
    border:none;
    padding:10px;
    width:100%;
    cursor:pointer;
}

/* Alerts */
.success {
    background:green;
    padding:10px;
    margin-bottom:10px;
}

.error {
    background:red;
    padding:10px;
    margin-bottom:10px;
}
</style>

</head>

<body>

<div class="sidebar">
    <h2>ADMIN</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="users.php">Users</a>
    <a href="add_user.php">Add User</a>
    <a href="#">Products</a>
    <a href="#">Orders</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="main">

<h2>Add New User</h2>

<div class="form-box">

<?php if($success!=""){ ?>
<div class="success"><?php echo $success; ?></div>
<?php } ?>

<?php if($error!=""){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="text" name="city" placeholder="City" required>

<input type="password" name="password" placeholder="Password" required>

<select name="role">
<option value="user">User</option>
<option value="admin">Admin</option>
</select>

<button type="submit" class="btn">Add User</button>

</form>

</div>

</div>

</body>
</html>

<?php $conn->close(); ?>

