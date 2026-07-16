<?php
require_once 'includes/config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$success_message = '';
$error_message = '';

// Handle user deletion
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $user_id = (int)$_GET['delete'];
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Check if user is an agent before deleting
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM agents WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $is_agent = $stmt->get_result()->fetch_assoc()['count'] > 0;
        
        if ($is_agent) {
            throw new Exception("Cannot delete user because they are assigned as an agent. Please remove them from agents first.");
        }
        
        // Delete user
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        
        if ($stmt->affected_rows > 0) {
            $conn->commit();
            $success_message = "User deleted successfully";
        } 
    } catch (Exception $e) {
        $conn->rollback();
        $error_message = $e->getMessage();
    }
}

// Handle user update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user'])) {
    $user_id = (int)$_POST['user_id'];
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $user_type = sanitize($_POST['user_type']);
    
    // Validate inputs
    $errors = [];
    
    // Validate first name (at least 3 letters followed by optional numbers)
    if (empty($first_name) || !preg_match('/^[A-Za-z]{3,}[A-Za-z0-9]*$/', $first_name)) {
        $errors[] = "First name must contain at least 3 letters followed by optional numbers";
    }
    
    // Validate last name (at least 3 letters followed by optional numbers)
    if (empty($last_name) || !preg_match('/^[A-Za-z]{3,}[A-Za-z0-9]*$/', $last_name)) {
        $errors[] = "Last name must contain at least 3 letters followed by optional numbers";
    }
    
    // Validate email
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address";
    }
    
    // Validate phone (exactly 11 digits)
    if (empty($phone) || !preg_match('/^\d{11}$/', $phone)) {
        $errors[] = "Phone number must be exactly 11 digits";
    }
    
    // Ensure user type is 'user'
    if ($user_type !== 'user') {
        $user_type = 'user'; // Force user type to be 'user'
    }
    
    if (!empty($errors)) {
        $error_message = implode("<br>", $errors);
    } else {
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Check if email already exists for another user
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->bind_param("si", $email, $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                throw new Exception("Email already exists for another user");
            }
            
            // Update user
            $stmt = $conn->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ?, user_type = ? WHERE id = ?");
            $stmt->bind_param("sssssi", $first_name, $last_name, $email, $phone, $user_type, $user_id);
            $stmt->execute();
            
            $conn->commit();
            $success_message = "User updated successfully";
        } catch (Exception $e) {
            $conn->rollback();
            $error_message = "Error updating user: " . $e->getMessage();
        }
    }
}

// Get all users with pagination (excluding agents)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';
$search_condition = '';
$params = [];
$types = '';

// Base condition to exclude agents
$base_condition = "WHERE id NOT IN (SELECT user_id FROM agents)";

if (!empty($search)) {
    $search_condition = $base_condition . " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $search_param = "%$search%";
    $params = [$search_param, $search_param, $search_param, $search_param];
    $types = 'ssss';
} else {
    $search_condition = $base_condition;
}

// Count total users for pagination
$count_query = "SELECT COUNT(*) as total FROM users $search_condition";
$stmt = $conn->prepare($count_query);

if (!empty($search)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$total_users = $stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_users / $limit);

// Get users for current page
$query = "SELECT * FROM users $search_condition ORDER BY id DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($query);

if (!empty($search)) {
    $params[] = $limit;
    $params[] = $offset;
    $types .= 'ii';
    $stmt->bind_param($types, ...$params);
} else {
    $stmt->bind_param('ii', $limit, $offset);
}

$stmt->execute();
$users = $stmt->get_result();

include 'includes/header.php';
?>

