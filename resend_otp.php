<?php
// Start session
session_start();

// Redirect if not coming from verification page
if (!isset($_SESSION['pending_verification']) || !isset($_SESSION['verification_email'])) {
    header("Location: register.php");
    exit();
}

// Include database connection and email configuration
include_once 'connection.php';
include_once 'email_config.php';

$email = $_SESSION['verification_email'];

// Check if last resend time is set and if 60 seconds have passed
$canResend = true;
$timeRemaining = 0;

if (isset($_SESSION['last_otp_resend_time'])) {
    $currentTime = time();
    $lastResendTime = $_SESSION['last_otp_resend_time'];
    $timeDifference = $currentTime - $lastResendTime;
    
    if ($timeDifference < 60) {
        $canResend = false;
        $timeRemaining = 60 - $timeDifference;
        $_SESSION['verification_error'] = "Please wait {$timeRemaining} seconds before requesting a new code.";
        header("Location: verify_otp.php");
        exit();
    }
}

// If we can resend, proceed with OTP generation and sending
if ($canResend) {
    // Get user details from pending_user session variable
    if (isset($_SESSION['pending_user'])) {
        $userData = $_SESSION['pending_user'];
        $fullName = $userData['first_name'] . ' ' . $userData['last_name'];
        
        // Generate new OTP
        $otp = sprintf("%06d", mt_rand(100000, 999999));
        $now = new DateTime();
        $expires = (new DateTime())->add(new DateInterval('PT15M')); // OTP expires in 15 minutes
        
        // Delete any existing OTPs for this email
        $stmt = $conn->prepare("DELETE FROM otp_codes WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        
        // Store new OTP in database
        $stmt = $conn->prepare("INSERT INTO otp_codes (email, otp, created_at, expires_at) VALUES (?, ?, ?, ?)");
        $created_at = $now->format('Y-m-d H:i:s');
        $expires_at = $expires->format('Y-m-d H:i:s');
        $stmt->bind_param("ssss", $email, $otp, $created_at, $expires_at);
        
        if ($stmt->execute()) {
            // For debugging - store the generated OTP
            $_SESSION['debug_generated_otp'] = $otp;
            
            // Update last resend time
            $_SESSION['last_otp_resend_time'] = time();
            
            // Send OTP email
            if (sendOTPEmail($email, $fullName, $otp)) {
                $_SESSION['verification_success'] = "A new verification code has been sent to your email.";
            } else {
                $_SESSION['verification_error'] = "Failed to send verification email. Please try again.";
            }
        } else {
            $_SESSION['verification_error'] = "Failed to generate new verification code. Please try again.";
        }
    } else {
        $_SESSION['verification_error'] = "User information not found. Please register again.";
    }
}

// Redirect back to verification page
header("Location: verify_otp.php");
exit();

// Close connection
$conn->close();
?>