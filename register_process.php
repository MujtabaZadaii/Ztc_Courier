<?php
// Start session
session_start();

// Include database connection and email configuration
include_once 'connection.php';
include_once 'email_config.php';

// Process registration form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data and sanitize inputs
    $firstName = htmlspecialchars(trim($_POST['firstName']));
    $lastName = htmlspecialchars(trim($_POST['lastName']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone']));
    $password = trim($_POST['password']); // Plain text password
    $confirmPassword = trim($_POST['confirmPassword']);
    
    // Validate inputs
    $errors = [];
    
    // Validate name
    if (empty($firstName) || empty($lastName)) {
        $errors[] = "First name and last name are required";
    }
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $errors[] = "Email already exists. Please use a different email or login.";
        }
        $stmt->close();
    }
    
    // Validate phone
    if (empty($phone) || !preg_match("/^\d{10,15}$/", preg_replace("/[^0-9]/", "", $phone))) {
        $errors[] = "Invalid phone number";
    }
    
    // Validate password
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long";
    }
    
    // Validate password match
    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match";
    }
    
    // If no errors, proceed with registration
    if (empty($errors)) {
        // Generate OTP
        $otp = sprintf("%06d", mt_rand(100000, 999999));
        $now = new DateTime();
        $expires = (new DateTime())->add(new DateInterval('PT15M')); // OTP expires in 15 minutes
        
        // Store OTP in database
        $stmt = $conn->prepare("INSERT INTO otp_codes (email, otp, created_at, expires_at) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            // Handle prepare error
            $errors[] = "Database error: " . $conn->error;
        } else {
            $created_at = $now->format('Y-m-d H:i:s');
            $expires_at = $expires->format('Y-m-d H:i:s');
            $stmt->bind_param("ssss", $email, $otp, $created_at, $expires_at);
            
            if ($stmt->execute()) {
                // Store user data in session for later use after verification
                $_SESSION['pending_user'] = [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $email,
                    'phone' => $phone,
                    'password' => $password,
                    'user_type' => 'user' // Default user type
                ];
                
                // Set verification flags
                $_SESSION['pending_verification'] = true;
                $_SESSION['verification_email'] = $email;
                
                // Send OTP email
                $fullName = $firstName . ' ' . $lastName;
                if (sendOTPEmail($email, $fullName, $otp)) {
                    // Redirect to verification page
                    header("Location: verify_otp.php");
                    exit();
                } else {
                    $errors[] = "Failed to send verification email. Please try again.";
                    
                    // Delete the OTP if email fails
                    $stmt = $conn->prepare("DELETE FROM otp_codes WHERE email = ?");
                    $stmt->bind_param("s", $email);
                    $stmt->execute();
                }
            } else {
                $errors[] = "Failed to generate verification code. Please try again.";
            }
        }
    }
    
    // If there are errors, store them in session and redirect back to registration page
    if (!empty($errors)) {
        $_SESSION['registration_errors'] = $errors;
        header("Location: register.php");
        exit();
    }
}

// If not a POST request, redirect to registration page
header("Location: register.php");
exit();
?>