<?php
require_once 'includes/config.php';

// Check if user is logged in and is agent
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'agent') {
    header("Location: ../login.php");
    exit();
}

// Get branch ID from session
$branch_id = $_SESSION['branch_id'] ?? 0;

// Get branch name
$stmt = $conn->prepare("SELECT name FROM branches WHERE id = ?");
if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}
$stmt->bind_param("i", $branch_id);
$stmt->execute();
$branch_result = $stmt->get_result();
$branch_name = $branch_result->fetch_assoc()['name'] ?? 'Unknown Branch';

// Get all couriers for this branch - Modified query to avoid subquery issues
$query = "SELECT c.* FROM couriers c WHERE c.branch_id = ? ORDER BY c.created_at DESC";
$stmt = $conn->prepare($query);

// Check if prepare was successful
if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}

$stmt->bind_param("i", $branch_id);
$stmt->execute();
$result = $stmt->get_result();

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $branch_name . '_couriers_' . date('Y-m-d') . '.csv"');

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
        date('Y-m-d', strtotime($courier['created_at']))
    ]);
}

// Close the file pointer
fclose($output);
exit();
?>