<?php
session_start();

include_once 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $rememberMe = isset($_POST['rememberMe']) ? true : false;
    
    if (empty($email) || empty($password)) {
        $_SESSION['login_error'] = "Email and password are required";
        header("Location: login.php");
        exit();
    }
    
    $isLoggedIn = false;
    $userType = '';
    $userId = 0;
    $userName = '';
    
    // Check admin table
    $sql = "SELECT id, username, email, password FROM admin WHERE email = '$email'";
    $result = $conn->query($sql);
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if ($password == $user['password']) {
            $isLoggedIn = true;
            $userType = 'admin';
            $userId = $user['id'];
            $userName = $user['username'];
        }
    }
    
    // Check agents table if not admin
    if (!$isLoggedIn) {
        $sql = "SELECT agents.id as agent_id, agents.branch_id, agents.status, users.id as user_id, 
                users.first_name, users.last_name, users.email, users.password 
                FROM agents 
                INNER JOIN users ON agents.user_id = users.id 
                WHERE users.email = '$email'";
        $result = $conn->query($sql);
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if ($password == $user['password']) {
                // Check if agent is active
                if ($user['status'] == 'active') {
                    $isLoggedIn = true;
                    $userType = 'agent';
                    $userId = $user['user_id'];
                    $agentId = $user['agent_id'];
                    $branchId = $user['branch_id'];
                    $userName = $user['first_name'] . ' ' . $user['last_name'];
                } else {
                    $_SESSION['login_error'] = "Your account is inactive. Please contact the administrator.";
                    header("Location: login.php");
                    exit();
                }
            }
        }
    }
    
    // Check regular users table if not admin or agent
    if (!$isLoggedIn) {
        $sql = "SELECT id, first_name, last_name, email, password FROM users 
                WHERE email = '$email' AND NOT EXISTS 
                (SELECT 1 FROM agents WHERE agents.user_id = users.id)";
        $result = $conn->query($sql);
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if ($password == $user['password']) {
                $isLoggedIn = true;
                $userType = 'user';
                $userId = $user['id'];
                $userName = $user['first_name'] . ' ' . $user['last_name'];
            }
        }
    }
    
    // If login successful
    if ($isLoggedIn) {
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_name'] = $userName;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_type'] = $userType;
        $_SESSION['logged_in'] = true;
        
        // Set agent-specific session variables
        if ($userType == 'agent') {
            $_SESSION['agent_id'] = $agentId;
            $_SESSION['branch_id'] = $branchId;
        }
        
        // Handle remember me
        if ($rememberMe) {
            $token = bin2hex(random_bytes(32));
            $expires = time() + (30 * 24 * 60 * 60); // 30 days
            
            // Store token in database
            if ($userType == 'admin') {
                $sql = "INSERT INTO remember_tokens (admin_id, token, expires) 
                        VALUES ($userId, '$token', FROM_UNIXTIME($expires))";
            } else if ($userType == 'agent') {
                $sql = "INSERT INTO remember_tokens (agent_id, token, expires) 
                        VALUES ($agentId, '$token', FROM_UNIXTIME($expires))";
            }
            $conn->query($sql);
            
            // Set cookie
            setcookie('remember_token', $token, $expires, '/', '', false, true);
        }
        
        // Redirect based on user type
        if ($userType == 'admin') {
            header("Location: admin/dashboard.php");
        } else if ($userType == 'agent') {
            header("Location: agent/dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        $_SESSION['login_error'] = "Invalid email or password";
        header("Location: login.php");
        exit();
    }
}

// Close connection
$conn->close();
?>