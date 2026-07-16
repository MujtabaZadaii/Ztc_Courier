<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
require_once 'db_connect.php';

// Helper functions
function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function sanitize($input) {
    global $conn;
    return htmlspecialchars(trim($conn->real_escape_string($input)));
}

function uploadFile($file, $directory) {
    // File upload logic here
    return false; // Replace with actual implementation if needed
}
?>