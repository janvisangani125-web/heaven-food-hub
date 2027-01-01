<?php
require_once __DIR__ . '/../../frontend/includes/db_connect.php';
require_once __DIR__ . '/../../frontend/includes/session.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id']) && isset($_POST['order_status'])) {
    $order_id = intval($_POST['order_id']);
    $status = clean_input($_POST['order_status']);

    $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $order_id);
    if ($stmt->execute()) {
        set_flash('success', "Order #$order_id status updated to $status.");
    }
}

$orders_res = $conn->query("SELECT * FROM orders ORDER BY id DESC");
require_once __DIR__ . '/admin_header.php';
?>

<div class="py-3">
    <h3 class="font-serif font-bold text-dark border-bottom pb-3 mb-4">Customer Orders & Dispatch</h3>

    <div class="card border rounded shadow-sm bg-white p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle fs-7">
                <thead class="table-light uppercase fs-8">
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Update Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($orders_res && $orders_res->num_rows > 0): ?>
                        <?php while ($ord = $orders_res->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold text-danger">#<?php echo $ord['id']; ?></td>
                                <td class="fw-bold"><?php echo htmlspecialchars($ord['customer_name']); ?></td>
                                <td><?php echo htmlspecialchars($ord['phone']); ?></td>
                                <td class="text-muted"><?php echo htmlspecialchars($ord['address']); ?></td>
                                <td class="fw-bold"><?php echo CURRENCY . number_format($ord['total_amount'], 2); ?></td>
                                <td><span class="badge bg-danger"><?php echo $ord['order_status']; ?></span></td>
                                <td>
                                    <form action="manage_orders.php" method="POST" class="d-flex gap-1">
                                        <input type="hidden" name="order_id" value="<?php echo $ord['id']; ?>">
                                        <select name="order_status" class="form-select form-select-sm fs-8 py-0">
                                            <option value="Pending" <?php echo $ord['order_status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="Preparing" <?php echo $ord['order_status'] === 'Preparing' ? 'selected' : ''; ?>>Preparing</option>
                                            <option value="Out for Delivery" <?php echo $ord['order_status'] === 'Out for Delivery' ? 'selected' : ''; ?>>Out for Delivery</option>
                                            <option value="Delivered" <?php echo $ord['order_status'] === 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                                            <option value="Cancelled" <?php echo $ord['order_status'] === 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                        <button type="submit" class="btn btn-dark btn-sm fs-8 font-bold">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">No customer orders recorded yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
