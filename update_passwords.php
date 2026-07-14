if(isset($_POST['update_password'])){
    $current_pass = $_POST['current_pass'];
    $new_pass = $_POST['new_pass'];
    $confirm_pass = $_POST['confirm_pass'];
    $user_id = $_SESSION['user_id'];

    // 1. ડેટાબેઝમાંથી પાસવર્ડ મેળવો
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($row = $result->fetch_assoc()){
        // 2. જૂનો પાસવર્ડ ચેક કરો
        // જો તમે password_hash વાપરતા હોવ તો: !password_verify($current_pass, $row['password'])
        if($current_pass !== $row['password']){
            $msg = "<div class='alert error'>Current password is incorrect! ❌</div>";
        } elseif($new_pass !== $confirm_pass){
            $msg = "<div class='alert error'>New passwords do not match! ❌</div>";
        } else {
            // 3. નવો પાસવર્ડ અપડેટ કરો
            $upd = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $upd->bind_param("si", $new_pass, $user_id);
            if($upd->execute()){
                $msg = "<div class='alert success'>Password updated successfully! ✅</div>";
            } else {
                $msg = "<div class='alert error'>Something went wrong! ⚠️</div>";
            }
        }
    } else {
        $msg = "<div class='alert error'>User not found! 🔍</div>";
    }
}