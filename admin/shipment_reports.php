<?php
require_once 'includes/config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Set default date range (last 30 days)
$end_date = date('Y-m-d');
$start_date = date('Y-m-d', strtotime('-30 days'));

// Get date range from form if submitted
if (isset($_GET['start_date']) && isset($_GET['end_date'])) {
    $start_date = $_GET['start_date'];
    $end_date = $_GET['end_date'];
}

// Format dates for SQL query
$start_date_sql = $start_date . ' 00:00:00';
$end_date_sql = $end_date . ' 23:59:59';

// Get branch filter if provided
$branch_filter = isset($_GET['branch_id']) && !empty($_GET['branch_id']) ? $_GET['branch_id'] : null;

// Get all branches for dropdown
$branches = $conn->query("SELECT id, name FROM branches ORDER BY name");

// Build the base query
$base_query = "FROM couriers WHERE created_at BETWEEN ? AND ?";
$params = [$start_date_sql, $end_date_sql];
$types = "ss";

// Add branch filter if selected
if ($branch_filter) {
    $base_query .= " AND branch_id = ?";
    $params[] = $branch_filter;
    $types .= "i";
}

// Get summary statistics
$query = "SELECT 
            COUNT(*) as total_couriers,
            SUM(price) as total_revenue,
            COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_count,
            COUNT(CASE WHEN status = 'processed' THEN 1 END) as processed_count,
            COUNT(CASE WHEN status = 'in-transit' THEN 1 END) as in_transit_count,
            COUNT(CASE WHEN status = 'delivered' THEN 1 END) as delivered_count
          " . $base_query;

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$summary = $stmt->get_result()->fetch_assoc();

// Get branch-wise statistics
$branch_stats_query = "SELECT 
                        b.name as branch_name,
                        COUNT(*) as courier_count,
                        SUM(price) as revenue,
                        COUNT(CASE WHEN c.status = 'delivered' THEN 1 END) as delivered_count
                      FROM couriers c
                      JOIN branches b ON c.branch_id = b.id
                      WHERE c.created_at BETWEEN ? AND ?
                      " . ($branch_filter ? " AND c.branch_id = ? " : "") . "
                      GROUP BY c.branch_id
                      ORDER BY courier_count DESC";

