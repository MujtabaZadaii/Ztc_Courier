<?php
// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZTC Admin Panel</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom Admin CSS -->
    <style>
        :root {
            --primary-color: #6366F1; /* Modern indigo */
            --secondary-color: #EC4899; /* Vibrant pink */
            --accent-color: #10B981; /* Fresh emerald */
            --dark-color: #1E293B; /* Slate dark */
            --light-color: #F8FAFC; /* Bright background */
            --sidebar-width: 250px;
            --sidebar-width-collapsed: 70px;
            --transition-speed: 0.3s;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden;
        }
        
        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: var(--sidebar-width);
            background: #FFFFFF;
            color: white;
            padding-top: 20px;
            transition: all var(--transition-speed) ease;
            z-index: 1000;
        }
        
        .sidebar.collapsed {
            width: var(--sidebar-width-collapsed);
        }
        
        .sidebar .logo {
            text-align: center;
            margin-bottom: 30px;
            transition: all var(--transition-speed) ease;
        }
        
        .sidebar .logo img {
            max-width: 120px;
            transition: all var(--transition-speed) ease;
        }
        
        .sidebar.collapsed .logo img {
            max-width: 40px;
        }
        
        .sidebar .nav-link {
            color: var(--primary-color);
            padding: 12px 20px;
            margin-bottom: 5px;
            border-radius: 5px;
            transition: all var(--transition-speed) ease;
            white-space: nowrap;
            overflow: hidden;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #5152c5;
            color: white;
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .sidebar.collapsed .nav-link span {
            opacity: 0;
            display: none;
        }
        
        .sidebar.collapsed .nav-link {
            text-align: center;
            padding: 12px 0;
        }
        
        .sidebar.collapsed .nav-link i {
            margin-right: 0;
        }
        
        /* Main Content Styles */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: all var(--transition-speed) ease;
        }
        
        .main-content.expanded {
            margin-left: var(--sidebar-width-collapsed);
        }
        
        /* Navbar Styles */
        .navbar {
            background-color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            padding: 0.75rem 1.5rem;
        }
        
        .navbar .sidebar-toggle {
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 0.25rem;
            transition: all 0.2s;
        }
        
        .navbar .sidebar-toggle:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }
        
        /* Card Styles */
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            border: none;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            background-color: white;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            font-weight: 600;
            padding: 1rem 1.5rem;
            border-radius: 10px 10px 0 0 !important;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        /* Table Styles */
        .table th {
            font-weight: 600;
            color: #6c757d;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }
        
        .table td {
            vertical-align: middle;
        }
        
        /* Button Styles */
        .btn-primary {
            background: var(--primary-color);
            border-color: var(--primary-color);
            box-shadow: 0 4px 6px rgba(99, 102, 241, 0.25);
        }
        
        .btn-primary:hover {
            background: #5152c5;
            border-color: #5152c5;
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(99, 102, 241, 0.3);
        }
        
        /* Dashboard Stats Cards */
        .stats-card {
            border-radius: 15px;
            overflow: hidden;
        }
        
        .stats-card .icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
        }
        
        /* Responsive Styles */
        @media (max-width: 992px) {
            .sidebar {
                width: var(--sidebar-width-collapsed);
                transform: translateX(-100%);
            }
            
            .sidebar.mobile-visible {
                transform: translateX(0);
                width: var(--sidebar-width);
            }
            
            .sidebar.mobile-visible .nav-link span {
                opacity: 1;
                display: inline;
            }
            
            .sidebar.mobile-visible .nav-link {
                text-align: left;
                padding: 12px 20px;
            }
            
            .sidebar.mobile-visible .nav-link i {
                margin-right: 10px;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .main-content.expanded {
                margin-left: 0;
            }
            
            .sidebar-backdrop {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 999;
                display: none;
            }
            
            .sidebar-backdrop.show {
                display: block;
            }
        }
        
        @media (max-width: 576px) {
            .card-body {
                padding: 1rem;
            }
            
            .table-responsive {
                border-radius: 10px;
            }
            
            .navbar .navbar-brand {
                font-size: 1rem;
            }
        }
        /* Status Badge Styles */
.badge.bg-pending {
    background-color: #F59E0B;
    color: white;
}

.badge.bg-processed {
    background-color: #3B82F6;
    color: white;
}

.badge.bg-in-transit {
    background-color: #8B5CF6;
    color: white;
}

.badge.bg-delivered {
    background-color: #10B981;
    color: white;
}
    </style>
</head>
<body>
    <!-- Sidebar Backdrop (Mobile) -->
    <div class="sidebar-backdrop"></div>
    
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
    <div class="logo">
        <img src="../logo.png" alt="ZTC Logo" class="img-fluid">
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'all_statuses.php' ? 'active' : ''; ?>" href="all_statuses.php">
                <i class="fas fa-list-alt"></i> <span>All Statuses</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'new_courier.php' ? 'active' : ''; ?>" href="new_courier.php">
                <i class="fas fa-box"></i> <span>New Courier</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_branches.php' ? 'active' : ''; ?>" href="manage_branches.php">
                <i class="fas fa-building"></i> <span>Manage Branches</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_agents.php' ? 'active' : ''; ?>" href="manage_agents.php">
                <i class="fas fa-user"></i> <span>Manage Agents</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_users.php' ? 'active' : ''; ?>" href="manage_users.php">
                <i class="fas fa-users"></i> <span>Manage Users</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'shipment_reports.php' ? 'active' : ''; ?>" href="shipment_reports.php">
                <i class="fas fa-chart-bar"></i> <span>Shipment Reports</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="../index.php">
                <i class="fas fa-home"></i> <span>Home</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="logout.php">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        </li>
    </ul>
</div>

    <!-- Main Content -->
    <div class="main-content" id="main-content">
        <!-- Navbar -->
        <nav class="top-navbar d-flex justify-content-between align-items-center">
            <button id="sidebar-toggle" class="btn btn-sm btn-light d-flex align-items-center">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="d-flex align-items-center">
                <div class="dropdown user-dropdown">
                    <a class="d-flex align-items-center text-decoration-none dropdown-toggle" href="#" role="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="me-2 text-end">
                            <div class="fw-bold" style="color: #5152C5;"><?php echo $_SESSION['user_name']; ?></div>
                        </div>
                        <div class=" rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;background-color: #5152C5;">
                            <i class="fas fa-user text-white"></i>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="dashboard.php"><i class="fas fa-cog me-2"></i> Dashboard</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>