<?php
// Check if user is logged in and is agent (lowercase for consistency)
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'agent') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZTC Agent Portal</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom Agent CSS -->
    <style>
        :root {
            --primary-color: #6D64F2; /* Blue shade for agent panel */
            --secondary-color: #0EA5E9; /* Sky blue */
            --accent-color: #22C55E; /* Green */
            --dark-color: #0F172A; /* Dark blue */
            --light-color: #F0F9FF; /* Light blue background */
            --sidebar-width: 250px;
            --sidebar-width-collapsed: 70px;
            --transition-speed: 0.3s;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-color);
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
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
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
            color: #6D64F2;
            padding: 12px 20px;
            margin-bottom: 5px;
            border-radius: 5px;
            transition: all var(--transition-speed) ease;
            white-space: nowrap;
            overflow: hidden;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #6D64F2;
            color: #ffffff;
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
            padding: 12px;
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
        .top-navbar {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 10px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .user-dropdown img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        /* Card Styles */
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .stats-card .icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        
        /* Button Styles */
        .btn-primary {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border: none;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3);
        }
        
        .btn-primary:hover {
            background: linear-gradient(45deg, var(--primary-color), #6D64F2);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(37, 99, 235, 0.4);
        }
        
        /* Table Styles */
        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            padding: 20px;
        }
        
        .table th {
            font-weight: 600;
            color: var(--dark-color);
            border-bottom-width: 2px;
        }
        
        .table td {
            vertical-align: middle;
        }
        
        /* Status Badge Styles */
.badge.bg-pending {
    background-color: #F59E0B;
    color: black;
}

.badge.bg-processed {
    background-color: #3B82F6;
    color: black;
}

.badge.bg-in-transit {
    background-color: #8B5CF6;
    color: black;
}

.badge.bg-delivered {
    background-color: #10B981;
    color: black;
}


        
        /* Mobile Responsive */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                position: fixed;
                z-index: 1050;
            }
            
            .sidebar.mobile-visible {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .sidebar-backdrop {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 1040;
            }
            
            .sidebar-backdrop.show {
                display: block;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Backdrop (Mobile) -->
    <div class="sidebar-backdrop"></div>
    
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="logo">
            <a href="dashboard.php">
                <img src="../logo.png" alt="ZTC Logo">
            </a>
        </div>
        
        <ul class="nav flex-column px-3">
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'new_courier.php' ? 'active' : ''; ?>" href="new_courier.php">
                    <i class="fas fa-plus-circle"></i>
                    <span>New Courier</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'Branch_reports.php' ? 'active' : ''; ?>" href="Branch_reports.php">
                    <i class="fas fa-chart-bar"></i>
                    <span>Branch Reports</span>
                </a>
            </li>
            <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="../index.php">
                <i class="fas fa-home"></i> <span>Home</span>
            </a>
        </li>
            <li class="nav-item">
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content" id="main-content">
        <!-- Top Navbar -->
        <nav class="top-navbar d-flex justify-content-between align-items-center">
            <button id="sidebar-toggle" class="btn btn-sm btn-light d-flex align-items-center">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="d-flex align-items-center">
                <div class="dropdown user-dropdown">
                    <a class="d-flex align-items-center text-decoration-none dropdown-toggle" href="#" role="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="me-2 text-end">
                            <div class="fw-bold" style="color: #6D64F2;"><?php echo $_SESSION['user_name']; ?></div>
                        </div>
                        <div class=" rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background-color: #6D64F2;">
                            <i class="fas fa-user text-white"></i>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>