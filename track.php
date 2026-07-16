<?php include_once 'header.php';
include_once 'connection.php'; 

//  variables
$tracking_result = null;
$error_message = null;

// proced
if (isset($_GET['tracking_id']) && !empty($_GET['tracking_id'])) {
    $tracking_id = htmlspecialchars($_GET['tracking_id']);
    
    // details shipment
    $sql = "SELECT c.*, b.name as branch_name 
            FROM couriers c, branches b 
            WHERE c.branch_id = b.id AND c.tracking_id = '$tracking_id'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $tracking_result = $result->fetch_assoc();
        
        //  tracking history
        $courier_id = $tracking_result['id'];
        $history_sql = "SELECT * FROM courier_history 
                        WHERE courier_id = $courier_id 
                        ORDER BY created_at ASC";
        $history_result = $conn->query($history_sql);
        
        //  history array
        $tracking_result['history'] = [];
        
        // Add history record
        while ($row = $history_result->fetch_assoc()) {
            $tracking_result['history'][] = $row;
        }
    } else {
        $error_message = "No shipment found with tracking ID: " . $tracking_id;
    }
}

// Helper functions for status display
function getStatusTitle($status) {
    $titles = [
        'pending' => 'Shipment Booked',
        'processed' => 'Shipment Processed',
        'in-transit' => 'In Transit',
        'delivered' => 'Delivered'
    ];
    
    return isset($titles[$status]) ? $titles[$status] : ucfirst($status);
}

function getStatusDescription($status) {
    $descriptions = [
        'pending' => 'Your shipment has been booked and is pending processing.',
        'processed' => 'Your shipment has been processed and is ready for pickup.',
        'in-transit' => 'Your shipment is on its way to the destination.',
        'delivered' => 'Your shipment has been successfully delivered.'
    ];
    
    return isset($descriptions[$status]) ? $descriptions[$status] : 'Status update for your shipment.';
}
?>

<!-- Tracking Hero Section -->
<section class="tracking-hero">
    <div class="container">
        <h1 class="tracking-title" data-aos="fade-up">Track Your Shipment</h1>
        <p class="tracking-subtitle" data-aos="fade-up" data-aos-delay="100">Get real-time updates on your package's location and status</p>
    </div>
</section>

