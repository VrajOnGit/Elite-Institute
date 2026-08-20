<?php
/**
 * Admin Panel Header and Sidebar Layout
 */
require_once 'auth.php';
check_admin_session();

$admin_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($admin_title) ? $admin_title . " | ELITE Admin" : "Dashboard | ELITE Admin"; ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Custom Style System -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>

<body class="admin-body">

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Navigation -->
            <nav class="col-md-3 col-lg-2 d-md-block admin-sidebar collapse p-0 shadow">
                <div class="admin-nav-header d-flex align-items-center">
                    <img src="../assets/images/logo.png" alt="Logo" width="30" height="30"
                        class="me-2 rounded-circle border border-danger">
                    <span class="fw-bold">ELITE</span>&nbsp;<span class="fw-light">ADMIN</span>
                </div>

                <ul class="nav flex-column admin-nav mt-3">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($admin_page == 'dashboard.php') ? 'active' : ''; ?>"
                            href="dashboard.php">
                            <i class="fas fa-chart-line me-2"></i>Dashboard Overview
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($admin_page == 'admissions.php') ? 'active' : ''; ?>"
                            href="admissions.php">
                            <i class="fas fa-file-invoice me-2"></i>BCA Admissions
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($admin_page == 'rankers.php') ? 'active' : ''; ?>"
                            href="rankers.php">
                            <i class="fas fa-trophy me-2"></i>Manage Toppers
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($admin_page == 'gallery.php') ? 'active' : ''; ?>"
                            href="gallery.php">
                            <i class="fas fa-images me-2"></i>Manage Gallery
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($admin_page == 'settings.php') ? 'active' : ''; ?>"
                            href="settings.php">
                            <i class="fas fa-cog me-2"></i>Site Settings
                        </a>
                    </li>
                    <li class="nav-item mt-4">
                        <a class="nav-link text-warning" href="../index.php" target="_blank">
                            <i class="fas fa-external-link-alt me-2"></i>View Public Site
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger mt-2" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i>Sign Out
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Main Content Wrapper -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <!-- Top navbar banner -->
                <div
                    class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
                    <h1 class="h3 fw-bold text-dark"><?php echo isset($admin_title) ? $admin_title : "Dashboard"; ?>
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="badge bg-secondary p-2"><i class="fas fa-user-circle me-1"></i>Logged in as:
                            <?php echo htmlspecialchars($_SESSION['admin_user'] ?? 'Administrator'); ?></span>
                    </div>
                </div>