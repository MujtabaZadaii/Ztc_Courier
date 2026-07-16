<?php
// Include PHPMailer configuration
require_once 'email_config.php';

/**
 * Send courier notification email
 * 
 * @param string $email Recipient email
 * @param string $name Recipient name
 * @param string $tracking_id Courier tracking ID
 * @param string $status Courier status
 * @param string $recipient_type 'sender' or 'receiver'
 * @return bool Success or failure
 */
function sendCourierNotification($email, $name, $tracking_id, $status, $recipient_type) {
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    try {
        // Server settings
        $mail->SMTPDebug  = 0;                              // Enable verbose debug output (0 for no output, 2 for verbose)
        $mail->isSMTP();                                    // Send using SMTP
        $mail->Host       = 'smtp.gmail.com';               // Set the SMTP server to send through
        $mail->SMTPAuth   = true;                           // Enable SMTP authentication
        $mail->Username   = SMTP_USERNAME;         // SMTP username
        $mail->Password   = SMTP_PASSWORD;          // SMTP password (use App Password)
        $mail->SMTPSecure = SMTP_SECURE; // Enable TLS encryption
        $mail->Port       = SMTP_PORT;                            // TCP port to connect to
        
        // Recipients
        $mail->setFrom(SENDER_EMAIL, SENDER_NAME);
        $mail->addAddress($email, $name);                   // Add a recipient
        
        // Content
        $mail->isHTML(true);                                // Set email format to HTML
        
        // Set subject based on status and recipient type
        if ($status == 'pending') {
            if ($recipient_type == 'sender') {
                $subject = 'ZTC Courier - Your Shipment Has Been Booked';
                $heading = 'Your Shipment Has Been Booked';
                $message = 'Your shipment has been successfully booked with ZTC Courier. You can track your shipment using the tracking ID below.';
            } else {
                $subject = 'ZTC Courier - A Shipment Is On Its Way To You';
                $heading = 'A Shipment Is On Its Way To You';
                $message = 'A shipment has been booked with ZTC Courier and is on its way to you. You can track the shipment using the tracking ID below.';
            }
        } else if ($status == 'processed') {
            $subject = 'ZTC Courier - Shipment Status Update';
            $heading = 'Your Shipment Has Been Processed';
            $message = 'Your shipment has been processed and is now ready for delivery. You can track your shipment using the tracking ID below.';
        } else if ($status == 'in-transit') {
            $subject = 'ZTC Courier - Shipment Status Update';
            $heading = 'Your Shipment Is In Transit';
            $message = 'Your shipment is now in transit and on its way to the destination. You can track your shipment using the tracking ID below.';
        } else if ($status == 'delivered') {
            $subject = 'ZTC Courier - Shipment Delivered';
            $heading = 'Your Shipment Has Been Delivered';
            $message = 'Your shipment has been successfully delivered. Thank you for choosing ZTC Courier.';
        }
        
        // Get the absolute URL for the logo
        $logo_url = 'https://ik.imagekit.io/pkblk8eqf/image-removebg-preview.png?updatedAt=1753609134766';
        
        $mail->Subject = $subject;
        $mail->Body = '<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;">'.                         
                      '<div style="text-align: center; margin-bottom: 20px;">'.                         
                      '<img src="' . $logo_url . '" alt="ZTC Logo" style="max-width: 150px; height: auto;">'.                         
                      '<h2 style="color: #4a6ee0;">ZTC Courier</h2>'.                         
                      '</div>'.                         
                      '<p>Dear ' . $name . ',</p>'.                         
                      '<h3>' . $heading . '</h3>'.                         
                      '<p>' . $message . '</p>'.                         
                      '<div style="background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;">'.                         
                      '<h4 style="margin-top: 0; color: #4a6ee0;">Shipment Status</h4>'.                         
                      '<p style="font-weight: bold; color: #28a745;">' . ucfirst($status) . '</p>'.                         
                      '</div>'.                         
                      '<div style="text-align: center; margin: 30px 0;">'.                         
                      '<h3>Tracking ID</h3>'.                         
                      '<h2 style="letter-spacing: 2px; font-size: 24px; font-weight: bold; color: #4a6ee0;">' . $tracking_id . '</h2>'.                         
                      '</div>'.                         
                      '<p>You can track your shipment by visiting our website and entering the tracking ID in the tracking section.</p>'.                         
                      '<div style="text-align: center; margin: 30px 0;">'.                         
                      '<a href="http://localhost/e%20project/track.php?tracking_id=' . $tracking_id . '" style="background-color: #4a6ee0; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Track Your Shipment</a>'.                         
                      '</div>'.                         
                      '<p>Thank you for choosing ZTC Courier.</p>'.                         
                      '<p>Best regards,<br>ZTC Courier Team</p>'.                         
                      '</div>';
        $mail->AltBody = 'Your shipment tracking ID is: ' . $tracking_id . '. Current status: ' . ucfirst($status) . '. Track it at http://localhost/e%20project/track.php?tracking_id=' . $tracking_id;
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        // For debugging purposes, you can log the error
        error_log("PHPMailer Error: " . $mail->ErrorInfo);
        return false;
    }
}

