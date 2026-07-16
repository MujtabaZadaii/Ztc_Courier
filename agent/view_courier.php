<?php
require_once 'includes/config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'agent') {
    header("Location: ../login.php");
    exit();
}

$error_message = '';
$courier = null;

// Check if tracking ID is provided
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $courier_id = $_GET['id'];

    // Get courier details
    $stmt = $conn->prepare("SELECT c.*, b.name as branch_name FROM couriers c 
                           JOIN branches b ON c.branch_id = b.id 
                           WHERE c.id = ?");
    $stmt->bind_param("i", $courier_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $courier = $result->fetch_assoc();

        // Get courier history - FIXED QUERY
        $stmt = $conn->prepare("SELECT ch.*, 
                              CASE 
                                  WHEN ch.updated_by_admin IS NOT NULL THEN (SELECT username FROM admin WHERE id = ch.updated_by_admin)
                                  WHEN ch.updated_by_agent IS NOT NULL THEN (SELECT CONCAT(first_name, ' ', last_name) FROM agents a JOIN users u ON a.user_id = u.id WHERE a.id = ch.updated_by_agent)
                                  ELSE 'System'
                              END as updated_by_name
                              FROM courier_history ch 
                              WHERE ch.courier_id = ? 
                              ORDER BY ch.created_at DESC");

        // Check if prepare statement was successful
        if ($stmt === false) {
            $error_message = "Database error: " . $conn->error;
            $courier_history = [];
        } else {
            $stmt->bind_param("i", $courier_id);
            if (!$stmt->execute()) {
                $error_message = "Query execution error: " . $stmt->error;
                $courier_history = [];
            } else {
                $history_result = $stmt->get_result();

                $courier_history = [];
                while ($row = $history_result->fetch_assoc()) {
                    $courier_history[] = $row;
                }
            }
        }

        $courier['history'] = $courier_history;
    } else {
        $error_message = "Courier not found.";
    }
} else {
    $error_message = "No courier ID provided.";
}

include 'includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <!-- In the card header -->
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6>View Courier Details</h6>
                    <div>
                        <?php if ($courier): ?>
                            <a href="dashboard.php?id=<?php echo $courier['id']; ?>" class="btn btn-sm btn-success">Dashboard</a>
                            <a href="edit_courier.php?id=<?php echo $courier['id']; ?>" class="btn btn-sm btn-primary">Edit Courier</a>
                            <a href="delete_courier.php?id=<?php echo $courier['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this courier?')">Delete Courier</a>
                            <a href="new_courier.php" class="btn btn-sm btn-secondary">Create New Courier</a>
                            <a href="download_receipt.php?id=<?php echo $courier['id']; ?>" class="btn btn-sm btn-dark" target="_blank">Download Receipt</a>
                        <?php else: ?>
                            <a href="new_courier.php" class="btn btn-sm btn-primary">Create New Courier</a>
                        <?php endif; ?>

                    </div>
                </div>
                <div class="card-body">
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($courier): ?>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="tracking-number-display mb-3">
                                    <h5>Tracking Number: <span class="badge bg-primary"><?php echo htmlspecialchars($courier['tracking_id']); ?></span></h5>
                                </div>

                                <div class="courier-status mb-3">
                                    <h5>Current Status: <span class="badge bg-<?php echo getStatusColor($courier['status']); ?>"><?php echo ucfirst($courier['status']); ?></span></h5>
                                </div>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <p><strong>Created:</strong> <?php echo date('F j, Y - g:i A', strtotime($courier['created_at'])); ?></p>
                                <p><strong>Last Updated:</strong> <?php echo date('F j, Y - g:i A', strtotime($courier['updated_at'])); ?></p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="mb-3">Branch & Sender Information</h6>
                                <div class="info-group mb-3">
                                    <p><strong>Branch:</strong> <?php echo htmlspecialchars($courier['branch_name']); ?></p>
                                </div>

                                <div class="info-group mb-3">
                                    <p><strong>Sender Name:</strong> <?php echo htmlspecialchars($courier['sender_name']); ?></p>
                                    <p><strong>Sender Email:</strong> <?php echo htmlspecialchars($courier['sender_email']); ?></p>
                                    <p><strong>Sender Phone:</strong> <?php echo htmlspecialchars($courier['sender_phone']); ?></p>
                                    <p><strong>Sender Address:</strong> <?php echo nl2br(htmlspecialchars($courier['sender_address'])); ?></p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h6 class="mb-3">Receiver & Package Information</h6>
                                <div class="info-group mb-3">
                                    <p><strong>Receiver Name:</strong> <?php echo htmlspecialchars($courier['receiver_name']); ?></p>
                                    <p><strong>Receiver Email:</strong> <?php echo htmlspecialchars($courier['receiver_email']); ?></p>
                                    <p><strong>Receiver Phone:</strong> <?php echo htmlspecialchars($courier['receiver_phone']); ?></p>
                                    <p><strong>Receiver Address:</strong> <?php echo nl2br(htmlspecialchars($courier['receiver_address'])); ?></p>
                                </div>

                                <div class="info-group mb-3">
                                    <p><strong>Package Description:</strong> <?php echo htmlspecialchars($courier['package_description'] ?: 'N/A'); ?></p>
                                    <p><strong>Weight:</strong> <?php echo htmlspecialchars($courier['weight']); ?> kg</p>
                                    <p><strong>Price:</strong> $<?php echo number_format($courier['price'], 2); ?></p>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h6 class="mb-3">Tracking History</h6>
                        <div class="tracking-history">
                            <?php if (!empty($courier['history'])): ?>
                                <div class="table-responsive">
                                    <table class="table align-items-center mb-0">
                                        <thead>
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date & Time</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Remarks</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Updated By</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($courier['history'] as $history): ?>
                                                <tr>
                                                    <td>
                                                        <p class="text-xs font-weight-bold mb-0"><?php echo date('F j, Y - g:i A', strtotime($history['created_at'])); ?></p>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-<?php echo getStatusColor($history['status']); ?>"><?php echo ucfirst($history['status']); ?></span>
                                                    </td>
                                                    <td>
                                                        <p class="text-xs font-weight-bold mb-0"><?php echo htmlspecialchars($history['remarks'] ?: 'N/A'); ?></p>
                                                    </td>
                                                    <td>
                                                        <p class="text-xs font-weight-bold mb-0"><?php echo htmlspecialchars($history['updated_by_name'] ?: 'System'); ?></p>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">No tracking history available for this shipment yet.</div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Helper function to get status color
function getStatusColor($status)
{
    switch ($status) {
        case 'pending':
            return 'warning';
        case 'processed':
            return 'info';
        case 'in-transit':
            return 'primary';
        case 'delivered':
            return 'success';
        default:
            return 'secondary';
    }
}

include 'includes/footer.php';
?>