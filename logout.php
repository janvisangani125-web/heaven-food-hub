<?php
require_once __DIR__ . '/../../frontend/includes/session.php';

unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);

set_flash('info', 'Admin logged out successfully.');
header('Location: login.php');
exit;
?>
