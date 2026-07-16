<?php
require_once 'includes/config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Get admin data
$admin_id = $_SESSION['user_id'];
$query = "SELECT * FROM admin WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

// Process form submission
$success_message = "";
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate inputs
    $valid = true;
    
    // Check if email is valid
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format";
        $valid = false;
    }
    
    // Check if username is not empty
    if (empty($username)) {
        $error_message = "Username cannot be empty";
        $valid = false;
    }
    
    // If changing password
    if (!empty($new_password)) {
        // Verify current password
        if ($current_password !== $admin['password']) {
            $error_message = "Current password is incorrect";
            $valid = false;
        }
        
        // Check if new password and confirm password match
        if ($new_password !== $confirm_password) {
            $error_message = "New password and confirm password do not match";
            $valid = false;
        }
        
        // Check if new password is at least 6 characters
        if (strlen($new_password) < 6) {
            $error_message = "New password must be at least 6 characters";
            $valid = false;
        }
    }
    
    // If all validations pass
    if ($valid) {
        // Update admin data
        if (!empty($new_password)) {
            // Update with new password
            $update_query = "UPDATE admin SET username = ?, email = ?, password = ? WHERE id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("sssi", $username, $email, $new_password, $admin_id);
        } else {
            // Update without changing password
            $update_query = "UPDATE admin SET username = ?, email = ? WHERE id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("ssi", $username, $email, $admin_id);
        }
        
        if ($stmt->execute()) {
            // Update session variables
            $_SESSION['user_name'] = $username;
            $_SESSION['user_email'] = $email;
            
            // Refresh admin data
            $query = "SELECT * FROM admin WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $admin_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $admin = $result->fetch_assoc();
            
            $success_message = "Profile updated successfully";
        } else {
            $error_message = "Error updating profile: " . $conn->error;
        }
    }
}

include 'includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>Admin Profile</h6>
                </div>
                <div class="card-body px-4 pt-0 pb-2">
                    <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $success_message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="post" action="" class="mt-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="username" class="form-control-label">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" value="<?php echo $admin['username']; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email" class="form-control-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo $admin['email']; ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <h6 class="mt-4 mb-3">Change Password (leave blank to keep current password)</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="current_password" class="form-control-label">Current Password</label>
                                    <input type="password" class="form-control" id="current_password" name="current_password">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="new_password" class="form-control-label">New Password</label>
                                    <input type="password" class="form-control" id="new_password" name="new_password">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="confirm_password" class="form-control-label">Confirm New Password</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-primary">Update Profile</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>