<!-- Tracking Section -->
<section class="tracking-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="tracking-info-box" data-aos="fade-up">
                    <!-- Tracking Form -->
                    <form action="track.php" method="GET" class="tracking-form mb-4">
                        <div class="input-group">
                            <input type="text" name="tracking_id" class="form-control" placeholder="Enter your tracking number" value="<?php echo isset($_GET['tracking_id']) ? htmlspecialchars($_GET['tracking_id']) : ''; ?>" required>
                            <button type="submit" class="btn btn-primary">Track Now</button>
                        </div>
                    </form>

                    <!-- Error Message -->
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger"><?php echo $error_message; ?></div>
                    <?php endif; ?>
                    <?php if ($tracking_result): ?>
                        <div class="tracking-result" id="printableArea">
                            <div class="tracking-number-display">
                                <strong>Tracking Number:</strong> <?php echo htmlspecialchars($tracking_result['tracking_id']); ?>
                            </div>
                            <div class="tracking-details mb-4">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5>Shipment Details</h5>
                                        <p><strong>Origin:</strong> <?php echo htmlspecialchars($tracking_result['branch_name']); ?></p>
                                        <p><strong>Weight:</strong> <?php echo htmlspecialchars($tracking_result['weight']); ?> kg</p>
                                        <p><strong>Date Booked:</strong> <?php echo date('F j, Y - g:i A', strtotime($tracking_result['created_at'])); ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Current Status</h5>
                                        <div class="current-status <?php echo $tracking_result['status']; ?>">
                                            <?php echo ucfirst($tracking_result['status']); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tracking Timeline -->
                            <div class="tracking-status-timeline">
                                <?php if (isset($tracking_result['history']) && !empty($tracking_result['history'])): ?>
                                    <?php foreach ($tracking_result['history'] as $history): ?>
                                        <div class="timeline-item <?php echo ($history['status'] == $tracking_result['status']) ? 'active' : 'completed'; ?>">
                                            <div class="timeline-dot"></div>
                                            <div class="timeline-content">
                                                <h5><?php echo getStatusTitle($history['status']); ?></h5>
                                                <p><?php echo getStatusDescription($history['status']); ?></p>
                                                <span class="timeline-date"><?php echo date('F j, Y - g:i A', strtotime($history['created_at'])); ?></span>
                                                <?php if (!empty($history['remarks'])): ?>
                                                    <div class="timeline-remarks">
                                                        <strong>Remarks:</strong> <?php echo htmlspecialchars($history['remarks']); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="alert alert-info">No tracking history available for this shipment yet.</div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Print and Refresh Buttons -->
                        <div class="pr-5 mt-2 d-flex justify-content-end gap-2">
                            <button class="btn btn-outline-primary rounded-pill" onclick="refreshAndPrint()" id="refreshPrintBtn">
                                <i class="fas fa-sync-alt me-1"></i> Refresh & Print
                            </button>
                            <button class="btn text-white rounded-pill" style="background-color: #6B64F2;" onclick="printCurrentData()">
                                <i class="fas fa-print me-1"></i> Print
                            </button>
                        </div>

                        <!-- JavaScript for Print Functionality -->
                        <script>
                            const trackingId = '<?php echo isset($tracking_result) ? $tracking_result['tracking_id'] : ''; ?>';
                            
                            // Function to get fresh data and print
                            function refreshAndPrint() {
                                if (!trackingId) return;
                                
                                const refreshBtn = document.getElementById('refreshPrintBtn');
                                const originalContent = refreshBtn.innerHTML;
                                
                                // Show loading state
                                refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Getting Latest Data...';
                                refreshBtn.disabled = true;
                                
                                // Create hidden iframe to fetch latest data
                                const iframe = document.createElement('iframe');
                                iframe.style.display = 'none';
                                iframe.src = 'track.php?tracking_id=' + encodeURIComponent(trackingId) + '&t=' + Date.now();
                                
                                iframe.onload = function() {
                                    try {
                                        // Get fresh data from iframe
                                        const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
                                        const freshData = iframeDoc.getElementById('printableArea');
                                        
                                        if (freshData) {
                                            // Print the fresh data immediately
                                            printLatestData(freshData.innerHTML);
                                        } else {
                                            alert('Could not fetch latest data. Printing current data instead.');
                                            printCurrentData();
                                        }
                                    } catch (e) {
                                        alert('Error getting latest data. Printing current data instead.');
                                        printCurrentData();
                                    }
                                    
                                    // Reset button
                                    refreshBtn.innerHTML = originalContent;
                                    refreshBtn.disabled = false;
                                    
                                    // Remove iframe
                                    document.body.removeChild(iframe);
                                };
                                
                                iframe.onerror = function() {
                                    alert('Failed to get latest data. Printing current data instead.');
                                    printCurrentData();
                                    refreshBtn.innerHTML = originalContent;
                                    refreshBtn.disabled = false;
                                    document.body.removeChild(iframe);
                                };
                                
                                document.body.appendChild(iframe);
                            }
                            
                            // Function to print current data on page
                            function printCurrentData() {
                                const printContents = document.getElementById('printableArea').innerHTML;
                                printLatestData(printContents);
                            }
                            
                            // Enhanced print function that always shows latest data
                            function printLatestData(contentToPrint) {
                                // Create print window with fresh content
                                const printWindow = window.open('', '_blank', 'width=800,height=600');
                                
                                const printContent = `
                                    <!DOCTYPE html>
                                    <html>
                                    <head>
                                        <title>Shipment Tracking - ${trackingId}</title>
                                        <style>
                                            body { 
                                                font-family: Arial, sans-serif; 
                                                margin: 20px; 
                                                color: #333; 
                                                line-height: 1.6;
                                            }
                                            .print-header { 
                                                text-align: center; 
                                                margin-bottom: 30px; 
                                                border-bottom: 2px solid #333; 
                                                padding-bottom: 20px; 
                                            }
                                            .print-header h1 { 
                                                margin: 0; 
                                                color: #333; 
                                                font-size: 24px;
                                            }
                                            .print-header p { 
                                                margin: 5px 0; 
                                                font-size: 14px; 
                                                color: #666;
                                            }
                                            .tracking-number-display {
                                                background: #f8f9fa;
                                                padding: 15px;
                                                border-radius: 5px;
                                                margin-bottom: 20px;
                                                text-align: center;
                                                font-size: 18px;
                                                font-weight: bold;
                                            }
                                            .tracking-details {
                                                margin-bottom: 30px;
                                            }
                                            .tracking-details h5 {
                                                color: #333;
                                                border-bottom: 1px solid #ddd;
                                                padding-bottom: 5px;
                                                margin-bottom: 15px;
                                            }
                                            .tracking-details p {
                                                margin: 8px 0;
                                                font-size: 14px;
                                            }
                                            .current-status {
                                                background: #28a745;
                                                color: white;
                                                padding: 10px;
                                                border-radius: 5px;
                                                text-align: center;
                                                font-weight: bold;
                                                font-size: 16px;
                                            }
                                            .timeline-item {
                                                margin-bottom: 20px;
                                                border-left: 3px solid #007bff;
                                                padding-left: 15px;
                                                page-break-inside: avoid;
                                            }
                                            .timeline-item.latest {
                                                border-left-color: #28a745;
                                                background: #f8fff9;
                                                padding: 10px 15px;
                                                border-radius: 5px;
                                            }
                                            .timeline-content h6 {
                                                margin: 0 0 5px 0;
                                                color: #333;
                                                font-size: 16px;
                                            }
                                            .timeline-content p {
                                                margin: 0 0 8px 0;
                                                color: #666;
                                                font-size: 14px;
                                            }
                                            .timeline-meta {
                                                font-size: 12px;
                                                color: #888;
                                                margin-top: 8px;
                                            }
                                            .timeline-remarks {
                                                background: #f8f9fa;
                                                padding: 8px;
                                                border-radius: 3px;
                                                margin-top: 8px;
                                                font-size: 13px;
                                            }
                                            .badge {
                                                background: #28a745;
                                                color: white;
                                                padding: 3px 8px;
                                                border-radius: 3px;
                                                font-size: 12px;
                                                font-weight: bold;
                                            }
                                            .alert, .btn, .no-print {
                                                display: none !important;
                                            }
                                            .row { 
                                                display: flex; 
                                                flex-wrap: wrap; 
                                            }
                                            .col-md-6 { 
                                                width: 50%; 
                                                padding: 0 10px; 
                                            }
                                            @media print {
                                                body { margin: 0; }
                                                .print-header { margin-bottom: 20px; }
                                            }
                                        </style>
                                    </head>
                                    <body>
                                        <div class="print-header">
                                            <h1>ZTC Courier - Shipment Tracking</h1>
                                            <p><strong>Tracking ID:</strong> ${trackingId}</p>
                                            <p><strong>Generated:</strong> ${new Date().toLocaleString()}</p>
                                            <p><strong>Status:</strong> Latest Updated Information</p>
                                        </div>
                                        ${contentToPrint}
                                    </body>
                                    </html>
                                `;
                                
                                printWindow.document.write(printContent);
                                printWindow.document.close();
                                
                                // Wait for content to load then print
                                printWindow.onload = function() {
                                    printWindow.focus();
                                    printWindow.print();
                                    printWindow.close();
                                };
                            }
                        </script>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include_once 'footer.php'; ?>