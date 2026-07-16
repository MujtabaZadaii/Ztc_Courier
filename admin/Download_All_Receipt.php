<?php
require_once 'includes/config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Get all couriers from all branches
$query = "SELECT c.*, b.name as branch_name FROM couriers c 
          JOIN branches b ON c.branch_id = b.id 
          ORDER BY c.created_at DESC";
$stmt = $conn->prepare($query);

// Check if prepare was successful
if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}

$stmt->execute();
$result = $stmt->get_result();

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="all_branches_couriers_' . date('Y-m-d') . '.csv"');

// Create a file pointer connected to the output stream
$output = fopen('php://output', 'w');

// Set column headers
fputcsv($output, [
    'Tracking ID', 
    'Sender Name', 
    'Sender Phone', 
    'Sender Address',
    'Receiver Name', 
    'Receiver Phone', 
    'Receiver Address',
    'Package Description',
    'Weight (kg)',
    'Price ($)',
    'Status',
    'Branch',
    'Created Date'
]);

// Output each row of the data
while ($courier = $result->fetch_assoc()) {
    fputcsv($output, [
        $courier['tracking_id'],
        $courier['sender_name'],
        $courier['sender_phone'],
        $courier['sender_address'],
        $courier['receiver_name'],
        $courier['receiver_phone'],
        $courier['receiver_address'],
        $courier['package_description'],
        $courier['weight'],
        $courier['price'],
        $courier['status'],
        $courier['branch_name'],
        date('Y-m-d', strtotime($courier['created_at']))
    ]);
}

// Close the file pointer
fclose($output);
exit();
?>