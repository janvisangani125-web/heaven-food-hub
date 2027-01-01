<?php
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/session.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SESSION['cart'])) {
    $user_id = $_SESSION['user_id'];
    $customer_name = clean_input($_POST['customer_name'] ?? '');
    $phone = clean_input($_POST['phone'] ?? '');
    $address = clean_input($_POST['address'] ?? '');
    $payment_method = clean_input($_POST['payment_method'] ?? 'UPI');

    // Calculate sum
    $ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
    $result = $conn->query("SELECT * FROM food_items WHERE id IN ($ids)");
    $subtotal = 0;
    $items = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $q = $_SESSION['cart'][$row['id']];
            $row['quantity'] = $q;
            $items[] = $row;
            $subtotal += $row['price'] * $q;
        }
    }
    $total_amount = $subtotal + 40;

    // Insert order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, customer_name, phone, address, total_amount, payment_method, payment_status, order_status) VALUES (?, ?, ?, ?, ?, ?, 'Paid', 'Preparing')");
    $stmt->bind_param("isssds", $user_id, $customer_name, $phone, $address, $total_amount, $payment_method);
    
    if ($stmt->execute()) {
        $order_id = $conn->insert_id;
        
        // Insert order items
        $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, food_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($items as $it) {
            $item_stmt->bind_param("iiid", $order_id, $it['id'], $it['quantity'], $it['price']);
            $item_stmt->execute();
        }

        unset($_SESSION['cart']);
        set_flash('success', 'Order #' . $order_id . ' placed successfully!');
        header('Location: order_tracking.php?order_id=' . $order_id);
        exit;
    }
}

header('Location: index.php');
exit;
?>
