<?php
require_once 'includes/config.php';

// Check if user is logged in and is agent
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'agent') {
    header("Location: ../login.php");
    exit();
}

// Get agent ID and branch ID from session
$agent_id = $_SESSION['agent_id'] ?? 0;
$branch_id = $_SESSION['branch_id'] ?? 0;

// Get branch name
$stmt = $conn->prepare("SELECT name FROM branches WHERE id = ?");
$stmt->bind_param("i", $branch_id);
$stmt->execute();
$branch_result = $stmt->get_result();
$branch_name = $branch_result->fetch_assoc()['name'] ?? 'Unknown Branch';

// Get counts for dashboard - filtered by branch_id
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM couriers WHERE branch_id = ?");
$stmt->bind_param("i", $branch_id);
$stmt->execute();
$couriers_count = $stmt->get_result()->fetch_assoc()['count'];

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM couriers WHERE status = 'pending' AND branch_id = ?");
$stmt->bind_param("i", $branch_id);
$stmt->execute();
$pending_count = $stmt->get_result()->fetch_assoc()['count'];

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM couriers WHERE status = 'delivered' AND branch_id = ?");
$stmt->bind_param("i", $branch_id);
$stmt->execute();
$delivered_count = $stmt->get_result()->fetch_assoc()['count'];

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM couriers WHERE status = 'in-transit' AND branch_id = ?");
$stmt->bind_param("i", $branch_id);
$stmt->execute();
$in_transit_count = $stmt->get_result()->fetch_assoc()['count'];

// Check if search is being performed
if (isset($_GET['tracking_search']) && !empty($_GET['tracking_search'])) {
    $search_term = '%' . $_GET['tracking_search'] . '%';
    $stmt = $conn->prepare("SELECT c.*, b.name as branch_name 
                          FROM couriers c 
                          JOIN branches b ON c.branch_id = b.id 
                          WHERE c.tracking_id LIKE ? AND c.branch_id = ? 
                          ORDER BY c.created_at DESC LIMIT 10");
    $stmt->bind_param("si", $search_term, $branch_id);
} else {
    // Get recent couriers - filtered by branch_id
    $stmt = $conn->prepare("SELECT c.*, b.name as branch_name 
                          FROM couriers c 
                          JOIN branches b ON c.branch_id = b.id 
                          WHERE c.branch_id = ? 
                          ORDER BY c.created_at DESC LIMIT 5");
    $stmt->bind_param("i", $branch_id);
}

$stmt->execute();
$recent_couriers = $stmt->get_result();

include 'includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-0">Agent Dashboard</h1>
            <p class="text-muted">Welcome back, <?php echo $_SESSION['user_name']; ?>! <span class="badge" style="background-color:#6D64F2"><?php echo $branch_name; ?></span></p>
        </div>
    </div>
    
    <!-- Dashboard Stats -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card h-100">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Couriers</p>
                                <h5 class="font-weight-bolder mt-2"><?php echo $couriers_count; ?></h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon bg-primary shadow-primary text-white">
                                <i class="fas fa-box"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card h-100">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Pending</p>
                                <h5 class="font-weight-bolder mt-2"><?php echo $pending_count; ?></h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon bg-warning shadow-warning text-white">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card h-100">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">In Transit</p>
                                <h5 class="font-weight-bolder mt-2"><?php echo $in_transit_count; ?></h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon bg-info shadow-info text-white">
                                <i class="fas fa-truck"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card h-100">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Delivered</p>
                                <h5 class="font-weight-bolder mt-2"><?php echo $delivered_count; ?></h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon bg-success shadow-success text-white">
                                <i class="fas fa-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Couriers -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header p-3">
                    <div class="row">
                        <div class="col-6">
                            <h5 class="mb-0">Recent Shipments</h5>
                        </div>
                        <div class="col-6 text-end">
                            <a href="Download_All_Receipt.php" class="btn btn-sm btn-primary">Download All Receipt</a>
                            <a href="new_courier.php" class="btn btn-sm text-white" style="background-color:#0D6EFD;"><i class="fas fa-plus me-2"></i>Add New Courier</a>
                        </div>
                    </div>
                </div>
                
                <!-- Add Search Bar -->
                <div class="card-header pb-0 pt-2">
                    <form action="dashboard.php" method="GET" class="row g-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search by tracking ID" name="tracking_search" value="<?php echo isset($_GET['tracking_search']) ? htmlspecialchars($_GET['tracking_search']) : ''; ?>">
                                <button class="btn btn-outline-primary" type="submit">Search</button>
                                <?php if(isset($_GET['tracking_search'])): ?>
                                    <a href="dashboard.php" class="btn btn-outline-secondary">Clear</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
                
                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th>Tracking ID</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($recent_couriers->num_rows > 0): ?>
                                    <?php while ($courier = $recent_couriers->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <span class=" fw-bold" style="color: #6D64F2;"><?php echo $courier['tracking_id']; ?></span>
                                            </td>
                                            <td><?php echo $courier['sender_name']; ?></td>
                                            <td><?php echo $courier['receiver_name']; ?></td>
                                            <td>
                                                <?php 
                                                $status_class = '';
                                                switch ($courier['status']) {
                                                    case 'pending':
                                                        $status_class = 'bg-pending';
                                                        break;
                                                    case 'processed':
                                                        $status_class = 'bg-processed';
                                                        break;
                                                    case 'in-transit':
                                                        $status_class = 'bg-in-transit';
                                                        break;
                                                    case 'delivered':
                                                        $status_class = 'bg-delivered';
                                                        break;
                                                    default:
                                                        $status_class = 'bg-secondary';
                                                }
                                                ?>
                                                <span class="badge text-white <?php echo $status_class; ?>">
                                                    <?php echo ucfirst($courier['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($courier['created_at'])); ?></td>
                                            <td>
                                                <a href="edit_courier.php?id=<?php echo $courier['id']; ?>" class="btn btn-sm btn-outline-primary me-1">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="view_courier.php?id=<?php echo $courier['id']; ?>" class="btn btn-sm btn-outline-info me-1">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="delete_courier.php?id=<?php echo $courier['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this courier?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center">No recent couriers found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>