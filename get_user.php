<?php
$conn = new mysqli("localhost", "root", "", "perfume_palace");

if(isset($_POST['id'])){
    $id = $_POST['id'];
    $res = $conn->query("SELECT * FROM users WHERE id=$id");
    $u = $res->fetch_assoc();

    if(isset($_POST['edit'])){
        echo json_encode($u);
    } else {
        // View HTML logic
        echo "
        <div style='text-align:center;'>
            <img src='".($u['image']?$u['image']:'default.png')."' style='width:100px; height:100px; border-radius:50%;'><br><br>
            <p><strong>Name:</strong> {$u['name']}</p>
            <p><strong>Email:</strong> {$u['email']}</p>
            <p><strong>City:</strong> {$u['city']}</p>
            <p><strong>Role:</strong> ".ucfirst($u['role'])."</p>
            <p><strong>Status:</strong> ".ucfirst($u['status'])."</p>
        </div>";
    }
}
?>