<div class="modal fade" id="forgotPasswordModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">
      <div class="modal-header border-0">
        <h5 class="modal-title">Reset Password</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        
        <div id="otpStep1">
          <p class="small text-secondary">Enter registered email to receive OTP.</p>
          <input type="email" id="f_email" class="form-control mb-3" placeholder="email@example.com">
          <button type="button" class="btn btn-login w-100" onclick="handleSendOTP()">Send OTP</button>
        </div>

        <div id="otpStep2" style="display:none;">
          <p class="small text-success">OTP sent to your email! Valid for 2 mins.</p>
          <input type="text" id="otp_val" class="form-control mb-2" placeholder="Enter 6-digit OTP" maxlength="6">
          <div class="text-end mb-3">
            <small id="timerDisplay" class="text-warning fw-bold">Expires in: 02:00</small>
            <button id="resendBtn" class="btn btn-link btn-sm d-none" onclick="handleSendOTP()">Resend OTP</button>
          </div>
          <button type="button" class="btn btn-login w-100" onclick="handleVerifyOTP()">Verify OTP</button>
        </div>

        <div id="otpStep3" style="display:none;">
    <p class="small text-secondary">Enter your new password below.</p>
    <input type="password" id="new_pass" class="form-control mb-2" placeholder="New Password">
    <input type="password" id="confirm_pass" class="form-control mb-3" placeholder="Confirm Password">
    <button type="button" class="btn btn-login w-100" onclick="handleUpdatePassword()">Update Password</button>
</div>
      </div>
    </div>
  </div>
</div>

<script>
let timeLeft;
let timerId;

function startTimer() {
    timeLeft = 120;
    $("#resendBtn").addClass("d-none");
    $("#timerDisplay").removeClass("d-none");
    
    clearInterval(timerId);
    timerId = setInterval(() => {
        timeLeft--;
        let m = Math.floor(timeLeft / 60);
        let s = timeLeft % 60;
        $("#timerDisplay").text(`Expires in: ${m}:${s < 10 ? '0' : ''}${s}`);
        
        if (timeLeft <= 0) {
            clearInterval(timerId);
            $("#timerDisplay").addClass("d-none");
            $("#resendBtn").removeClass("d-none");
        }
    }, 1000);
}

function handleSendOTP() {
    let email = $("#f_email").val();
    if(email == "") { alert("Enter email!"); return; }

    $.post("send_otp.php", { email: email }, function(data) {
        if(data == "success") {
            $("#otpStep1").hide();
            $("#otpStep2").fadeIn();
            startTimer();
        } else if(data == "not_found") {
            alert("Email not registered!");
        } else {
            alert(data);
        }
    });
}

function handleVerifyOTP() {
    let otp = $("#otp_val").val();
    if(otp == "") { alert("Enter OTP!"); return; }

    $.post("verify_otp.php", { otp: otp }, function(data) {
        if(data.trim() == "success") {
            alert("OTP Verified! Please set your new password.");
            $("#otpStep2").hide(); // Step 2 છુપાવો
            $("#otpStep3").fadeIn(); // Step 3 બતાવો
            clearInterval(timerId); // ટાઈમર બંધ કરી દો
        } else {
            alert("Invalid or Expired OTP!");
        }
    });
}

function handleUpdatePassword() {
    let password = $("#new_pass").val();
    let confirm = $("#confirm_pass").val();
    let email = $("#f_email").val(); // ઈમેઈલ અગાઉથી લીધેલો છે

    if(password == "" || confirm == "") { alert("Fill all fields!"); return; }
    if(password !== confirm) { alert("Passwords do not match!"); return; }

    $.post("update_password.php", { email: email, password: password }, function(data) {
        if(data.trim() == "success") {
            alert("Password updated successfully! You can now login.");
            location.reload(); // પેજ રિફ્રેશ કરો અથવા લોગિન પેજ પર મોકલો
        } else {
            alert("Error: " + data);
        }
    });
}
</script>

