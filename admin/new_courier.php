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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
            header("Location: dashboard.php");
            exit();
        }
        
        // Continue with the rest of the form processing
        // Generate random tracking ID
        $tracking_id = 'ZTC-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
        
        // Get form data
        $branch_id = $_POST['branch_id'];
        $sender_name = $_POST['sender_name'];
        $sender_email = $_POST['sender_email'];
        $sender_phone = $_POST['sender_phone'];
        $sender_address = $_POST['sender_address'];
        $receiver_name = $_POST['receiver_name'];
        $receiver_email = $_POST['receiver_email'];
        $receiver_phone = $_POST['receiver_phone'];
        $receiver_address = $_POST['receiver_address'];
        $package_description = $_POST['package_description']; // Remove the null check
        $weight = $_POST['weight'];
        
        // Calculate price automatically based on weight (1kg = 1000)
        $price = $weight * 1000;
        
        // Insert courier record
        // Insert courier record
        $stmt = $conn->prepare("INSERT INTO couriers (tracking_id, branch_id, sender_name, sender_email, 
                                sender_phone, sender_address, receiver_name, receiver_email, 
                                receiver_phone, receiver_address, package_description, weight, 
                                price, created_by) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        if ($stmt === false) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        $stmt->bind_param("sissssssssddii", 
            $tracking_id, 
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
            $_SESSION['user_id']
        );
        
        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }
        
        $courier_id = $conn->insert_id;
        
        // Add initial history record
        $stmt = $conn->prepare("INSERT INTO courier_history (courier_id, status, remarks, updated_by_admin) 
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
                    <a href="dashboard.php" class="btn btn-sm btn-secondary">Back to Dashboard</a>
                </div>
                <div class="card-body">
                    <?php if ($success_message): ?>
                        <div class="alert alert-success"><?php echo $success_message; ?></div>
                    <?php endif; ?>
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger"><?php echo $error_message; ?></div>
                    <?php endif; ?>

                    <form method="post" action="" id="courierForm" novalidate>
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="mb-3">Branch & Sender Information</h6>

                                <div class="form-group mb-3">
                                    <label for="branch_id">Branch</label>
                                    <select class="form-control" id="branch_id" name="branch_id" required>
                                        <option value="">Select Branch</option>
                                        <?php while ($branch = $branches->fetch_assoc()): ?>
                                            <option value="<?php echo $branch['id']; ?>"><?php echo $branch['name']; ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="sender_name">Sender Name</label>
                                    <input type="text" class="form-control" id="sender_name" name="sender_name" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="sender_email">Sender Email</label>
                                    <input type="email" class="form-control" id="sender_email" name="sender_email" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="sender_phone">Sender Phone</label>
                                    <input type="text" class="form-control" id="sender_phone" name="sender_phone" required>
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
                                    <input type="text" class="form-control" id="receiver_name" name="receiver_name" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="receiver_email">Receiver Email</label>
                                    <input type="email" class="form-control" id="receiver_email" name="receiver_email" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="receiver_phone">Receiver Phone</label>
                                    <input type="text" class="form-control" id="receiver_phone" name="receiver_phone" required>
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
                            <button type="submit" class="btn btn-primary">Create Courier</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Validation Script -->
<script>
function validateField(input, regex, errorMsg) {
    const value = input.value.trim();
    const valid = regex.test(value);

    input.classList.remove("is-invalid", "is-valid");
    if (!valid) {
        input.classList.add("is-invalid");
        if (!input.nextElementSibling || !input.nextElementSibling.classList.contains("invalid-feedback")) {
            const div = document.createElement("div");
            div.className = "invalid-feedback";
            div.innerText = errorMsg;
            input.parentNode.appendChild(div);
        }
    } else {
        input.classList.add("is-valid");
        if (input.nextElementSibling && input.nextElementSibling.classList.contains("invalid-feedback")) {
            input.nextElementSibling.remove();
        }
    }

    return valid;
}

document.getElementById("courierForm").addEventListener("submit", function (e) {
    const nameRegex = /^[A-Za-z\s]{3,25}$/;
    const emailRegex = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
    const phoneRegex = /^\d{11}$/;

    let isValid = true;

    isValid &= validateField(sender_name, nameRegex, "Only letters allowed (min 3)");
    isValid &= validateField(receiver_name, nameRegex, "Only letters allowed (min 3)");
    isValid &= validateField(sender_email, emailRegex, "Must be a valid Gmail address");
    isValid &= validateField(receiver_email, emailRegex, "Must be a valid Gmail address");
    isValid &= validateField(sender_phone, phoneRegex, "Only 11 digits allowed");
    isValid &= validateField(receiver_phone, phoneRegex, "Only 11 digits allowed");

    if (!isValid) e.preventDefault();
});

// Live validation
["sender_name", "receiver_name", "sender_email", "receiver_email", "sender_phone", "receiver_phone"].forEach(id => {
    document.getElementById(id).addEventListener("input", () => {
        const regexes = {
            sender_name: /^[A-Za-z\s]{3,25}$/,
            receiver_name: /^[A-Za-z\s]{3,25}$/,
            sender_email: /^[a-zA-Z0-9._%+-]+@gmail\.com$/,
            receiver_email: /^[a-zA-Z0-9._%+-]+@gmail\.com$/,
            sender_phone: /^\d{11}$/,
            receiver_phone: /^\d{11}$/
        };
        const messages = {
            sender_name: "Only letters allowed (min 3)",
            receiver_name: "Only letters allowed (min 3)",
            sender_email: "Must be a valid Gmail address",
            receiver_email: "Must be a valid Gmail address",
            sender_phone: "Only 11 digits allowed",
            receiver_phone: "Only 11 digits allowed"
        };

        const input = document.getElementById(id);
        validateField(input, regexes[id], messages[id]);
    });
});
function calculatePrice() {
        const weight = document.getElementById('weight').value;
        const price = weight * 1000;
        document.getElementById('price').value = price;
    }
    
    // Calculate price on page load if weight is already set
    document.addEventListener('DOMContentLoaded', function() {
        calculatePrice();
    });
</script>



  
    



<?php include 'includes/footer.php'; ?>