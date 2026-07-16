<?php
require_once 'includes/config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['success_message'], $_SESSION['error_message']);

// Handle deletion
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $branch_id = $_GET['delete'];

    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM couriers WHERE branch_id = ?");
    $stmt->bind_param("i", $branch_id);
    $stmt->execute();
    $courier_count = $stmt->get_result()->fetch_assoc()['count'];

    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM agents WHERE branch_id = ?");
    $stmt->bind_param("i", $branch_id);
    $stmt->execute();
    $agent_count = $stmt->get_result()->fetch_assoc()['count'];

    if ($courier_count > 0 || $agent_count > 0) {
        $_SESSION['error_message'] = "Cannot delete branch with assigned couriers or agents.";
    } else {
        $stmt = $conn->prepare("DELETE FROM branches WHERE id = ?");
        $stmt->bind_param("i", $branch_id);
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Branch deleted successfully.";
        } else {
            $_SESSION['error_message'] = "Error deleting branch: " . $conn->error;
        }
    }
    header("Location: manage_branches.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $location = trim($_POST['location']);
    $contact_number = trim($_POST['contact_number']);
    $email = trim($_POST['email']);

    if (empty($name) || empty($location) || empty($contact_number) || empty($email)) {
        $_SESSION['error_message'] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_message'] = "Invalid email format.";
    } elseif (!preg_match('/^[0-9]{7,15}$/', $contact_number)) {
        $_SESSION['error_message'] = "Contact number must be digits only (7-15).";
    } else {
        // Check for duplicate branch name or email
        $check_stmt = $conn->prepare("SELECT id FROM branches WHERE name = ? OR email = ?");
        $check_stmt->bind_param("ss", $name, $email);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if (isset($_POST['branch_id']) && !empty($_POST['branch_id'])) {
            // Update existing branch
            $branch_id = $_POST['branch_id'];
            $existing_branch = $result->fetch_assoc();
            
            if ($existing_branch && $existing_branch['id'] != $branch_id) {
                $_SESSION['error_message'] = "Branch name or email already exists.";
            } else {
                $stmt = $conn->prepare("UPDATE branches SET name = ?, location = ?, contact_number = ?, email = ? WHERE id = ?");
                $stmt->bind_param("ssssi", $name, $location, $contact_number, $email, $branch_id);
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = "Branch updated successfully.";
                } else {
                    $_SESSION['error_message'] = "Error updating branch: " . $conn->error;
                }
            }
        } else {
            // Add new branch
            if ($result->num_rows > 0) {
                $_SESSION['error_message'] = "Branch name or email already exists.";
            } else {
                $stmt = $conn->prepare("INSERT INTO branches (name, location, contact_number, email) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $name, $location, $contact_number, $email);
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = "Branch added successfully.";
                } else {
                    $_SESSION['error_message'] = "Error adding branch: " . $conn->error;
                }
            }
        }
    }
    header("Location: manage_branches.php");
    exit();
}

// Search functionality
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if (!empty($search)) {
    $search_term = "%$search%";
    $stmt = $conn->prepare("SELECT * FROM branches WHERE name LIKE ? OR location LIKE ? OR email LIKE ? ORDER BY name");
    $stmt->bind_param("sss", $search_term, $search_term, $search_term);
    $stmt->execute();
    $branches = $stmt->get_result();
} else {
    $branches = $conn->query("SELECT * FROM branches ORDER BY name");
}

$edit_branch = null;
if (isset($_GET['edit']) && !empty($_GET['edit'])) {
    $branch_id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM branches WHERE id = ?");
    $stmt->bind_param("i", $branch_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $edit_branch = $result->fetch_assoc();
    }
}

