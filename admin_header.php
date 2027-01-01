<?php
require_once __DIR__ . '/../../frontend/includes/db_connect.php';
require_once __DIR__ . '/../../frontend/includes/session.php';

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Heaven Food Hub Backend</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../../frontend/css/style.css">
</head>
<body class="bg-light text-dark">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top border-bottom border-danger shadow-sm">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold font-serif text-white d-flex align-items-center" href="dashboard.php">
            <span class="p-2 bg-danger text-white rounded me-2 d-inline-flex justify-content-center align-items-center" style="width:32px; height:32px;">
                <i class="fas fa-user-shield"></i>
            </span>
            <span>HEAVEN <span class="text-danger">ADMIN BACKEND</span></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav mx-auto text-uppercase fw-bold text-xs gap-2">
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'dashboard.php' ? 'active text-danger' : ''; ?>" href="dashboard.php">
                        <i class="fas fa-chart-line me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'manage_food.php' ? 'active text-danger' : ''; ?>" href="manage_food.php">
                        <i class="fas fa-hamburger me-1"></i> Food Items
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'add_food.php' ? 'active text-danger' : ''; ?>" href="add_food.php">
                        <i class="fas fa-plus-circle me-1"></i> Add Food
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'manage_orders.php' ? 'active text-danger' : ''; ?>" href="manage_orders.php">
                        <i class="fas fa-receipt me-1"></i> Orders
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'manage_users.php' ? 'active text-danger' : ''; ?>" href="manage_users.php">
                        <i class="fas fa-users me-1"></i> Customers
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'reports.php' ? 'active text-danger' : ''; ?>" href="reports.php">
                        <i class="fas fa-file-invoice-dollar me-1"></i> Reports
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3">
                <a href="<?php echo defined('SITE_URL') ? SITE_URL . 'index.php' : '../../frontend/index.php'; ?>" class="btn btn-outline-light btn-sm text-uppercase fw-bold" target="_blank">
                    <i class="fas fa-external-link-alt me-1"></i> Frontend Store
                </a>
                <a href="logout.php" class="btn btn-danger btn-sm text-uppercase fw-bold">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid px-lg-5 px-3 mt-3">
    <?php display_flash(); ?>
</div>

<!-- Main Admin Content Container -->
<main class="container-fluid px-lg-5 px-3 my-4 flex-grow-1">
