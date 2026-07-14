<?php
session_start();
include_once 'db_config.php';

// ભૂલો જોવા માટે (Debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// ૧. લોગિન ચેક
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Login required"]);
    exit();
}

$user_id = $_SESSION['user_id'];

// ૨. ડેટા મેળવો
$current = $_POST['current_password'] ?? '';
$new = $_POST['new_password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

// ૩. વેલિડેશન
if (empty($current) || empty($new) || empty($confirm)) {
    echo json_encode(["status" => "error", "message" => "All fields required"]);
    exit();
}

if ($new !== $confirm) {
    echo json_encode(["status" => "error", "message" => "New passwords do not match"]);
    exit();
}

// ૪. જૂનો પાસવર્ડ ચેક કરો
// અહિયાં મેં user_id ની જગ્યાએ id કર્યું છે (તમારા ટેબલ મુજબ)
$stmt = $con->prepare("SELECT password FROM users WHERE id = ?");

if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Prepare failed: " . $con->error]);
    exit();
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo json_encode(["status" => "error", "message" => "User not found in database"]);
    exit();
}

// ૫. પાસવર્ડ વેરિફિકેશન
// જો તમે રજીસ્ટ્રેશન વખતે password_hash વાપર્યું હોય તો જ આ ચાલશે
if (!password_verify($current, $user['password'])) {
    // જો તમે સાદો પાસવર્ડ સેવ કર્યો હોય (Hashing વગર), તો નીચેની લાઈન વાપરવી:
    // if ($current !== $user['password']) { ... }
    echo json_encode(["status" => "error", "message" => "Current password is wrong"]);
    exit();
}

// ૬. નવો પાસવર્ડ અપડેટ કરો
$new_hash = password_hash($new, PASSWORD_DEFAULT);
$update = $con->prepare("UPDATE users SET password = ? WHERE id = ?");

if (!$update) {
    echo json_encode(["status" => "error", "message" => "Update prepare failed: " . $con->error]);
    exit();
}

$update->bind_param("si", $new_hash, $user_id);

if ($update->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Update execution failed"]);
}

$stmt->close();
if(isset($update)) $update->close();
$con->close();