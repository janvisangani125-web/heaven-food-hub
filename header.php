<?php
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/session.php';

$cart_count = get_cart_count($conn);
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME . ' | Delicious Food Delivered'; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <!-- Custom Frontend CSS -->
    <link rel="stylesheet" href="<?php echo defined('SITE_URL') ? SITE_URL . 'css/style.css' : 'css/style.css'; ?>">
</head>
<body class="bg-light text-dark font-sans">

<!-- Top Announcement Bar -->
<div class="py-1 bg-dark text-light border-bottom border-danger">
    <div class="container d-flex justify-content-between align-items-center text-size-sm fs-7">
        <div>
            <span class="me-3"><i class="fas fa-phone-alt text-danger me-1"></i> +91 98765 43210</span>
            <span><i class="fas fa-envelope text-danger me-1"></i> info@heavenfoodhub.com</span>
        </div>
        <div>
            <span class="me-3"><i class="fas fa-clock text-danger me-1"></i> Open: 10:00 AM - 11:00 PM</span>
            <a href="<?php echo defined('ADMIN_URL') ? ADMIN_URL . 'login.php' : '../backend/admin/login.php'; ?>" class="text-danger font-bold text-decoration-none ms-2"><i class="fas fa-user-shield me-1"></i> Admin</a>
        </div>
    </div>
</div>

<!-- Main Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm border-bottom">
    <div class="container">
        <!-- Brand Logo -->
        <a class="navbar-brand d-flex align-items-center fw-bold fs-4 text-dark font-serif" href="index.php">
            <span class="p-2 bg-danger text-white rounded-circle me-2 d-inline-flex justify-content-center align-items-center" style="width:36px; height:36px;">
                <i class="fas fa-utensils"></i>
            </span>
            <span>HEAVEN <span class="text-danger">FOOD HUB</span></span>
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler border-danger" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 text-uppercase fw-bold text-xs">
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'index.php' ? 'active text-danger border-bottom border-2 border-danger' : 'text-dark'; ?>" href="index.php">
                        Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'menu.php' ? 'active text-danger border-bottom border-2 border-danger' : 'text-dark'; ?>" href="menu.php">
                        Food Menu
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'about.php' ? 'active text-danger border-bottom border-2 border-danger' : 'text-dark'; ?>" href="about.php">
                        About Us
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'contact.php' ? 'active text-danger border-bottom border-2 border-danger' : 'text-dark'; ?>" href="contact.php">
                        Contact
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'order_tracking.php' ? 'active text-danger border-bottom border-2 border-danger' : 'text-dark'; ?>" href="order_tracking.php">
                        Track Order
                    </a>
                </li>
            </ul>

            <!-- Cart & Account Actions -->
            <div class="d-flex align-items-center gap-3">
                <!-- Cart Button -->
                <a href="cart.php" class="btn btn-danger position-relative rounded px-3 py-1.5 fw-bold text-uppercase fs-7 shadow-sm">
                    <i class="fas fa-shopping-cart me-1"></i> Cart
                    <span id="cartCountBadge" class="badge rounded-circle bg-white text-danger ms-1">
                        <?php echo $cart_count; ?>
                    </span>
                </a>

                <!-- User Profile / Login -->
                <?php if (is_logged_in()): ?>
                    <div class="dropdown">
                        <button class="btn btn-dark dropdown-toggle rounded px-3 py-1.5 fw-bold text-uppercase fs-7" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1 text-danger"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item" href="profile.php"><i class="fas fa-id-card text-danger me-2"></i> My Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="btn-group">
                        <a href="login.php" class="btn btn-outline-dark btn-sm rounded-start px-3 font-bold text-uppercase fs-7">Login</a>
                        <a href="register.php" class="btn btn-danger btn-sm rounded-end px-3 font-bold text-uppercase fs-7">Register</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Alert Banner Container -->
<div class="container mt-3">
    <?php display_flash(); ?>
</div>

<!-- Main Page Content Container -->
<main class="container my-4 py-2 flex-grow-1">