include 'includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6>Manage Branches</h6>
                    <div class="d-flex">
                        <form method="get" class="me-3">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search branches..." name="search" value="<?php echo htmlspecialchars($search); ?>">
                                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> </button>
                                <?php if(isset($_GET['search'])): ?>
                                    <a href="manage_branches.php" class="btn btn-outline-secondary"><i class="fas fa-times"></i></a>
                                <?php endif; ?>
                            </div>
                        </form>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#branchModal">Add New Branch</button>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <?php if ($success_message): ?>
                        <div class="alert alert-success alert-dismissible fade show mx-3" role="alert">
                            <?php echo $success_message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger alert-dismissible fade show mx-3" role="alert">
                            <?php echo $error_message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    
                    <div class="table-responsive p-3">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th>Branch Name</th>
                                    <th>Location</th>
                                    <th>Contact</th>
                                    <th>Email</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($branch = $branches->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($branch['name']); ?></td>
                                        <td><?php echo htmlspecialchars($branch['location']); ?></td>
                                        <td><?php echo htmlspecialchars($branch['contact_number']); ?></td>
                                        <td><?php echo htmlspecialchars($branch['email']); ?></td>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-outline-primary me-2" 
                                               data-bs-toggle="modal" data-bs-target="#branchModal"
                                               onclick="editBranch(
                                                   <?php echo $branch['id']; ?>,
                                                   '<?php echo htmlspecialchars($branch['name']); ?>',
                                                   '<?php echo htmlspecialchars($branch['location']); ?>',
                                                   '<?php echo htmlspecialchars($branch['contact_number']); ?>',
                                                   '<?php echo htmlspecialchars($branch['email']); ?>'
                                               )">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="#" class="btn btn-sm btn-outline-danger" 
                                               onclick="confirmDelete(<?php echo $branch['id']; ?>, '<?php echo htmlspecialchars($branch['name']); ?>')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                                <?php if ($branches->num_rows == 0): ?>
                                    <tr><td colspan="5" class="text-center">No branches found</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Branch Modal -->
<div class="modal fade" id="branchModal" tabindex="-1" aria-labelledby="branchModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="branchModalLabel">Add New Branch</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="post" action="" id="branchForm">
                    <input type="hidden" name="branch_id" id="modalBranchId" value="">
                    
                    <div class="form-group mb-3">
                        <label for="modalName">Branch Name</label>
                        <input type="text" class="form-control" id="modalName" name="name" required>
                        <small class="text-danger d-none" id="name_error">Branch name is required.</small>
                    </div>

                    <div class="form-group mb-3">
                        <label for="modalLocation">Location</label>
                        <input type="text" class="form-control" id="modalLocation" name="location" required>
                        <small class="text-danger d-none" id="location_error">Location is required.</small>
                    </div>

                    <div class="form-group mb-3">
                        <label for="modalContact">Contact Number</label>
                        <input type="text" class="form-control" id="modalContact" name="contact_number" required>
                        <small class="text-danger d-none" id="contact_error">Digits only (7-15).</small>
                    </div>

                    <div class="form-group mb-3">
                        <label for="modalEmail">Email</label>
                        <input type="email" class="form-control" id="modalEmail" name="email" required>
                        <small class="text-danger d-none" id="email_error">Invalid email format.</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" form="branchForm" class="btn btn-primary">Save Branch</button>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, name) {
    if (confirm(`Are you sure you want to delete "${name}"?`)) {
        window.location.href = `manage_branches.php?delete=${id}`;
    }
}

function editBranch(id, name, location, contact, email) {
    document.getElementById('branchModalLabel').textContent = 'Edit Branch';
    document.getElementById('modalBranchId').value = id;
    document.getElementById('modalName').value = name;
    document.getElementById('modalLocation').value = location;
    document.getElementById('modalContact').value = contact;
    document.getElementById('modalEmail').value = email;
}

function resetModal() {
    document.getElementById('branchModalLabel').textContent = 'Add New Branch';
    document.getElementById('modalBranchId').value = '';
    document.getElementById('branchForm').reset();
}

document.getElementById('branchModal').addEventListener('hidden.bs.modal', function () {
    resetModal();
});

// Validation functions
function validateInput(input, condition, errorId) {
    const error = document.getElementById(errorId);
    if (!condition) {
        input.style.backgroundColor = "#f8d7da";
        error.classList.remove("d-none");
    } else {
        input.style.backgroundColor = "#ffffff";
        error.classList.add("d-none");
    }
}

document.getElementById('modalName').addEventListener('input', function () {
    validateInput(this, this.value.trim().length >= 3, 'name_error');
});

document.getElementById('modalLocation').addEventListener('input', function () {
    validateInput(this, this.value.trim().length >= 3, 'location_error');
});

document.getElementById('modalContact').addEventListener('input', function () {
    const regex = /^[0-9]{7,15}$/;
    validateInput(this, regex.test(this.value), 'contact_error');
});

document.getElementById('modalEmail').addEventListener('input', function () {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    validateInput(this, regex.test(this.value), 'email_error');
});

// Initialize modal for adding if edit parameter exists
<?php if (isset($_GET['edit'])): ?>
    window.addEventListener('DOMContentLoaded', (event) => {
        const editModal = new bootstrap.Modal(document.getElementById('branchModal'));
        editModal.show();
    });
<?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>