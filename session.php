<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}

function require_login() {
    if (!is_logged_in()) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Please log in to continue.'];
        $url = defined('SITE_URL') ? SITE_URL . 'login.php' : 'login.php';
        header('Location: ' . $url);
        exit;
    }
}

function require_admin() {
    if (!is_admin_logged_in()) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Admin authorization required.'];
        $url = defined('ADMIN_URL') ? ADMIN_URL . 'login.php' : 'http://localhost/heaven_food_hub/backend/admin/login.php';
        header('Location: ' . $url);
        exit;
    }
}

function clean_input($data) {
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, 'UTF-8');
}

function set_flash($type, $message) {
    $_SESSION['flash_message'] = ['type' => $type, 'message' => $message];
}

function display_flash() {
    if (isset($_SESSION['flash_message']) && is_array($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        echo '<div class="alert alert-' . htmlspecialchars($flash['type']) . ' alert-dismissible fade show shadow-sm" role="alert">';
        echo htmlspecialchars($flash['message']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        echo '</div>';
        unset($_SESSION['flash_message']);
    }
}

function get_cart_count($conn = null) {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        return 0;
    }
    return array_sum($_SESSION['cart']);
}
?>
