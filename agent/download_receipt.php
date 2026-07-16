<?php
require_once 'includes/config.php';

// Check if user is logged in and is agent
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'agent') {
    header("Location: ../login.php");
    exit();
}

// Get branch ID from session
$branch_id = $_SESSION['branch_id'] ?? 0;

// Check if courier ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("No courier ID provided.");
}

$courier_id = $_GET['id'];

// Get courier details
$stmt = $conn->prepare("SELECT c.*, b.name as branch_name FROM couriers c 
                       JOIN branches b ON c.branch_id = b.id 
                       WHERE c.id = ? AND c.branch_id = ?");
$stmt->bind_param("ii", $courier_id, $branch_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Courier not found or not authorized to access this courier.");
}

$courier = $result->fetch_assoc();

// Create image
$width = 800;
$height = 600;
$image = imagecreatetruecolor($width, $height);

// Colors
$white = imagecolorallocate($image, 255, 255, 255);
$black = imagecolorallocate($image, 0, 0, 0);
$blue = imagecolorallocate($image, 0, 114, 188);
$gray = imagecolorallocate($image, 200, 200, 200);

// Fill background
imagefill($image, 0, 0, $white);

// Add border
imagerectangle($image, 0, 0, $width-1, $height-1, $gray);

// Add logo if exists
if (file_exists('../logo.png')) {
    $logo = imagecreatefrompng('../logo.png');
    $logo_width = imagesx($logo);
    $logo_height = imagesy($logo);
    
    // Resize logo if needed
    $new_logo_width = 100;
    $new_logo_height = ($logo_height / $logo_width) * $new_logo_width;
    
    // Copy logo to receipt
    imagecopyresampled($image, $logo, 30, 30, 0, 0, $new_logo_width, $new_logo_height, $logo_width, $logo_height);
}

// Add title
$title = "COURIER RECEIPT";
// Replace this line
// imagettftext($image, 20, 0, 400, 50, $blue, 'arial.ttf', $title);
// With this
imagettftext($image, 20, 0, 400, 50, $blue, 'C:\Windows\Fonts\arial.ttf', $title);

// Add tracking number
$tracking_text = "Tracking Number: " . $courier['tracking_id'];
// Replace this line
// imagettftext($image, 16, 0, 400, 80, $black, 'arial.ttf', $tracking_text);
// With this
imagettftext($image, 16, 0, 400, 80, $black, 'C:\Windows\Fonts\arial.ttf', $tracking_text);

// Add date
$date_text = "Date: " . date('F j, Y', strtotime($courier['created_at']));
// Replace this line
// imagettftext($image, 12, 0, 400, 110, $black, 'arial.ttf', $date_text);
// With this
imagettftext($image, 12, 0, 400, 110, $black, 'C:\Windows\Fonts\arial.ttf', $date_text);

// Add horizontal line
imageline($image, 30, 130, $width-30, 130, $gray);

// Add courier details
$y = 170;
$details = [
    "Sender: " . $courier['sender_name'],
    "Sender Phone: " . $courier['sender_phone'],
    "Sender Address: " . $courier['sender_address'],
    "",
    "Receiver: " . $courier['receiver_name'],
    "Receiver Phone: " . $courier['receiver_phone'],
    "Receiver Address: " . $courier['receiver_address'],
    "",
    "Package Description: " . $courier['package_description'],
    "Weight: " . $courier['weight'] . " kg",
    "Price: $" . number_format($courier['price'], 2),
    "Status: " . ucfirst($courier['status']),
    "Branch: " . $courier['branch_name']
];

foreach ($details as $detail) {
    // Replace this line
    // imagettftext($image, 12, 0, 50, $y, $black, 'arial.ttf', $detail);
    // With this
    imagettftext($image, 12, 0, 50, $y, $black, 'C:\Windows\Fonts\arial.ttf', $detail);
    $y += 25;
}

// Add footer
$footer_text = "Thank you for choosing our courier service!";
// Replace this line
// imagettftext($image, 12, 0, 50, $height-50, $blue, 'arial.ttf', $footer_text);
// With this
imagettftext($image, 12, 0, 50, $height-50, $blue, 'C:\Windows\Fonts\arial.ttf', $footer_text);

// Output image
header('Content-Type: image/png');
header('Content-Disposition: attachment; filename="courier_receipt_' . $courier['tracking_id'] . '.png"');
imagepng($image);
imagedestroy($image);
?>