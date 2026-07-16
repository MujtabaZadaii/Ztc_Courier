<?php
// Start session
session_start();

// Redirect if not coming from verification page
if (!isset($_SESSION['pending_verification']) || !isset($_SESSION['verification_email']) || !isset($_SESSION['pending_user'])) {
    header("Location: register.php");
    exit();
}

// Include database connection
include_once 'connection.php';

// Process OTP verification form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $otp = trim($_POST['otp']);
    $email = $_SESSION['verification_email'];
    
    // For debugging - store the entered OTP
    $_SESSION['debug_entered_otp'] = $otp;
    
    // Validate OTP format
    if (!preg_match("/^\d{6}$/", $otp)) {
        $_SESSION['verification_error'] = "Invalid verification code format. Please enter a 6-digit code.";
        header("Location: verify_otp.php");
        exit();
    }
    
    // Debug: Check what OTPs exist for this email
    $debug_stmt = $conn->prepare("SELECT otp, created_at, expires_at FROM otp_codes WHERE email = ?");
    $debug_stmt->bind_param("s", $email);
    $debug_stmt->execute();
    $debug_result = $debug_stmt->get_result();
    $debug_otps = [];
    $valid_otp_found = false;
    $current_time = date('Y-m-d H:i:s'); // Get current server time
    
    while($row = $debug_result->fetch_assoc()) {
        $debug_otps[] = $row;
        // Check if this OTP matches and is not expired based on PHP time
        if ($row['otp'] === $otp && strtotime($row['expires_at']) > strtotime($current_time)) {
            $valid_otp_found = true;
        }
    }
    $_SESSION['debug_otps'] = $debug_otps;
    $_SESSION['current_server_time'] = $current_time;
    
    // First try the database query approach
    $stmt = $conn->prepare("SELECT * FROM otp_codes WHERE email = ? AND otp = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->bind_param("ss", $email, $otp);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Store the number of rows found for debugging
    $_SESSION['debug_rows_found'] = $result->num_rows;
    
    // Check if OTP exists and is valid (either by database query or PHP validation)
    if ($result->num_rows === 1 || $valid_otp_found) {
        // If we found a row, check expiration in PHP to be sure
        $valid_by_expiration = false;
        
        if ($result->num_rows === 1) {
            $otp_data = $result->fetch_assoc();
            // Double-check expiration using PHP
            $valid_by_expiration = strtotime($otp_data['expires_at']) > strtotime($current_time);
        } else {
            $valid_by_expiration = $valid_otp_found;
        }
        
        if ($valid_by_expiration) {
            // OTP is valid, create the user account
            $userData = $_SESSION['pending_user'];
            
            $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, phone, password, user_type, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("ssssss", 
                $userData['first_name'], 
                $userData['last_name'], 
                $userData['email'], 
                $userData['phone'], 
                $userData['password'],
                $userData['user_type']
            );
            
            if ($stmt->execute()) {
                // Delete all OTPs for this email
                $stmt = $conn->prepare("DELETE FROM otp_codes WHERE email = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                
                // Clear verification session variables
                unset($_SESSION['pending_verification']);
                unset($_SESSION['verification_email']);
                unset($_SESSION['pending_user']);
                unset($_SESSION['debug_otps']);
                unset($_SESSION['debug_entered_otp']);
                unset($_SESSION['debug_rows_found']);
                unset($_SESSION['current_server_time']);
                
                // Set success message
                $_SESSION['verification_success'] = true;
                
                // Redirect to login page
                header("Location: login.php?verified=success");
                exit();
            } else {
                $_SESSION['verification_error'] = "Failed to create account. Please try again.";
            }
        } else {
            // OTP is expired
            $_SESSION['verification_error'] = "Verification code has expired. Please request a new code.";
        }
    } else {
        // Invalid OTP
        $_SESSION['verification_error'] = "Invalid verification code. Please try again or request a new code.";
    }
    
    // Redirect back to verification page
    header("Location: verify_otp.php");
    exit();
}

// Close connection
$conn->close();
?>