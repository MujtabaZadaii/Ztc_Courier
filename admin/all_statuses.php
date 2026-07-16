<?php
require_once 'includes/config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Get status filter from query string if present
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

// Get all possible statuses and their counts
$status_counts = [];
$statuses = ['pending', 'processed', 'in-transit', 'delivered'];

foreach ($statuses as $status) {
    $query = "SELECT COUNT(*) as count FROM couriers WHERE status = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $status);
    $stmt->execute();
    $result = $stmt->get_result();
    $status_counts[$status] = $result->fetch_assoc()['count'];
}

// Get total count
$total_count = $conn->query("SELECT COUNT(*) as count FROM couriers")->fetch_assoc()['count'];

// Get total agents count
$total_agents = $conn->query("SELECT COUNT(*) as count FROM agents")->fetch_assoc()['count'];

// Get total branches count
$total_branches = $conn->query("SELECT COUNT(*) as count FROM branches")->fetch_assoc()['count'];

// Get total users count
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];

// Get total payments (assuming there's a payments table or calculate from couriers)
$total_payments = $conn->query("SELECT SUM(price) as total FROM couriers")->fetch_assoc()['total'] ?? 0;

// Get all branches with their revenue
$branches_query = "SELECT b.id, b.name, COALESCE(SUM(c.price), 0) as total_revenue 
                  FROM branches b 
                  LEFT JOIN couriers c ON b.id = c.branch_id 
                  GROUP BY b.id, b.name 
                  ORDER BY b.name";
$branches_result = $conn->query($branches_query);
$branches_with_revenue = [];
while ($branch = $branches_result->fetch_assoc()) {
    $branches_with_revenue[] = $branch;
}

// Get couriers based on filter
$query = "SELECT c.*, b.name as branch_name 
          FROM couriers c 
          JOIN branches b ON c.branch_id = b.id";

if (!empty($status_filter) && in_array($status_filter, $statuses)) {
    $query .= " WHERE c.status = ?";
    $stmt = $conn->prepare($query . " ORDER BY c.created_at DESC");
    $stmt->bind_param("s", $status_filter);
} else {
    $stmt = $conn->prepare($query . " ORDER BY c.created_at DESC");
}

$stmt->execute();
$couriers = $stmt->get_result();

include 'includes/header.php';
?>

