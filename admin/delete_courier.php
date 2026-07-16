<?php
require_once 'includes/config.php';
require_once '../email_functions.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Check if courier ID is provided
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $courier_id = $_GET['id'];
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // First get courier details before deletion for email notification
        $stmt = $conn->prepare("SELECT tracking_id, sender_name, sender_email, receiver_name, receiver_email FROM couriers WHERE id = ?");
        $stmt->bind_param("i", $courier_id);
        $stmt->execute();
        $courier_result = $stmt->get_result();
        
        if ($courier_result->num_rows === 0) {
            throw new Exception("Courier not found");
        }
        
        $courier_data = $courier_result->fetch_assoc();
        $tracking_id = $courier_data['tracking_id'];
        $sender_name = $courier_data['sender_name'];
        $sender_email = $courier_data['sender_email'];
        $receiver_name = $courier_data['receiver_name'];
        $receiver_email = $courier_data['receiver_email'];
        
        // Get admin name for the cancellation notice
        $admin_name = $_SESSION['user_name'];
        
        // Delete from courier_history first (due to foreign key constraints)
        $stmt = $conn->prepare("DELETE FROM courier_history WHERE courier_id = ?");
        $stmt->bind_param("i", $courier_id);
        $stmt->execute();
        
        // Then delete the courier
        $stmt = $conn->prepare("DELETE FROM couriers WHERE id = ?");
        $stmt->bind_param("i", $courier_id);
        $stmt->execute();
        
        // Commit transaction
        $conn->commit();
        
        // Send cancellation emails to both sender and receiver
        $sender_email_sent = sendCourierCancellationEmail(
            $sender_email, 
            $sender_name, 
            $tracking_id, 
            'sender', 
            'Admin: ' . $admin_name,
            'Courier cancelled by administrator'
        );
        
        $receiver_email_sent = sendCourierCancellationEmail(
            $receiver_email, 
            $receiver_name, 
            $tracking_id, 
            'receiver', 
            'Admin: ' . $admin_name,
            'Courier cancelled by administrator'
        );
        
        // Set success message with email status
        $email_status = '';
        if ($sender_email_sent && $receiver_email_sent) {
            $email_status = ' Cancellation notifications sent to both sender and receiver.';
        } elseif ($sender_email_sent || $receiver_email_sent) {
            $email_status = ' Cancellation notification sent partially (some emails may have failed).';
        } else {
            $email_status = ' Courier deleted but email notifications failed to send.';
        }
        
        $_SESSION['success_message'] = "Courier deleted successfully." . $email_status;
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        $_SESSION['error_message'] = "Error deleting courier: " . $e->getMessage();
    }
} else {
    $_SESSION['error_message'] = "No courier ID provided";
}

// Redirect back to dashboard
header("Location: dashboard.php");
exit();
?>