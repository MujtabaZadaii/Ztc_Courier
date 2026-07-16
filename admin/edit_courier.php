<?php
require_once 'includes/config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Get all branches for dropdown
$stmt = $conn->prepare("SELECT id, name FROM branches ORDER BY name");
$stmt->execute();
$branches = $stmt->get_result();

$success_message = '';
$error_message = '';
$courier = null;

// Check if courier ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $error_message = "No courier ID provided.";
} else {
    $courier_id = $_GET['id'];
    
    // Get courier details
    $stmt = $conn->prepare("SELECT * FROM couriers WHERE id = ?");
    $stmt->bind_param("i", $courier_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $courier = $result->fetch_assoc();
    } else {
        $error_message = "Courier not found.";
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $courier) {
    try {
        // Start transaction
        $conn->begin_transaction();
        
        // Get form data
        $branch_id = $_POST['branch_id'];
        
        // Check if the selected branch has an agent assigned
        $agent_check = $conn->prepare("SELECT COUNT(*) as agent_count FROM agents WHERE branch_id = ?");
        $agent_check->bind_param("i", $branch_id);
        $agent_check->execute();
        $agent_result = $agent_check->get_result();
        $agent_count = $agent_result->fetch_assoc()['agent_count'];
        
        if ($agent_count == 0) {
            // No agent assigned to this branch
            $conn->rollback();
            $_SESSION['error_message'] = "The selected branch has no agent assigned. Please create an agent for this branch first.";
            header("Location: manage_agents.php");
            exit();
        }
        
        $sender_name = $_POST['sender_name'];
        $sender_email = $_POST['sender_email'];
        $sender_phone = $_POST['sender_phone'];
        $sender_address = $_POST['sender_address'];
        $receiver_name = $_POST['receiver_name'];
        $receiver_email = $_POST['receiver_email'];
        $receiver_phone = $_POST['receiver_phone'];
        $receiver_address = $_POST['receiver_address'];
        $package_description = $_POST['package_description'];
        $weight = $_POST['weight'];
        $price = $_POST['weight'] * 1000; // Calculate price automatically
        $status = $_POST['status'];
        
        // Update courier record
        $stmt = $conn->prepare("UPDATE couriers SET 
                              branch_id = ?, 
                              sender_name = ?, 
                              sender_email = ?, 
                              sender_phone = ?, 
                              sender_address = ?, 
                              receiver_name = ?, 
                              receiver_email = ?, 
                              receiver_phone = ?, 
                              receiver_address = ?, 
                              package_description = ?, 
                              weight = ?, 
                              price = ?,
                              status = ? 
                              WHERE id = ?");
        
        $stmt->bind_param("isssssssssddsi", 
            $branch_id, 
            $sender_name, 
            $sender_email, 
            $sender_phone, 
            $sender_address, 
            $receiver_name, 
            $receiver_email, 
            $receiver_phone, 
            $receiver_address, 
            $package_description, 
            $weight, 
            $price,
            $status,
            $courier_id
        );
        
        $stmt->execute();
        
        // Add history record if status changed
        if ($status != $courier['status']) {
            $remarks = $_POST['remarks'] ?: "Status updated to " . ucfirst($status);
            
            $stmt = $conn->prepare("INSERT INTO courier_history (courier_id, status, remarks, updated_by_admin) 
                                  VALUES (?, ?, ?, ?)");
            $stmt->bind_param("issi", $courier_id, $status, $remarks, $_SESSION['user_id']);
            $stmt->execute();
            
            // Send email notifications
            include_once '../email_functions.php';
            sendCourierNotification($sender_email, $sender_name, $courier['tracking_id'], $status, 'sender');
            sendCourierNotification($receiver_email, $receiver_name, $courier['tracking_id'], $status, 'receiver');
        }
        
        // Commit transaction
        $conn->commit();
        
        $success_message = "Courier updated successfully.";
        
        // Refresh courier data
        $stmt = $conn->prepare("SELECT * FROM couriers WHERE id = ?");
        $stmt->bind_param("i", $courier_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $courier = $result->fetch_assoc();
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        $error_message = "Error updating courier: " . $e->getMessage();
    }
}

include 'includes/header.php';
?>


<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6>Edit Courier</h6>
                    <div>
                        <?php if ($courier): ?>
                            <a href="view_courier.php?id=<?php echo $courier['id']; ?>" class="btn btn-sm btn-info">View Details</a>
                            <a href="new_courier.php" class="btn btn-sm btn-primary">Create New Courier</a>
                        <?php else: ?>
                            <a href="new_courier.php" class="btn btn-sm btn-primary">Create New Courier</a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body">
                    <?php if ($success_message): ?>
                        <div class="alert alert-success"><?php echo $success_message; ?></div>
                    <?php endif; ?>
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger"><?php echo $error_message; ?></div>
                    <?php endif; ?>

                    <?php if ($courier): ?>
                        <div class="tracking-number-display mb-4">
                            <h5>Editing Courier: <span class="badge bg-primary"><?php echo htmlspecialchars($courier['tracking_id']); ?></span></h5>
                        </div>

                        <form method="post" onsubmit="return validateForm()">
                            <div class="row">
                                <!-- Sender Section -->
                                <div class="col-md-6">
                                    <h6 class="mb-3">Branch & Sender Information</h6>
                                    <div class="form-group mb-3">
                                        <label for="branch_id">Branch</label>
                                        <select class="form-control" id="branch_id" name="branch_id" required>
                                            <option value="">Select Branch</option>
                                            <?php $branches->data_seek(0); while ($branch = $branches->fetch_assoc()): ?>
                                                <option value="<?php echo $branch['id']; ?>" <?php echo ($branch['id'] == $courier['branch_id']) ? 'selected' : ''; ?>>
                                                    <?php echo $branch['name']; ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="sender_name">Sender Name</label>
                                        <input type="text" class="form-control" id="sender_name" name="sender_name" value="<?php echo htmlspecialchars($courier['sender_name']); ?>" required>
                                        <small class="text-danger" id="sender_name_error"></small>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="sender_email">Sender Email</label>
                                        <input type="email" class="form-control" id="sender_email" name="sender_email" value="<?php echo htmlspecialchars($courier['sender_email']); ?>" required>
                                        <small class="text-danger" id="sender_email_error"></small>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="sender_phone">Sender Phone</label>
                                        <input type="text" class="form-control" id="sender_phone" name="sender_phone" value="<?php echo htmlspecialchars($courier['sender_phone']); ?>" required>
                                        <small class="text-danger" id="sender_phone_error"></small>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="sender_address">Sender Address</label>
                                        <textarea class="form-control" id="sender_address" name="sender_address" rows="3" required><?php echo htmlspecialchars($courier['sender_address']); ?></textarea>
                                    </div>
                                </div>

                                <!-- Receiver Section -->
                                <div class="col-md-6">
                                    <h6 class="mb-3">Receiver & Package Information</h6>

                                    <div class="form-group mb-3">
                                        <label for="receiver_name">Receiver Name</label>
                                        <input type="text" class="form-control" id="receiver_name" name="receiver_name" value="<?php echo htmlspecialchars($courier['receiver_name']); ?>" required>
                                        <small class="text-danger" id="receiver_name_error"></small>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="receiver_email">Receiver Email</label>
                                        <input type="email" class="form-control" id="receiver_email" name="receiver_email" value="<?php echo htmlspecialchars($courier['receiver_email']); ?>" required>
                                        <small class="text-danger" id="receiver_email_error"></small>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="receiver_phone">Receiver Phone</label>
                                        <input type="text" class="form-control" id="receiver_phone" name="receiver_phone" value="<?php echo htmlspecialchars($courier['receiver_phone']); ?>" required>
                                        <small class="text-danger" id="receiver_phone_error"></small>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="receiver_address">Receiver Address</label>
                                        <textarea class="form-control" id="receiver_address" name="receiver_address" rows="3" required><?php echo htmlspecialchars($courier['receiver_address']); ?></textarea>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="package_description">Package Description</label>
                                        <textarea class="form-control" id="package_description" name="package_description" rows="2"><?php echo htmlspecialchars($courier['package_description']); ?></textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="weight">Weight (kg)</label>
                                                <input type="number" step="0.01" class="form-control" id="weight" name="weight" value="<?php echo htmlspecialchars($courier['weight']); ?>" required onchange="calculatePrice()">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="price">Price (Auto-calculated)</label>
                                                <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?php echo htmlspecialchars($courier['price']); ?>" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="status">Status</label>
                                        <select class="form-control" id="status" name="status" required>
                                            <?php 
                                            // Define the status sequence
                                            $status_sequence = ['pending', 'processed', 'in-transit', 'delivered'];
                                            $current_status = $courier['status'];
                                            $current_index = array_search($current_status, $status_sequence);
                                            
                                            // Only show current status and next status (if not at the end)
                                            echo "<option value=\"$current_status\" selected>" . ucfirst($current_status) . "</option>";
                                            
                                            // If not at the last status, show the next one
                                            if ($current_index < count($status_sequence) - 1) {
                                                $next_status = $status_sequence[$current_index + 1];
                                                echo "<option value=\"$next_status\">" . ucfirst($next_status) . "</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="remarks">Remarks (for status change)</label>
                                        <textarea class="form-control" id="remarks" name="remarks" rows="2"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end mt-4">
                                <a href="dashboard.php?id=<?php echo $courier['id']; ?>" class="btn btn-secondary me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary">Update Courier</button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function calculatePrice() {
        const weight = document.getElementById('weight').value;
        const price = weight * 1000;
        document.getElementById('price').value = price;
    }

    document.addEventListener('DOMContentLoaded', function() {
        calculatePrice();
    });

    function validateForm() {
        let isValid = true;

        // Helper function
        const showError = (id, message) => {
            document.getElementById(id).innerText = message;
        };

        const nameRegex = /^[A-Za-z ]{3,}$/;
        const phoneRegex = /^[0-9]{11}$/;
        const emailRegex = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;

        const fields = [
            { id: "sender_name", regex: nameRegex, error: "Only letters, min 3 characters", errId: "sender_name_error" },
            { id: "receiver_name", regex: nameRegex, error: "Only letters, min 3 characters", errId: "receiver_name_error" },
            { id: "sender_email", regex: emailRegex, error: "Must be a valid @gmail.com email", errId: "sender_email_error" },
            { id: "receiver_email", regex: emailRegex, error: "Must be a valid @gmail.com email", errId: "receiver_email_error" },
            { id: "sender_phone", regex: phoneRegex, error: "Must be 11 digits only", errId: "sender_phone_error" },
            { id: "receiver_phone", regex: phoneRegex, error: "Must be 11 digits only", errId: "receiver_phone_error" },
        ];

        fields.forEach(field => {
            const value = document.getElementById(field.id).value.trim();
            if (!field.regex.test(value)) {
                showError(field.errId, field.error);
                isValid = false;
            } else {
                showError(field.errId, "");
            }
        });

        return isValid;
    }
</script>


<?php include 'includes/footer.php'; ?>