$stmt = $conn->prepare($branch_stats_query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$branch_stats = $stmt->get_result();

// Get daily statistics for chart
$daily_stats_query = "SELECT 
                      DATE(created_at) as date,
                      COUNT(*) as courier_count,
                      SUM(price) as revenue
                    " . $base_query . "
                    GROUP BY DATE(created_at)
                    ORDER BY date";

$stmt = $conn->prepare($daily_stats_query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$daily_stats_result = $stmt->get_result();

// Format data for chart
$dates = [];
$courier_counts = [];
$revenues = [];

while ($row = $daily_stats_result->fetch_assoc()) {
    $dates[] = date('M d', strtotime($row['date']));
    $courier_counts[] = $row['courier_count'];
    $revenues[] = $row['revenue'];
}

// Convert to JSON for JavaScript
$dates_json = json_encode($dates);
$courier_counts_json = json_encode($courier_counts);
$revenues_json = json_encode($revenues);

include 'includes/header.php';
?>

<div class="container-fluid py-4">
    <!-- Filter Form -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <h6>Shipment Reports</h6>
                </div>
                <div class="card-body">
                    <form method="get" action="" class="row g-3">
                        <div class="col-md-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo $start_date; ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo $end_date; ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="branch_id" class="form-label">Branch (Optional)</label>
                            <select class="form-control" id="branch_id" name="branch_id">
                                <option value="">All Branches</option>
                                <?php while ($branch = $branches->fetch_assoc()): ?>
                                    <option value="<?php echo $branch['id']; ?>" <?php echo $branch_filter == $branch['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($branch['name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Generate Report</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Summary Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card h-100">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Shipments</p>
                                <h5 class="font-weight-bolder mt-2"><?php echo number_format($summary['total_couriers']); ?></h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon bg-gradient-primary shadow-primary text-white">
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
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Revenue</p>
                                <h5 class="font-weight-bolder mt-2">$<?php echo number_format($summary['total_revenue'], 2); ?></h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon bg-gradient-success shadow-success text-white">
                                <i class="fas fa-money-bill-wave"></i>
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
                                <h5 class="font-weight-bolder mt-2"><?php echo number_format($summary['delivered_count']); ?> (<?php echo $summary['total_couriers'] > 0 ? round(($summary['delivered_count'] / $summary['total_couriers']) * 100) : 0; ?>%)</h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon bg-gradient-info shadow-info text-white">
                                <i class="fas fa-check-circle"></i>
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
                                <h5 class="font-weight-bolder mt-2"><?php echo number_format($summary['pending_count']); ?> (<?php echo $summary['total_couriers'] > 0 ? round(($summary['pending_count'] / $summary['total_couriers']) * 100) : 0; ?>%)</h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon bg-gradient-warning shadow-warning text-white">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts -->
    <div class="row mt-4">
        <div class="col-lg-7 mb-4">
            <div class="card z-index-2 h-100">
                <div class="card-header pb-0">
                    <h6>Shipment Overview</h6>
                    <p class="text-sm">
                        <span class="font-weight-bold">Period:</span> <?php echo date('M d, Y', strtotime($start_date)); ?> - <?php echo date('M d, Y', strtotime($end_date)); ?>
                    </p>
                </div>
                <div class="card-body p-3">
                    <div class="chart">
                        <canvas id="shipment-chart" class="chart-canvas" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-5 mb-4">
            <div class="card z-index-2 h-100">
                <div class="card-header pb-0">
                    <h6>Status Distribution</h6>
                </div>
                <div class="card-body p-3">
                    <div class="chart">
                        <canvas id="status-chart" class="chart-canvas" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Branch Statistics -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>Branch Performance</h6>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Branch</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Total Shipments</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Delivered</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Revenue</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Avg. Revenue/Shipment</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($branch_stats->num_rows > 0): ?>
                                    <?php while ($branch = $branch_stats->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex px-2 py-1">
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="mb-0 text-sm"><?php echo htmlspecialchars($branch['branch_name']); ?></h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0"><?php echo number_format($branch['courier_count']); ?></p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">
                                                <?php echo number_format($branch['delivered_count']); ?>
                                                (<?php echo $branch['courier_count'] > 0 ? round(($branch['delivered_count'] / $branch['courier_count']) * 100) : 0; ?>%)
                                            </p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0"><?php echo number_format($branch['revenue'], 2); ?></p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">$<?php echo $branch['courier_count'] > 0 ? number_format($branch['revenue'] / $branch['courier_count'], 2) : 0; ?></p>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4">No data available</td>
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

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Shipment and Revenue Chart
    const shipmentCtx = document.getElementById('shipment-chart').getContext('2d');
    const shipmentChart = new Chart(shipmentCtx, {
        type: 'line',
        data: {
            labels: <?php echo $dates_json; ?>,
            datasets: [
                {
                    label: 'Shipments',
                    data: <?php echo $courier_counts_json; ?>,
                    borderColor: '#6366F1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y'
                },
                {
                    label: 'Revenue ($)',
                    data: <?php echo $revenues_json; ?>,
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            animation: {
                duration: 0 // Disable animations
            },
            hover: {
                mode: null // Disable hover mode
            },
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Shipment Count'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Revenue ($)'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                },
            }
        }
    });
    
    // Status Distribution Chart
    const statusCtx = document.getElementById('status-chart').getContext('2d');
    const statusChart = new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Processed', 'In Transit', 'Delivered'],
            datasets: [{
                data: [
                    <?php echo $summary['pending_count']; ?>,
                    <?php echo $summary['processed_count']; ?>,
                    <?php echo $summary['in_transit_count']; ?>,
                    <?php echo $summary['delivered_count']; ?>
                ],
                backgroundColor: [
                    '#FCD34D', // warning
                    '#60A5FA', // info
                    '#818CF8', // primary
                    '#34D399'  // success
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            animation: {
                duration: 0 // Disable animations
            },
            hover: {
                mode: null // Disable hover mode
            },
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    enabled: true, // Keep tooltips enabled
                    callbacks: {
                        // Custom tooltip that doesn't affect chart size
                        label: function(context) {
                            return context.label + ': ' + context.raw;
                        }
                    }
                }
            },
            cutout: '70%'
        }
    });
</script>

<?php include 'includes/footer.php'; ?>