/**
 * Send courier cancellation notification email
 * 
 * @param string $email Recipient email
 * @param string $name Recipient name
 * @param string $tracking_id Courier tracking ID
 * @param string $recipient_type 'sender' or 'receiver'
 * @param string $cancelled_by Who cancelled the courier (admin/agent name)
 * @param string $reason Optional cancellation reason
 * @return bool Success or failure
 */
function sendCourierCancellationEmail($email, $name, $tracking_id, $recipient_type, $cancelled_by, $reason = '') {
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    try {
        // Server settings
        $mail->SMTPDebug  = 0;
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port       = SMTP_PORT;
        
        // Recipients
        $mail->setFrom(SENDER_EMAIL, SENDER_NAME);
        $mail->addAddress($email, $name);
        
        // Content
        $mail->isHTML(true);
        
        // Set subject and message based on recipient type
        if ($recipient_type == 'sender') {
            $subject = 'ZTC Courier - Your Shipment Has Been Cancelled';
            $heading = 'Your Shipment Has Been Cancelled';
            $message = 'We regret to inform you that your shipment has been cancelled. Please see the details below.';
        } else {
            $subject = 'ZTC Courier - Expected Shipment Has Been Cancelled';
            $heading = 'Expected Shipment Has Been Cancelled';
            $message = 'We regret to inform you that a shipment that was expected to be delivered to you has been cancelled. Please see the details below.';
        }
        
        // Get the absolute URL for the logo
        $logo_url = 'https://ik.imagekit.io/pkblk8eqf/image-removebg-preview.png?updatedAt=1753609134766';
        
        $mail->Subject = $subject;
        $mail->Body = '<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;">'.
                      '<div style="text-align: center; margin-bottom: 20px;">'.
                      '<img src="' . $logo_url . '" alt="ZTC Logo" style="max-width: 150px; height: auto;">'.
                      '<h2 style="color: #dc3545;">ZTC Courier</h2>'.
                      '</div>'.
                      '<p>Dear ' . $name . ',</p>'.
                      '<h3 style="color: #dc3545;">' . $heading . '</h3>'.
                      '<p>' . $message . '</p>'.
                      '<div style="background-color: #f8d7da; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #dc3545;">'.
                      '<h4 style="margin-top: 0; color: #721c24;">Cancellation Details</h4>'.
                      '<p><strong>Status:</strong> <span style="color: #dc3545; font-weight: bold;">CANCELLED</span></p>'.
                      '<p><strong>Cancelled by:</strong> ' . htmlspecialchars($cancelled_by) . '</p>'.
                      '<p><strong>Date:</strong> ' . date('M d, Y h:i A') . '</p>'.
                      ($reason ? '<p><strong>Reason:</strong> ' . htmlspecialchars($reason) . '</p>' : '') .
                      '</div>'.
                      '<div style="text-align: center; margin: 30px 0; background-color: #f1f3f4; padding: 20px; border-radius: 5px;">'.
                      '<h3 style="color: #495057;">Cancelled Tracking ID</h3>'.
                      '<h2 style="letter-spacing: 2px; font-size: 24px; font-weight: bold; color: #6c757d; text-decoration: line-through;">' . $tracking_id . '</h2>'.
                      '</div>'.
                      '<div style="background-color: #fff3cd; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #ffc107;">'.
                      '<h4 style="margin-top: 0; color: #856404;">What happens next?</h4>'.
                      '<ul style="color: #856404; margin: 0; padding-left: 20px;">'.
                      '<li>If you paid for this shipment, a refund will be processed within 3-5 business days</li>'.
                      '<li>If you have any questions, please contact our customer support</li>'.
                      '<li>You can book a new shipment anytime through our website</li>'.
                      '</ul>'.
                      '</div>'.
                      '<p>We apologize for any inconvenience caused. If you have any questions or concerns, please don\'t hesitate to contact our customer support team.</p>'.
                      '<div style="text-align: center; margin: 30px 0;">'.
                      '<a href="mailto:support@ztccourier.com" style="background-color: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;">Contact Support</a>'.
                      '<a href="http://localhost/e%20project2/" style="background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Book New Shipment</a>'.
                      '</div>'.
                      '<p>Thank you for your understanding.</p>'.
                      '<p>Best regards,<br>ZTC Courier Team</p>'.
                      '</div>';
        
        $mail->AltBody = 'Your shipment with tracking ID: ' . $tracking_id . ' has been cancelled by ' . $cancelled_by . '. ' . 
                        ($reason ? 'Reason: ' . $reason . '. ' : '') .
                        'If you have any questions, please contact our support team.';
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("PHPMailer Cancellation Error: " . $mail->ErrorInfo);
        return false;
    }
}
?>