<div class="container-fluid py-4">
    <?php if (!empty($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $success_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $error_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Manage Users</h5>
                    <div class="d-flex">
                        <form class="me-2" method="GET" action="">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search users..." name="search" value="<?php echo htmlspecialchars($search); ?>">
                                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> </button>
                                <?php if(isset($_GET['search'])): ?>
                                    <a href="manage_users.php" class="btn btn-outline-secondary"><i class="fas fa-times"></i></a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ID</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Email</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Phone</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">User Type</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Created At</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($users->num_rows > 0): ?>
                                    <?php while ($user = $users->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0 ps-3"><?php echo $user['id']; ?></p>
                                            </td>
                                            <td>
                                                <div class="d-flex px-3 py-1">
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0 text-sm"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0 ps-3"><?php echo htmlspecialchars($user['email']); ?></p>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0 ps-3"><?php echo htmlspecialchars($user['phone']); ?></p>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0 ps-3"><?php echo htmlspecialchars($user['user_type']); ?></p>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0 ps-3"><?php echo htmlspecialchars($user['created_at']); ?></p>
                                            </td>
                                            <td class="align-middle">
                                                <button type="button" class="btn btn-link text-secondary mb-0 edit-user-btn" 
                                                        data-user-id="<?php echo $user['id']; ?>">
                                                    <i class="fas fa-edit text-primary"></i>
                                                </button>
                                                <a href="manage_users.php?delete=<?php echo $user['id']; ?>" class="btn btn-link text-secondary mb-0" onclick="return confirm('Are you sure you want to delete this user?')">
                                                    <i class="fas fa-trash text-danger"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No users found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Page navigation" class="mt-4">
                            <ul class="pagination justify-content-center">
                                <?php if ($page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" aria-label="Previous">
                                            <span aria-hidden="true">&laquo;</span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                
                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                                
                                <?php if ($page < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" aria-label="Next">
                                            <span aria-hidden="true">&raquo;</span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Single Edit User Modal (Shared) -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="" id="editUserForm" class="needs-validation" novalidate>
          <input type="hidden" name="user_id" id="edit_user_id">

          <!-- First Name -->
          <div class="mb-3">
            <label for="first_name" class="form-label">First Name</label>
            <input type="text" class="form-control" id="first_name" name="first_name"
              pattern="^[A-Za-z]{3,}[A-Za-z0-9]*$" required>
            <div class="invalid-feedback">First name must contain at least 3 letters followed by optional numbers.</div>
          </div>

          <!-- Last Name -->
          <div class="mb-3">
            <label for="last_name" class="form-label">Last Name</label>
            <input type="text" class="form-control" id="last_name" name="last_name"
              pattern="^[A-Za-z]{3,}[A-Za-z0-9]*$" required>
            <div class="invalid-feedback">Last name must contain at least 3 letters followed by optional numbers.</div>
          </div>

          <!-- Email -->
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
            <div class="invalid-feedback">Please enter a valid email address.</div>
          </div>

          <!-- Phone -->
          <div class="mb-3">
            <label for="phone" class="form-label">Phone (11 digits)</label>
            <input type="text" class="form-control" id="phone" name="phone" pattern="^\d{11}$" required>
            <div class="invalid-feedback">Phone number must be exactly 11 digits.</div>
          </div>

          <!-- User Type -->
          <div class="mb-3">
            <label for="user_type" class="form-label">User Type</label>
            <select class="form-select" id="user_type" name="user_type" required>
              <option value="user">User</option>
            </select>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" name="update_user" class="btn btn-primary">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get all edit buttons
        const editButtons = document.querySelectorAll('.edit-user-btn');
        
        // Get the modal and form elements
        const modal = document.getElementById('editUserModal');
        const modalInstance = new bootstrap.Modal(modal);
        const form = document.getElementById('editUserForm');
        
        // Add click event to all edit buttons
        editButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                const userId = this.getAttribute('data-user-id');
                
                // Fetch user data via AJAX
                fetch('get_user_data.php?id=' + userId)
                    .then(response => response.json())
                    .then(data => {
                        // Populate the form with user data
                        document.getElementById('edit_user_id').value = data.id;
                        document.getElementById('first_name').value = data.first_name;
                        document.getElementById('last_name').value = data.last_name;
                        document.getElementById('email').value = data.email;
                        document.getElementById('phone').value = data.phone;
                        document.getElementById('user_type').value = 'user'; // Force user type to be 'user'
                        
                        // Show the modal
                        modalInstance.show();
                        
                        // Focus on first input after modal is shown
                        modal.addEventListener('shown.bs.modal', function() {
                            document.getElementById('first_name').focus();
                        }, { once: true });
                    })
                    .catch(error => {
                        console.error('Error fetching user data:', error);
                        alert('Error fetching user data. Please try again.');
                    });
            });
        });
        
        // Form validation
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            } else {
                // Additional validation
                const firstName = document.getElementById('first_name').value;
                const lastName = document.getElementById('last_name').value;
                const phone = document.getElementById('phone').value;
                
                // Validate first name (at least 3 letters followed by optional numbers)
                if (!/^[A-Za-z]{3,}[A-Za-z0-9]*$/.test(firstName)) {
                    event.preventDefault();
                    document.getElementById('first_name').classList.add('is-invalid');
                    return;
                }
                
                // Validate last name (at least 3 letters followed by optional numbers)
                if (!/^[A-Za-z]{3,}[A-Za-z0-9]*$/.test(lastName)) {
                    event.preventDefault();
                    document.getElementById('last_name').classList.add('is-invalid');
                    return;
                }
                
                // Validate phone (exactly 11 digits)
                if (!/^\d{11}$/.test(phone)) {
                    event.preventDefault();
                    document.getElementById('phone').classList.add('is-invalid');
                    return;
                }
            }
            form.classList.add('was-validated');
        });
    });
</script>

<?php
// Create a simple API endpoint to get user data
if (isset($_GET['get_user']) && !empty($_GET['get_user'])) {
    $user_id = (int)$_GET['get_user'];
    $stmt = $conn->prepare("SELECT id, first_name, last_name, email, phone, user_type FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    header('Content-Type: application/json');
    echo json_encode($user);
    exit();
}
?>

<?php include 'includes/footer.php'; ?>