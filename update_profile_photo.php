<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status"=>"error"]);
    exit();
}

$user_id = $_SESSION['user_id'];

// GET OLD IMAGE
$getOld = $conn->prepare("SELECT profile_image FROM users WHERE user_id=?");
$getOld->bind_param("i", $user_id);
$getOld->execute();
$oldData = $getOld->get_result()->fetch_assoc();
$oldImage = $oldData['profile_image'];

$imageName = "";

// UPLOAD IMAGE
if(!empty($_FILES['profile_image']['name'])){

    if(!is_dir("uploads")){
        mkdir("uploads");
    }

    $imageName = time() . "_" . $_FILES['profile_image']['name'];
    $target = "uploads/" . $imageName;

    if(move_uploaded_file($_FILES['profile_image']['tmp_name'], $target)){

        // DELETE OLD
        if(!empty($oldImage) && file_exists("uploads/".$oldImage)){
            unlink("uploads/".$oldImage);
        }

        $stmt = $conn->prepare("UPDATE users SET profile_image=? WHERE user_id=?");
        $stmt->bind_param("si", $imageName, $user_id);

        if($stmt->execute()){
            echo json_encode([
                "status"=>"success",
                "image"=>"uploads/".$imageName
            ]);
        } else {
            echo json_encode(["status"=>"error"]);
        }

    } else {
        echo json_encode(["status"=>"error"]);
    }

} else {
    echo json_encode(["status"=>"error"]);
}
?>