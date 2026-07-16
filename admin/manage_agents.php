<?php
require_once 'includes/config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$success_message = '';
$error_message = '';

// Get all branches for dropdown
$stmt = $conn->prepare("SELECT id, name FROM branches ORDER BY name");
$stmt->execute();
$branches = $stmt->get_result();

// Handle agent creation
if (isset($_POST['create_agent'])) {
    try {
        // Start transaction
        $conn->begin_transaction();

        // Get form data
        $first_name = trim($_POST['first_name']);
        $last_name = trim($_POST['last_name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $branch_id = $_POST['branch_id'];
        $password = 'agent123'; // Default password

        // Validate inputs
        if (empty($first_name) || empty($last_name) || empty($email) || empty($phone) || empty($branch_id)) {
            throw new Exception("All fields are required");
        }

        if (!preg_match("/^[a-zA-Z ]{3,}$/", $first_name)) {
            throw new Exception("First name must be at least 3 characters and contain only letters");
        }

        if (!preg_match("/^[a-zA-Z ]{3,}$/", $last_name)) {
            throw new Exception("Last name must be at least 3 characters and contain only letters");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }

        if (!preg_match("/^[0-9]{11}$/", $phone)) {
            throw new Exception("Phone must be 11 digits");
        }

        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            throw new Exception("Email already exists");
        }

        // Insert user record
        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, phone, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $first_name, $last_name, $email, $phone, $password);
        $stmt->execute();
        $user_id = $conn->insert_id;

        // Insert agent record
        $stmt = $conn->prepare("INSERT INTO agents (user_id, branch_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $user_id, $branch_id);
        $stmt->execute();

        // Commit transaction
        $conn->commit();

        $success_message = "Agent created successfully";
        // Refresh the page to show the new agent
        header("Location: manage_agents.php");
        exit();
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        $error_message = "Error creating agent: " . $e->getMessage();
    }
}

// Handle agent update
if (isset($_POST['update_agent'])) {
    try {
        // Start transaction
        $conn->begin_transaction();

        // Get form data
        $agent_id = $_POST['agent_id'];
        $first_name = trim($_POST['first_name']);
        $last_name = trim($_POST['last_name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $branch_id = $_POST['branch_id'];

        // Validate inputs
        if (empty($first_name) || empty($last_name) || empty($email) || empty($phone) || empty($branch_id)) {
            throw new Exception("All fields are required");
        }

        if (!preg_match("/^[a-zA-Z ]{3,}$/", $first_name)) {
            throw new Exception("First name must be at least 3 characters and contain only letters");
        }

        if (!preg_match("/^[a-zA-Z ]{3,}$/", $last_name)) {
            throw new Exception("Last name must be at least 3 characters and contain only letters");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }

        if (!preg_match("/^[0-9]{11}$/", $phone)) {
            throw new Exception("Phone must be 11 digits");
        }

        // Get user_id for this agent
        $stmt = $conn->prepare("SELECT user_id FROM agents WHERE id = ?");
        $stmt->bind_param("i", $agent_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user_id = $result->fetch_assoc()['user_id'];

        // Check if email is being changed to one that already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->bind_param("si", $email, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            throw new Exception("Email already exists");
        }

        // Update user record
        $stmt = $conn->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $first_name, $last_name, $email, $phone, $user_id);
        $stmt->execute();

        // Update agent record
        $stmt = $conn->prepare("UPDATE agents SET branch_id = ? WHERE id = ?");
        $stmt->bind_param("ii", $branch_id, $agent_id);
        $stmt->execute();

        // Commit transaction
        $conn->commit();

        $success_message = "Agent updated successfully";
        // Refresh the page to show updated data
        header("Location: manage_agents.php");
        exit();
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        $error_message = "Error updating agent: " . $e->getMessage();
    }
}

// Handle agent deletion
if (isset($_GET['delete']) && isset($_GET['id'])) {
    try {
        $agent_id = $_GET['id'];

        // Start transaction
        $conn->begin_transaction();

        // Get user_id for this agent
        $stmt = $conn->prepare("SELECT user_id FROM agents WHERE id = ?");
        $stmt->bind_param("i", $agent_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user_id = $result->fetch_assoc()['user_id'];

            // Delete agent record
            $stmt = $conn->prepare("DELETE FROM agents WHERE id = ?");
            $stmt->bind_param("i", $agent_id);
            $stmt->execute();

            // Delete user record
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();

            // Commit transaction
            $conn->commit();

            $success_message = "Agent deleted successfully";
            // Refresh the page
            header("Location: manage_agents.php");
            exit();
        } else {
            throw new Exception("Agent not found");
        }
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        $error_message = "Error deleting agent: " . $e->getMessage();
    }
}

// Handle agent status update
if (isset($_GET['toggle_status']) && isset($_GET['id'])) {
    $agent_id = $_GET['id'];
    $current_status = $_GET['current_status'];
    $new_status = ($current_status == 'active') ? 'inactive' : 'active';

    $stmt = $conn->prepare("UPDATE agents SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $agent_id);

    if ($stmt->execute()) {
        $success_message = "Agent status updated successfully";
        // Refresh the page
        header("Location: manage_agents.php");
        exit();
    } else {
        $error_message = "Error updating agent status";
    }
}

// Search functionality
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if (!empty($search)) {
    $search_param = "%$search%";
    $stmt = $conn->prepare("SELECT a.*, u.first_name, u.last_name, u.email, u.phone, b.name as branch_name 
                          FROM agents a 
                          JOIN users u ON a.user_id = u.id 
                          JOIN branches b ON a.branch_id = b.id 
                          WHERE u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ? OR u.phone LIKE ? OR b.name LIKE ?
                          ORDER BY a.created_at DESC");
    $stmt->bind_param("sssss", $search_param, $search_param, $search_param, $search_param, $search_param);
} else {
    $stmt = $conn->prepare("SELECT a.*, u.first_name, u.last_name, u.email, u.phone, b.name as branch_name 
                          FROM agents a 
                          JOIN users u ON a.user_id = u.id 
                          JOIN branches b ON a.branch_id = b.id 
                          ORDER BY a.created_at DESC");
}
$stmt->execute();
$agents = $stmt->get_result();

include 'includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6>Manage Agents</h6>
                    <div class="d-flex">
                    <form class="me-2" method="GET" action="">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search agents..." name="search" value="<?php echo htmlspecialchars($search); ?>">
                                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> </button>
                                <?php if(isset($_GET['search'])): ?>
                                    <a href="manage_agents.php" class="btn btn-outline-secondary"><i class="fas fa-times"></i></a>
                                <?php endif; ?>
                            </div>
                        </form>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addAgentModal">Add New Agent</button>
                    </div>
                </div> <br>
                <div class="card-body px-0 pt-0 pb-2">
                    <?php if ($success_message): ?>
                        <div class="alert alert-success mx-4 mt-3" role="alert">
                            <?php echo $success_message; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($error_message): ?>
                        <div class="alert alert-danger mx-4 mt-3" role="alert">
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Agent</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Branch</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Contact</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Created At</th>
                                    <th class="text-secondary opacity-7">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($agents->num_rows > 0): ?>
                                    <?php while ($agent = $agents->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0 text-sm"><?php echo htmlspecialchars($agent['first_name'] . ' ' . $agent['last_name']); ?></h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0"><?php echo htmlspecialchars($agent['branch_name']); ?></p>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0"><?php echo htmlspecialchars($agent['email']); ?></p>
                                                <p class="text-xs text-secondary mb-0"><?php echo htmlspecialchars($agent['phone']); ?></p>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?php echo $agent['status'] == 'active' ? 'success' : 'secondary'; ?> text-white">
                                                    <?php echo ucfirst($agent['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0"><?php echo date('M d, Y', strtotime($agent['created_at'])); ?></p>
                                            </td>
                                            <td>
                                                <div class="d-flex">
                                                    <a href="#" class="btn btn-sm btn-info me-2" data-bs-toggle="modal" data-bs-target="#editAgentModal"
                                                        onclick="setEditData('<?php echo $agent['id']; ?>', '<?php echo htmlspecialchars(addslashes($agent['first_name'])); ?>', 
                                                        '<?php echo htmlspecialchars(addslashes($agent['last_name'])); ?>', '<?php echo htmlspecialchars($agent['phone']); ?>', 
                                                        '<?php echo $agent['branch_id']; ?>', '<?php echo htmlspecialchars($agent['email']); ?>')">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="?toggle_status=1&id=<?php echo $agent['id']; ?>&current_status=<?php echo $agent['status']; ?>"
                                                        class="btn btn-sm btn-<?php echo $agent['status'] == 'active' ? 'warning' : 'success'; ?> me-2"
                                                        data-toggle="tooltip" data-original-title="Toggle status">
                                                        <i class="fas fa-<?php echo $agent['status'] == 'active' ? 'ban' : 'check'; ?>"></i>
                                                    </a>
                                                    <a href="?delete=1&id=<?php echo $agent['id']; ?>" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Are you sure you want to delete this agent?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4">No agents found</td>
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

<!-- Add Agent Modal -->
<div class="modal fade" id="addAgentModal" tabindex="-1" role="dialog" aria-labelledby="addAgentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addAgentModalLabel">Add New Agent</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="post" action="" id="addAgentForm">
                    <div class="form-group mb-3">
                        <label for="first_name">First Name</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" required>
                        <small class="text-danger d-none" id="first_name_error">Must be at least 3 letters (no numbers)</small>
                    </div>

                    <div class="form-group mb-3">
                        <label for="last_name">Last Name</label>
                        <input type="text" class="form-control" id="last_name" name="last_name" required>
                        <small class="text-danger d-none" id="last_name_error">Must be at least 3 letters (no numbers)</small>
                    </div>

                    <div class="form-group mb-3">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                        <small class="text-danger d-none" id="email_error">Please enter a valid email</small>
                    </div>

                    <div class="form-group mb-3">
                        <label for="phone">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" required>
                        <small class="text-danger d-none" id="phone_error">Must be 11 digits (numbers only)</small>
                    </div>

                    <div class="form-group mb-3">
                        <label for="branch_id">Branch</label>
                        <select class="form-control" id="branch_id" name="branch_id" required>
                            <option value="">Select Branch</option>
                            <?php
                            // Reset the result pointer
                            $branches->data_seek(0);
                            while ($branch = $branches->fetch_assoc()):
                            ?>
                                <option value="<?php echo $branch['id']; ?>"><?php echo htmlspecialchars($branch['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="create_agent" class="btn btn-primary" id="create_agent_btn">Create Agent</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Agent Modal -->
<div class="modal fade" id="editAgentModal" tabindex="-1" role="dialog" aria-labelledby="editAgentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editAgentModalLabel">Edit Agent</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="post" action="" id="editAgentForm">
                    <input type="hidden" id="edit_agent_id" name="agent_id">

                    <div class="form-group mb-3">
                        <label for="edit_first_name">First Name</label>
                        <input type="text" class="form-control" id="edit_first_name" name="first_name" required>
                        <small class="text-danger d-none" id="edit_first_name_error">Must be at least 3 letters (no numbers)</small>
                    </div>

                    <div class="form-group mb-3">
                        <label for="edit_last_name">Last Name</label>
                        <input type="text" class="form-control" id="edit_last_name" name="last_name" required>
                        <small class="text-danger d-none" id="edit_last_name_error">Must be at least 3 letters (no numbers)</small>
                    </div>

                    <div class="form-group mb-3">
                        <label for="edit_email">Email</label>
                        <input type="email" class="form-control" id="edit_email" name="email" required>
                        <small class="text-danger d-none" id="edit_email_error">Please enter a valid email</small>
                    </div>

                    <div class="form-group mb-3">
                        <label for="edit_phone">Phone</label>
                        <input type="text" class="form-control" id="edit_phone" name="phone" required>
                        <small class="text-danger d-none" id="edit_phone_error">Must be 11 digits (numbers only)</small>
                    </div>

                    <div class="form-group mb-3">
                        <label for="edit_branch_id">Branch</label>
                        <select class="form-control" id="edit_branch_id" name="branch_id" required>
                            <option value="">Select Branch</option>
                            <?php
                            // Reset the result pointer
                            $branches->data_seek(0);
                            while ($branch = $branches->fetch_assoc()):
                            ?>
                                <option value="<?php echo $branch['id']; ?>"><?php echo htmlspecialchars($branch['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="update_agent" class="btn btn-primary" id="update_agent_btn">Update Agent</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function setEditData(id, firstName, lastName, phone, branchId, email) {
        document.getElementById('edit_agent_id').value = id;
        document.getElementById('edit_first_name').value = firstName;
        document.getElementById('edit_last_name').value = lastName;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_phone').value = phone;
        document.getElementById('edit_branch_id').value = branchId;
    }

    // Validation for add agent form
    document.getElementById('first_name').addEventListener('input', function() {
        validateNameField(this, 'first_name_error');
    });

    document.getElementById('last_name').addEventListener('input', function() {
        validateNameField(this, 'last_name_error');
    });

    document.getElementById('email').addEventListener('input', function() {
        validateEmailField(this, 'email_error');
    });

    document.getElementById('phone').addEventListener('input', function() {
        validatePhoneField(this, 'phone_error');
    });

    // Validation for edit agent form
    document.getElementById('edit_first_name').addEventListener('input', function() {
        validateNameField(this, 'edit_first_name_error');
    });

    document.getElementById('edit_last_name').addEventListener('input', function() {
        validateNameField(this, 'edit_last_name_error');
    });

    document.getElementById('edit_email').addEventListener('input', function() {
        validateEmailField(this, 'edit_email_error');
    });

    document.getElementById('edit_phone').addEventListener('input', function() {
        validatePhoneField(this, 'edit_phone_error');
    });

    function validateNameField(field, errorId) {
        const errorElement = document.getElementById(errorId);
        const value = field.value.trim();
        
        if (/^[a-zA-Z ]{3,}$/.test(value)) {
            field.style.borderColor = '#28a745'; // green
            errorElement.classList.add('d-none');
        } else {
            field.style.borderColor = '#dc3545'; // red
            errorElement.classList.remove('d-none');
        }
    }

    function validateEmailField(field, errorId) {
        const errorElement = document.getElementById(errorId);
        const isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value.trim());
        
        field.style.borderColor = isValid ? '#28a745' : '#dc3545';
        errorElement.classList.toggle('d-none', isValid);
    }

    function validatePhoneField(field, errorId) {
        const errorElement = document.getElementById(errorId);
        const value = field.value.trim();
        
        // Remove non-numeric characters
        if (/[^0-9]/.test(value)) {
            field.value = value.replace(/[^0-9]/g, '');
        }
        
        const isComplete = field.value.length === 11;
        field.style.borderColor = isComplete ? '#28a745' : '#dc3545';
        errorElement.classList.toggle('d-none', isComplete);
    }

    // Form submission validation
    document.getElementById('addAgentForm').addEventListener('submit', function(e) {
        if (!validateForm('addAgentForm')) {
            e.preventDefault();
        }
    });

    document.getElementById('editAgentForm').addEventListener('submit', function(e) {
        if (!validateForm('editAgentForm')) {
            e.preventDefault();
        }
    });

    function validateForm(formId) {
        const form = document.getElementById(formId);
        let isValid = true;
        
        // Validate name fields
        const firstName = form.querySelector('input[name="first_name"]');
        if (!/^[a-zA-Z ]{3,}$/.test(firstName.value.trim())) {
            isValid = false;
        }
        
        const lastName = form.querySelector('input[name="last_name"]');
        if (!/^[a-zA-Z ]{3,}$/.test(lastName.value.trim())) {
            isValid = false;
        }
        
        // Validate email
        const email = form.querySelector('input[name="email"]');
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
            isValid = false;
        }
        
        // Validate phone
        const phone = form.querySelector('input[name="phone"]');
        if (!/^[0-9]{11}$/.test(phone.value.trim())) {
            isValid = false;
        }
        
        return isValid;
    }
</script>

<?php include 'includes/footer.php'; ?>