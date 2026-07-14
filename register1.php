
<?php
session_start();
include('db.php');

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $dob = $_POST['dob'];
  $city = trim($_POST['city']);
  $address = trim($_POST['address']);
  $password = $_POST['password'];
  $confirmPassword = $_POST['confirmPassword'];

  if ($name == "" || $email == "" || $dob == "" || $city == "" || $address == "" || $password == "") {
      $error = "All fields are required!";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $error = "Invalid email format!";
  } elseif (strlen($password) < 6) {
      $error = "Password must be at least 6 characters!";
  } elseif ($password != $confirmPassword) {
      $error = "Passwords do not match!";
  } else {

      $check = $conn->query("SELECT * FROM users WHERE email='$email'");
      if ($check->num_rows > 0) {
          $error = "Email already registered!";
      } else {

          $hashedPassword = md5($password);

          $query = "INSERT INTO users (name,email,dob,city,address,password)
                    VALUES ('$name','$email','$dob','$city','$address','$hashedPassword')";

          if ($conn->query($query)) {
              $success = "Registration successful!";
          } else {
              $error = "Database error!";
          }
      }
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
:root {
    --dark:#0f172a;
    --card:#1e293b;
    --accent:#06b6d4;
    --text:#e2e8f0;
}

body {
    margin:0;
    font-family:sans-serif;
    background:var(--dark);
    color:var(--text);
}

/* Navbar */
.navbar {
    background:#020617;
    padding:15px;
    display:flex;
    justify-content:space-between;
}

.navbar a {
    color:var(--accent);
    text-decoration:none;
}

/* Form Box */
.register-box {
    max-width:500px;
    margin:40px auto;
    background:var(--card);
    padding:25px;
    border-radius:10px;
}

h3 {
    text-align:center;
    color:var(--accent);
}

/* Input */
input, textarea {
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:5px;
    border:1px solid #334155;
    background:#020617;
    color:white;
}

/* Button */
button {
    width:100%;
    padding:10px;
    background:var(--accent);
    border:none;
    cursor:pointer;
    font-weight:bold;
}

/* Messages */
.success {
    color:#22c55e;
    text-align:center;
}

.error {
    color:#ef4444;
    text-align:center;
}
</style>
</head>

<body>

<div class="navbar">
    <div>Perfume Palace</div>
    <a href="login.php">Login</a>
</div>

<div class="register-box">

<h3>Create Account</h3>

<?php if($success != "") { ?>
<div class="success"><?php echo $success; ?></div>
<?php } ?>

<?php if($error != "") { ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST" id="registerForm">

<input type="text" name="name" placeholder="Full Name">
<input type="text" name="email" placeholder="Email">
<input type="date" name="dob">
<input type="text" name="city" placeholder="City">
<textarea name="address" placeholder="Address"></textarea>
<input type="password" name="password" placeholder="Password">
<input type="password" name="confirmPassword" placeholder="Confirm Password">

<button type="submit">Register</button>

</form>

<p style="text-align:center; margin-top:10px;">
Already have account? <a href="login.php" style="color:var(--accent)">Login</a>
</p>

</div>

<script>
$(document).ready(function(){

    $("#registerForm").submit(function(e){

        let name = $("input[name='name']").val().trim();
        let email = $("input[name='email']").val().trim();
        let password = $("input[name='password']").val();
        let confirm = $("input[name='confirmPassword']").val();

        if(name === "" || email === "" || password === ""){
            alert("All fields are required!");
            e.preventDefault();
            return;
        }

        let pattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
        if(!email.match(pattern)){
            alert("Invalid email!");
            e.preventDefault();
            return;
        }

        if(password.length < 6){
            alert("Password must be at least 6 characters!");
            e.preventDefault();
            return;
        }

        if(password !== confirm){
            alert("Passwords do not match!");
            e.preventDefault();
            return;
        }

    });

});
</script>

</body>
</html>

