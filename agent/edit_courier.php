<?php
require_once 'includes/config.php';

// Check if user is logged in and is agent
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'agent') {
    header("Location: ../login.php");
    exit();
}

// Get branch ID from session
$branch_id = $_SESSION['branch_id'] ?? 0;

// Get branch details
$stmt = $conn->prepare("SELECT id, name FROM branches WHERE id = ?");
$stmt->bind_param("i", $branch_id);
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
    
    // Get courier details - only from agent's branch
    $stmt = $conn->prepare("SELECT * FROM couriers WHERE id = ? AND branch_id = ?");
    $stmt->bind_param("ii", $courier_id, $branch_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $courier = $result->fetch_assoc();
    } else {
        $error_message = "Courier not found or not in your branch.";
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $courier) {
    try {
        // Start transaction
        $conn->begin_transaction();
        
        // Get form data - use agent's branch_id instead of form input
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
        
        // Update courier record - keep branch_id unchanged
        $stmt = $conn->prepare("UPDATE couriers SET 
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
                              WHERE id = ? AND branch_id = ?");
        
        $stmt->bind_param("sssssssssddsii", 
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
            $courier_id,
            $branch_id // Ensure courier belongs to agent's branch
        );
        
        $stmt->execute();
        
        // Add history record if status changed
        if ($status != $courier['status']) {
            $remarks = $_POST['remarks'] ?: "Status updated to " . ucfirst($status);
            
            $stmt = $conn->prepare("INSERT INTO courier_history (courier_id, status, remarks, updated_by_agent) 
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
                            <a href="download_receipt.php?id=<?php echo $courier['id']; ?>" class="btn btn-sm btn-dark" target="_blank">Download Receipt</a>
                            <a href="new_courier.php" class="btn btn-sm btn-primary">Create New Courier</a>
                        <?php else: ?>
                            <a href="new_courier.php" class="btn btn-sm btn-primary">Create New Courier</a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body">
                    <?php if ($success_message): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $success_message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($courier): ?>
                        <div class="tracking-number-display mb-4">
                            <h5>Editing Courier: <span class="badge bg-primary"><?php echo htmlspecialchars($courier['tracking_id']); ?></span></h5>
                        </div>
                        
                        <form method="post" action="" id="editCourierForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="mb-3">Branch & Sender Information</h6>
                                    
                                    <div class="form-group mb-3">
                                        <label for="branch_id">Branch</label>
                                        <select class="form-control" id="branch_id" name="branch_id" required>
                                            <option value="">Select Branch</option>
                                            <?php 
                                            // Reset the result pointer
                                            $branches->data_seek(0);
                                            while ($branch = $branches->fetch_assoc()): 
                                            ?>
                                                <option value="<?php echo $branch['id']; ?>" <?php echo ($branch['id'] == $courier['branch_id']) ? 'selected' : ''; ?>>
                                                    <?php echo $branch['name']; ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group mb-3">
                                        <label for="sender_name">Sender Name</label>
                                        <input type="text" class="form-control" id="sender_name" name="sender_name" 
                                               value="<?php echo htmlspecialchars($courier['sender_name']); ?>" required
                                               oninput="validateName(this)">
                                        <small class="text-danger d-none" id="sender_name_error">Name must start with text and can include numbers only after text</small>
                                    </div>
                                    
                                    <div class="form-group mb-3">
                                        <label for="sender_email">Sender Email</label>
                                        <input type="email" class="form-control" id="sender_email" name="sender_email" 
                                               value="<?php echo htmlspecialchars($courier['sender_email']); ?>" required
                                               oninput="validateEmail(this)">
                                        <small class="text-danger d-none" id="sender_email_error">Email must be valid and include @gmail.com</small>
                                    </div>
                                    
                                    <div class="form-group mb-3">
                                        <label for="sender_phone">Sender Phone</label>
                                        <input type="text" class="form-control" id="sender_phone" name="sender_phone" 
                                               value="<?php echo htmlspecialchars($courier['sender_phone']); ?>" required
                                               oninput="validatePhone(this)" maxlength="11">
                                        <small class="text-danger d-none" id="sender_phone_error">Phone must contain exactly 11 numbers</small>
                                    </div>
                                    
                                    <div class="form-group mb-3">
                                        <label for="sender_address">Sender Address</label>
                                        <textarea class="form-control" id="sender_address" name="sender_address" rows="3" required><?php echo htmlspecialchars($courier['sender_address']); ?></textarea>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <h6 class="mb-3">Receiver & Package Information</h6>
                                    
                                    <div class="form-group mb-3">
                                        <label for="receiver_name">Receiver Name</label>
                                        <input type="text" class="form-control" id="receiver_name" name="receiver_name" 
                                               value="<?php echo htmlspecialchars($courier['receiver_name']); ?>" required
                                               oninput="validateName(this)">
                                        <small class="text-danger d-none" id="receiver_name_error">Name must start with text and can include numbers only after text</small>
                                    </div>
                                    
                                    <div class="form-group mb-3">
                                        <label for="receiver_email">Receiver Email</label>
                                        <input type="email" class="form-control" id="receiver_email" name="receiver_email" 
                                               value="<?php echo htmlspecialchars($courier['receiver_email']); ?>" required
                                               oninput="validateEmail(this)">
                                        <small class="text-danger d-none" id="receiver_email_error">Email must be valid and include @gmail.com</small>
                                    </div>
                                    
                                    <div class="form-group mb-3">
                                        <label for="receiver_phone">Receiver Phone</label>
                                        <input type="text" class="form-control" id="receiver_phone" name="receiver_phone" 
                                               value="<?php echo htmlspecialchars($courier['receiver_phone']); ?>" required
                                               oninput="validatePhone(this)" maxlength="11">
                                        <small class="text-danger d-none" id="receiver_phone_error">Phone must contain exactly 11 numbers</small>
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
                                                <input type="number" step="0.01" class="form-control" id="weight" name="weight" 
                                                       value="<?php echo htmlspecialchars($courier['weight']); ?>" required 
                                                       onchange="calculatePrice()">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="price">Price (Auto-calculated)</label>
                                                <input type="number" step="0.01" class="form-control" id="price" name="price" 
                                                       value="<?php echo htmlspecialchars($courier['price']); ?>" readonly>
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
                                <a href="view_courier.php?id=<?php echo $courier['id']; ?>" class="btn btn-secondary me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary" id="updateBtn">Update Courier</button>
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

    function validateName(input) {
    const value = input.value.trim(); // trim spaces
    const errorElement = document.getElementById(input.id + '_error');

    // Must start with letters, can contain numbers later, no special chars, min 3 chars
    const nameRegex = /^[a-zA-Z ]{3,}$/;

    if (value === '' || !nameRegex.test(value)) {
        input.style.borderColor = 'red';
        errorElement.classList.remove('d-none');
        return false;
    } else {
        input.style.borderColor = 'green';
        errorElement.classList.add('d-none');
        return true;
    }
}


    function validateEmail(input) {
        const value = input.value;
        const errorElement = document.getElementById(input.id + '_error');
        
        // Regex: must be a valid email ending with @gmail.com
        const emailRegex = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
        
        if (value === '' || !emailRegex.test(value)) {
            input.style.borderColor = 'red';
            errorElement.classList.remove('d-none');
            return false;
        } else {
            input.style.borderColor = 'green';
            errorElement.classList.add('d-none');
            return true;
        }
    }

    function validatePhone(input) {
        const value = input.value;
        const errorElement = document.getElementById(input.id + '_error');
        
        // Regex: must be exactly 11 digits
        const phoneRegex = /^\d{11}$/;
        
        if (value === '' || !phoneRegex.test(value)) {
            input.style.borderColor = 'red';
            errorElement.classList.remove('d-none');
            return false;
        } else {
            input.style.borderColor = 'green';
            errorElement.classList.add('d-none');
            return true;
        }
    }

    // Form submission validation
    document.getElementById('editCourierForm').addEventListener('submit', function(e) {
        // Validate all fields before submission
        const nameValid = validateName(document.getElementById('sender_name')) && 
                         validateName(document.getElementById('receiver_name'));
        
        const emailValid = validateEmail(document.getElementById('sender_email')) && 
                          validateEmail(document.getElementById('receiver_email'));
        
        const phoneValid = validatePhone(document.getElementById('sender_phone')) && 
                          validatePhone(document.getElementById('receiver_phone'));
        
        if (!nameValid || !emailValid || !phoneValid) {
            e.preventDefault();
            alert('Please correct the errors in the form before submitting.');
        }
    });

    // Calculate price on page load if weight is already set
    document.addEventListener('DOMContentLoaded', function() {
        calculatePrice();
        
        // Add event listeners for all validation fields
        document.getElementById('sender_name').addEventListener('blur', function() {
            validateName(this);
        });
        document.getElementById('receiver_name').addEventListener('blur', function() {
            validateName(this);
        });
        document.getElementById('sender_email').addEventListener('blur', function() {
            validateEmail(this);
        });
        document.getElementById('receiver_email').addEventListener('blur', function() {
            validateEmail(this);
        });
        document.getElementById('sender_phone').addEventListener('blur', function() {
            validatePhone(this);
        });
        document.getElementById('receiver_phone').addEventListener('blur', function() {
            validatePhone(this);
        });
        
        // Validate all fields initially
        validateName(document.getElementById('sender_name'));
        validateName(document.getElementById('receiver_name'));
        validateEmail(document.getElementById('sender_email'));
        validateEmail(document.getElementById('receiver_email'));
        validatePhone(document.getElementById('sender_phone'));
        validatePhone(document.getElementById('receiver_phone'));
    });
</script>

<?php include 'includes/footer.php'; ?>

