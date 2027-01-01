<?php
require_once __DIR__ . '/../../frontend/includes/db_connect.php';
require_once __DIR__ . '/../../frontend/includes/session.php';
require_admin();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM food_items WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        set_flash('info', 'Food item removed successfully.');
    } else {
        set_flash('danger', 'Cannot delete item linked to existing orders.');
    }
}

header('Location: manage_food.php');
exit;
?>
