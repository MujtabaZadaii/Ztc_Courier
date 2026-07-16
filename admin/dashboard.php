<?php
require_once 'includes/config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Get counts for dashboard
$stats = [
    'couriers' => $conn->query("SELECT COUNT(*) as count FROM couriers")->fetch_assoc()['count'],
    'pending' => $conn->query("SELECT COUNT(*) as count FROM couriers WHERE status = 'pending'")->fetch_assoc()['count'],
    'delivered' => $conn->query("SELECT COUNT(*) as count FROM couriers WHERE status = 'delivered'")->fetch_assoc()['count'],
    'agents' => $conn->query("SELECT COUNT(*) as count FROM agents")->fetch_assoc()['count'],
    'branches' => $conn->query("SELECT COUNT(*) as count FROM branches")->fetch_assoc()['count'],
    'today' => $conn->query("SELECT COUNT(*) as count FROM couriers WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['count'],
];

// Calculate percentages safely
$pending_percentage = ($stats['couriers'] > 0) ? round(($stats['pending'] / $stats['couriers']) * 100, 1) : 0;
$delivered_percentage = ($stats['couriers'] > 0) ? round(($stats['delivered'] / $stats['couriers']) * 100, 1) : 0;


// Check if search is being performed
if (isset($_GET['tracking_search']) && !empty($_GET['tracking_search'])) {
    $search_term = '%' . $_GET['tracking_search'] . '%';
    $stmt = $conn->prepare("SELECT c.*, b.name as branch_name 
                          FROM couriers c 
                          JOIN branches b ON c.branch_id = b.id 
                          WHERE c.tracking_id LIKE ? 
                          ORDER BY c.created_at DESC LIMIT 10");
    $stmt->bind_param("s", $search_term);
} else {
    // Get recent couriers
    $stmt = $conn->prepare("SELECT c.*, b.name as branch_name 
                          FROM couriers c 
                          JOIN branches b ON c.branch_id = b.id 
                          ORDER BY c.created_at DESC LIMIT 5");
}

$stmt->execute();
$recent_couriers = $stmt->get_result();

include 'includes/header.php';
?>

<div class="container-fluid py-4">
    <!-- Notification Alerts -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?php echo $_SESSION['success_message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?php echo $_SESSION['error_message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>
    
    <!-- Dashboard Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-dark shadow-dark border-0">
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="text-sucess mb-0">Admin Dashboard</h4>
                            <p class="text- opacity-8 mb-0">Welcome back &nbsp; <?php echo $_SESSION['user_name']; ?></p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="logo">
                                 <img src="../logo.png" alt="ZTC Logo" style="height: 60px;">
                            </div>
                        </div>
                    </div>  
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row g-4">
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card stat-card bg-gradient-primary shadow-primary hover-scale">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text- text-uppercase text-xs mb-1"> Couriers</h6>
                            <h2 class="text- mb-0"><?php echo $stats['couriers']; ?></h2>
                        </div>
                        <div class="icon icon-shape bg-white text-primary rounded-circle">
                        <i class="fas fa-shipping-fast" style="font-size: 22px;"></i>
                        </div>
                    </div>
                    <p class="text- text-xs mt-2 mb-0">
                        <span class="font-weight-bold"><?php echo $stats['today']; ?> today</span>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card stat-card bg-gradient-warning shadow-warning hover-scale">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text- text-uppercase text-xs mb-1">Pending</h6>
                            <h2 class="text- mb-0"><?php echo $stats['pending']; ?></h2>
                        </div>
                        <div class="icon icon-shape bg-white text-warning rounded-circle">
                        <i class="fa-solid fa-spinner" style="font-size: 22px;"></i>
                          
                        </div>
                    </div>
                    <p class="text- text-xs mt-2 mb-0">
                        <span class="font-weight-bold"><?php echo $pending_percentage; ?>% of total</span>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card stat-card bg-gradient-success shadow-success hover-scale">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text- text-uppercase text-xs mb-1">Delivered</h6>
                            <h2 class="text- mb-0"><?php echo $stats['delivered']; ?></h2>
                        </div>
                        <div class="icon icon-shape bg-white text-success rounded-circle">
                            <i class="fas fa-check-circle" style="font-size: 22px;"></i>
                        </div>
                    </div>
                    <p class="text- text-xs mt-2 mb-0">
                        <span class="font-weight-bold"><?php echo $delivered_percentage; ?>% of total</span>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card stat-card bg-gradient-info shadow-info hover-scale">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text- text-uppercase text-xs mb-1">Agents</h6>
                            <h2 class="text- mb-0"><?php echo $stats['agents']; ?></h2>
                        </div>
                        <div class="icon icon-shape bg-white text-info rounded-circle">
                            <i class="fas fa-user-tie" style="font-size: 22px;"></i>
                        </div>
                    </div>
                    <p class="text- text-xs mt-2 mb-0">
                        <span class="font-weight-bold">Active: <?php echo $conn->query("SELECT COUNT(*) FROM agents WHERE status = 'active'")->fetch_assoc()['COUNT(*)']; ?></span>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card stat-card bg-gradient-secondary shadow-secondary hover-scale">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text- text-uppercase text-xs mb-1">Branches</h6>
                            <h2 class="text- mb-0"><?php echo $stats['branches']; ?></h2>
                        </div>
                        <div class="icon icon-shape bg-white text-secondary rounded-circle">
                            <i class="fas fa-store" style="font-size: 22px;"></i>
                        </div>
                    </div>
                    <p class="text- text-xs mt-2 mb-0">
                        <span class="font-weight-bold">Pakistan</span>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card stat-card bg-gradient-danger shadow-danger hover-scale">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text- text-uppercase text-xs mb-1">Today's</h6>
                            <h2 class="text- mb-0"><?php echo $stats['today']; ?></h2>
                        </div>
                        <div class="icon icon-shape bg-white text-danger rounded-circle">
                            <i class="fas fa-calendar-day" style="font-size: 22px;"></i>
                        </div>
                    </div>
                    <p class="text- text-xs mt-2 mb-0">
                        <span class="font-weight-bold"><?php echo date('M d, Y'); ?></span>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content Row -->
    <div class="row mt-4">
    
    <!-- Recent Couriers Table -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="mb-2 mb-md-0">Recent Couriers</h6>
                    <div class="d-flex align-items-center">
                        <form action="dashboard.php" method="GET" class="me-3">
                            <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search tracking..." name="tracking_search" value="<?php echo isset($_GET['tracking_search']) ? htmlspecialchars($_GET['tracking_search']) : ''; ?>">
                            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> </button>
                                <?php if(isset($_GET['tracking_search'])): ?>
                                    <a href="dashboard.php" class="btn btn-outline-secondary"><i class="fas fa-times"></i></a>
                                <?php endif; ?>
                            </div>
                        </form>
                        <div class="btn-group">
                            <a href="Download_All_Receipt.php" class="btn btn-sm btn-dark me-2">
                                <i class="fas fa-download me-1"></i> Receipts
                            </a>
                            <a href="new_courier.php" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus me-1"></i> New
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive">
                        <table class="table table-hover align-items-center mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder">Tracking ID</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder">Sender</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder">Receiver</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder">Status</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder">Date</th>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($recent_couriers->num_rows > 0): ?>
                                    <?php while ($courier = $recent_couriers->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex px-2 py-1">
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="mb-0 text-sm font-weight-bold"><b><?php echo $courier['tracking_id']; ?></b></h6>
                                                    <p class="text-xs text-secondary mb-0"><?php echo $courier['branch_name']; ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="text-sm font-weight-bold mb-0"><?php echo $courier['sender_name']; ?></p>
                                            <p class="text-xs text-secondary mb-0"><?php echo $courier['sender_phone']; ?></p>
                                        </td>
                                        <td>
                                            <p class="text-sm font-weight-bold mb-0"><?php echo $courier['receiver_name']; ?></p>
                                            <p class="text-xs text-secondary mb-0"><?php echo $courier['receiver_phone']; ?></p>
                                        </td>
                                        <td>
                                            <?php 
                                            $status_class = '';
                                            switch ($courier['status']) {
                                                case 'pending': $status_class = 'bg-warning'; break;
                                                case 'processed': $status_class = 'bg-info'; break;
                                                case 'in-transit': $status_class = 'bg-primary'; break;
                                                case 'delivered': $status_class = 'bg-success'; break;
                                                default: $status_class = 'bg-secondary';
                                            }
                                            ?>
                                            <span class="badge <?php echo $status_class; ?> badge-sm">
                                                <?php echo ucfirst($courier['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <p class="text-sm font-weight-bold mb-0"><?php echo date('M d, Y', strtotime($courier['created_at'])); ?></p>
                                            <p class="text-xs text-secondary mb-0"><?php echo date('h:i A', strtotime($courier['created_at'])); ?></p>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group">
                                            <a href="download_receipt.php?id=<?php echo $courier['id']; ?>" class="btn btn-sm btn-outline-dark px-2" data-bs-toggle="tooltip" title="receipt">
                                            <i class="fas fa-receipt me-1"></i>
                                                </a>
                                                <a href="view_courier.php?id=<?php echo $courier['id']; ?>" class="btn btn-sm btn-outline-info px-2" data-bs-toggle="tooltip" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="edit_courier.php?id=<?php echo $courier['id']; ?>" class="btn btn-sm btn-outline-primary px-2" data-bs-toggle="tooltip" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="delete_courier.php?id=<?php echo $courier['id']; ?>" class="btn btn-sm btn-outline-danger px-2" data-bs-toggle="tooltip" title="Delete" onclick="return confirm('Are you sure?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <i class="fas fa-box-open fa-2x text-secondary mb-2"></i>
                                            <p class="text-muted">No couriers found</p>
                                        </td>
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