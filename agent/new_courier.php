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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Start transaction
        $conn->begin_transaction();

        // Generate random tracking ID
        $tracking_id = 'ZTC-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));

        // Get form data - use agent's branch_id instead of form input
        $sender_name = $_POST['sender_name'];
        $sender_email = $_POST['sender_email'];
        $sender_phone = $_POST['sender_phone'];
        $sender_address = $_POST['sender_address'];
        $receiver_name = $_POST['receiver_name'];
        $receiver_email = $_POST['receiver_email'];
        $receiver_phone = $_POST['receiver_phone'];
        $receiver_address = $_POST['receiver_address'];
        $package_description = !empty($_POST['package_description']) ? $_POST['package_description'] : null;
        $weight = $_POST['weight'];

        // Calculate price automatically based on weight (1kg = 1000)
        $price = $weight * 1000;

        // Insert courier record - use agent's branch_id
        $stmt = $conn->prepare("INSERT INTO couriers (tracking_id, branch_id, sender_name, sender_email, 
                                sender_phone, sender_address, receiver_name, receiver_email, 
                                receiver_phone, receiver_address, package_description, weight, 
                                price, created_by) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        if ($stmt === false) {
            throw new Exception("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param(
            "sissssssssddii",
            $tracking_id,
            $branch_id, // Use agent's branch_id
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
            $_SESSION['user_id']
        );

        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }

        $courier_id = $conn->insert_id;

        // Add initial history record
        $stmt = $conn->prepare("INSERT INTO courier_history (courier_id, status, remarks, updated_by_agent) 
                              VALUES (?, 'pending', 'Courier booked', ?)");
        if ($stmt === false) {
            throw new Exception("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("ii", $courier_id, $_SESSION['user_id']);

        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }

        // Commit transaction
        $conn->commit();

        // Send email notifications
        include_once '../email_functions.php';
        sendCourierNotification($sender_email, $sender_name, $tracking_id, 'pending', 'sender');
        sendCourierNotification($receiver_email, $receiver_name, $tracking_id, 'pending', 'receiver');

        $success_message = "Courier created successfully with tracking ID: " . $tracking_id;
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        $error_message = "Error creating courier: " . $e->getMessage();
    }
}

include 'includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6>Create New Courier</h6>
                    <div>
                        <a href="dashboard.php" class="btn btn-sm btn-secondary">Back to Dashboard</a>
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

                    <form method="post" action="" id="courierForm">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="mb-3">Branch & Sender Information</h6>

                                <div class="form-group mb-3">
                                    <label for="branch_id">Branch</label>
                                    <select class="form-control" id="branch_id" name="branch_id" required>
                                        <?php while ($branch = $branches->fetch_assoc()): ?>
                                            <option value="<?php echo $branch['id']; ?>"><?php echo $branch['name']; ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="sender_name">Sender Name</label>
                                    <input type="text" class="form-control" id="sender_name" name="sender_name" required oninput="validateName(this)">
                                    <small class="text-danger d-none" id="sender_name_error">Only text add </small>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="sender_email">Sender Email</label>
                                    <input type="email" class="form-control" id="sender_email" name="sender_email" required oninput="validateEmail(this)">
                                    <small class="text-danger d-none" id="sender_email_error">Email must be valid and include @gmail.com</small>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="sender_phone">Sender Phone</label>
                                    <input type="text" class="form-control" id="sender_phone" name="sender_phone" required oninput="validatePhone(this)" maxlength="11">
                                    <small class="text-danger d-none" id="sender_phone_error">Phone must contain exactly 11 numbers</small>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="sender_address">Sender Address</label>
                                    <textarea class="form-control" id="sender_address" name="sender_address" rows="3" required></textarea>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h6 class="mb-3">Receiver & Package Information</h6>

                                <div class="form-group mb-3">
                                    <label for="receiver_name">Receiver Name</label>
                                    <input type="text" class="form-control" id="receiver_name" name="receiver_name" required oninput="validateName(this)">
                                    <small class="text-danger d-none" id="receiver_name_error">Only text add</small>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="receiver_email">Receiver Email</label>
                                    <input type="email" class="form-control" id="receiver_email" name="receiver_email" required oninput="validateEmail(this)">
                                    <small class="text-danger d-none" id="receiver_email_error">Email must be valid and include @gmail.com</small>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="receiver_phone">Receiver Phone</label>
                                    <input type="text" class="form-control" id="receiver_phone" name="receiver_phone" required oninput="validatePhone(this)" maxlength="11">
                                    <small class="text-danger d-none" id="receiver_phone_error">Phone must contain exactly 11 numbers</small>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="receiver_address">Receiver Address</label>
                                    <textarea class="form-control" id="receiver_address" name="receiver_address" rows="3" required></textarea>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="package_description">Package Description</label>
                                    <textarea class="form-control" id="package_description" name="package_description" rows="2"></textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="weight">Weight (kg)</label>
                                            <input type="number" step="0.01" class="form-control" id="weight" name="weight" required onchange="calculatePrice()">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="price">Price (Auto-calculated)</label>
                                            <input type="number" step="0.01" class="form-control" id="price" name="price" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary" id="submitBtn">Create Courier</button>
                        </div>
                    </form>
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
        const value = input.value;
        const errorElement = document.getElementById(input.id + '_error');
        
        // Regex: must start with letters, can have numbers after, no special chars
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
    document.getElementById('courierForm').addEventListener('submit', function(e) {
        // Validate all fields before submission
        const nameValid = validateName(document.getElementById('sender_name')) && 
                         validateName(document.getElementById('receiver_name'));
        
        const emailValid = validateEmail(document.getElementById('sender_email')) && 
                          validateEmail(document.getElementById('receiver_email'));
        
        const phoneValid = validatePhone(document.getElementById('sender_phone')) && 
                          validatePhone(document.getElementById('receiver_phone'));
        
        // No validation needed for package_description as it can be empty
        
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
    });
</script>

<?php include 'includes/footer.php'; ?>

<!-- Form HTML - modify the branch selection part -->