<div class="container-fluid py-4">
    <!-- Status Cards - First Row -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card h-100 <?php echo empty($status_filter) ? 'border border-primary' : ''; ?>">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">All Couriers</p>
                                <h5 class="font-weight-bolder mt-2"><?php echo $total_count; ?></h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                        <div class="icon text-white" style="background-color: blue;">
                                <i class="fas fa-box"></i>
                            </div>
                        </div>
                    </div>
                   
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card h-100 <?php echo $status_filter == 'pending' ? 'border border-warning' : ''; ?>">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Pending</p>
                                <h5 class="font-weight-bolder mt-2"><?php echo $status_counts['pending']; ?></h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon  shadow-warning text-white" style="background-color: #FFC107;">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                   
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card h-100 <?php echo $status_filter == 'processed' ? 'border border-info' : ''; ?>">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Processed</p>
                                <h5 class="font-weight-bolder mt-2"><?php echo $status_counts['processed']; ?></h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                        <div class="icon  shadow-warning text-white" style="background-color:rgb(3, 181, 245);">
                                <i class="fas fa-cogs"></i>
                            </div>
                        </div>
                    </div>
                
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card h-100 <?php echo $status_filter == 'in-transit' ? 'border border-primary' : ''; ?>">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">In Transit</p>
                                <h5 class="font-weight-bolder mt-2"><?php echo $status_counts['in-transit']; ?></h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                        <div class="icon shadow-warning text-white" style="background-color:rgb(210, 7, 255);">
                                <i class="fas fa-truck"></i>
                            </div>
                        </div>
                    </div>
                   
                </div>
            </div>
        </div>
    </div>

    <!-- Status Cards - Second Row -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card h-100 <?php echo $status_filter == 'delivered' ? 'border border-success' : ''; ?>">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Delivered</p>
                                <h5 class="font-weight-bolder mt-2"><?php echo $status_counts['delivered']; ?></h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                        <div class="icon  shadow-warning text-white" style="background-color:rgb(11, 219, 18);">
                                <i class="fas fa-check"></i>
                            </div>
                        </div>
                    </div>
                  
                </div>
            </div>
        </div>

        <!-- Total Agents Box -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card h-100">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Agents</p>
                                <h5 class="font-weight-bolder mt-2"><?php echo $total_agents; ?></h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                        <div class="icon  shadow-warning text-white" style="background-color:rgb(255, 7, 7);">
                                <i class="fas fa-user-tie"></i>
                            </div>
                        </div>
                    </div>
                   
                </div>
            </div>
        </div>

        <!-- Total Branches Box -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card h-100">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Branches</p>
                                <h5 class="font-weight-bolder mt-2"><?php echo $total_branches; ?></h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                        <div class="icon  shadow-warning text-white" style="background-color:#FF4FCD;">
                                <i class="fas fa-building"></i>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>

        <!-- Total Payments Box -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card h-100">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Revenue</p>
                                <h5 class="font-weight-bolder mt-2">Rs &nbsp; <?php echo number_format($total_payments, 2); ?></h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                        <div class="icon  shadow-warning text-white" style="background-color:rgb(60, 57, 72);">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                        </div>
                    </div>
                    
                   
                </div>
            </div>
        </div>
    
     <!-- Total Users Box -->
     <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card h-100">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Users</p>
                                <h5 class="font-weight-bolder mt-2"><?php echo $total_users; ?></h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                        <div class="icon  shadow-warning text-white" style="background-color:rgb(102, 102, 215);">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                  
                </div>
            </div>
        </div>

        <!-- Third Row - Branch Cards -->
        <div class="row">
        <div class="col-12 mb-4">
            <h5 class="text-uppercase">Branch Revenue</h5>
        </div>
        
        <?php foreach ($branches_with_revenue as $branch): ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card h-100">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold"><?php echo htmlspecialchars($branch['name']); ?></p>
                                <h5 class="font-weight-bolder mt-2">Rs &nbsp; <?php echo number_format($branch['total_revenue'], 2); ?></h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon shadow-warning text-white" style="background-color:rgb(86, 149, 154);">
                                <i class="fas fa-building"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
       
    </div>
    </div>
    <!-- Couriers Table -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="mb-2 mb-md-0">
                        <?php if (!empty($status_filter)): ?>
                            <?php echo ucfirst($status_filter); ?> Couriers
                        <?php else: ?>
                            All Couriers
                        <?php endif; ?>
                    </h6>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tracking ID</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Branch</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Sender</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Receiver</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Created</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Last update</th>
                                    <th class="text-secondary opacity-7">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($couriers->num_rows > 0): ?>
                                    <?php while ($courier = $couriers->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0 text-sm"><?php echo $courier['tracking_id']; ?></h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0"><?php echo $courier['branch_name']; ?></p>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0"><?php echo $courier['sender_name']; ?></p>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0"><?php echo $courier['receiver_name']; ?></p>
                                            </td>
                                            <td>
                                                <?php
                                                $status_class = '';
                                                switch ($courier['status']) {
                                                    case 'pending':
                                                        $status_class = 'bg-warning';
                                                        break;
                                                    case 'processed':
                                                        $status_class = 'bg-info';
                                                        break;
                                                    case 'in-transit':
                                                        $status_class = 'bg-primary';
                                                        break;
                                                    case 'delivered':
                                                        $status_class = 'bg-success';
                                                        break;
                                                    default:
                                                        $status_class = 'bg-secondary';
                                                }
                                                ?>
                                                <span class="badge <?php echo $status_class; ?>">
                                                    <?php echo ucfirst($courier['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0"><?php echo date('M d, Y', strtotime($courier['created_at'])); ?></p>
                                            </td>
                                            <td>
                                            <p><?php echo date('F j, Y - g:i A', strtotime($courier['updated_at'])); ?></p>
                                            </td>
                                            <td>
                                                <a href="view_courier.php?id=<?php echo $courier['id']; ?>" class="btn btn-sm btn-outline-light" style="color:#5152c5;">
                                                <i class="fa-solid fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4">No couriers found</td>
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