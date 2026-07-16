<?php 
session_start();

// Redirect if not coming from registration
if (!isset($_SESSION['pending_verification']) || !isset($_SESSION['verification_email'])) {
    header("Location: register.php");
    exit();
}

include_once 'header.php';

// Calculate remaining time for resend button
$resendDisabled = false;
$timeRemaining = 0;

if (isset($_SESSION['last_otp_resend_time'])) {
    $currentTime = time();
    $lastResendTime = $_SESSION['last_otp_resend_time'];
    $timeDifference = $currentTime - $lastResendTime;
    
    if ($timeDifference < 60) {
        $resendDisabled = true;
        $timeRemaining = 60 - $timeDifference;
    }
}
?>

<!-- OTP Verification Section -->
<section class="py-5" style="background: var(--gradient-primary); color: white;">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-5" data-aos="fade-up">
                <div class="card border-0 shadow-lg rounded-4">
                    <div class="card-body p-4 p-lg-5">
                        <h2 class="fw-bold mb-4 text-center">Email Verification</h2>
                        
                        <!-- Verification Error Messages -->
                        <?php if(isset($_SESSION['verification_error'])): ?>
                            <div class="alert alert-danger">
                                <?php echo $_SESSION['verification_error']; unset($_SESSION['verification_error']); ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Verification Success Messages -->
                        <?php if(isset($_SESSION['verification_success'])): ?>
                            <div class="alert alert-success">
                                <?php echo $_SESSION['verification_success']; unset($_SESSION['verification_success']); ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Debug Information (only visible during development) -->
                        <?php if(isset($_SESSION['debug_entered_otp']) || isset($_SESSION['debug_otps']) || isset($_SESSION['debug_rows_found'])): ?>
                            <div class="alert alert-info">
                                <h5>Debug Information:</h5>
                                <?php if(isset($_SESSION['debug_entered_otp'])): ?>
                                    <p>Entered OTP: <?php echo $_SESSION['debug_entered_otp']; ?></p>
                                <?php endif; ?>
                                
                                <?php if(isset($_SESSION['debug_rows_found'])): ?>
                                    <p>Rows found in database: <?php echo $_SESSION['debug_rows_found']; ?></p>
                                <?php endif; ?>
                                
                                <?php if(isset($_SESSION['debug_otps']) && is_array($_SESSION['debug_otps'])): ?>
                                    <p>OTPs in database for this email:</p>
                                    <ul>
                                    <?php foreach($_SESSION['debug_otps'] as $otp_data): ?>
                                        <li>
                                            OTP: <?php echo $otp_data['otp']; ?><br>
                                            Created: <?php echo $otp_data['created_at']; ?><br>
                                            Expires: <?php echo $otp_data['expires_at']; ?>
                                        </li>
                                    <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                                
                                <?php if(isset($_SESSION['current_server_time'])): ?>
                                    <p>Current Server Time: <?php echo $_SESSION['current_server_time']; ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <p class="text-center mb-4">We've sent a verification code to <strong><?php echo htmlspecialchars($_SESSION['verification_email']); ?></strong>. Please enter the 6-digit code below:</p>
                        
                        <form id="otpForm" method="post" action="verify_otp_process.php">
                            <div class="form-floating mb-4">
                                <input type="text" class="form-control" id="otp" name="otp" placeholder="Verification Code" required pattern="[0-9]{6}" maxlength="6">
                                <label for="otp">Verification Code</label>
                            </div>
                            
                            <button type="submit" class="btn btn-lg w-100 text-white mb-3" style="background: var(--gradient-primary);">Verify Email</button>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <?php if($resendDisabled): ?>
                                    <button type="button" class="btn btn-link text-muted" disabled id="resendButton">Resend Code (<?php echo $timeRemaining; ?>s)</button>
                                    <script>
                                        // Countdown timer for resend button
                                        var timeRemaining = <?php echo $timeRemaining; ?>;
                                        var resendButton = document.getElementById('resendButton');
                                        
                                        var countdownInterval = setInterval(function() {
                                            timeRemaining--;
                                            resendButton.innerHTML = 'Resend Code (' + timeRemaining + 's)';
                                            
                                            if (timeRemaining <= 0) {
                                                clearInterval(countdownInterval);
                                                resendButton.innerHTML = 'Resend Code';
                                                resendButton.disabled = false;
                                                resendButton.classList.remove('text-muted');
                                                resendButton.classList.add('text-primary');
                                                resendButton.onclick = function() {
                                                    window.location.href = 'resend_otp.php';
                                                };
                                            }
                                        }, 1000);
                                    </script>
                                <?php else: ?>
                                    <a href="resend_otp.php" class="text-primary">Resend Code</a>
                                <?php endif; ?>
                                <p class="text-muted mb-0 small">Code expires in 15 minutes</p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Add client-side validation for OTP input (numbers only)
document.getElementById('otp').addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9]/g, '');
});
</script>

<?php include_once 'footer.php'; ?>