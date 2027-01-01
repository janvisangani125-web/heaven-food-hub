<?php
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/session.php';
require_login();

$user_id = $_SESSION['user_id'];
$user_query = "SELECT * FROM users WHERE id = $user_id";
$user_res = $conn->query($user_query);
$user_data = ($user_res && $user_res->num_rows > 0) ? $user_res->fetch_assoc() : [
    'full_name' => $_SESSION['user_name'] ?? 'Customer',
    'email' => '',
    'phone' => '',
    'address' => ''
];

$orders_query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC";
$orders_res = $conn->query($orders_query);

$page_title = "My Profile";
require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-4 py-4">
    <div class="col-md-4">
        <div class="card border rounded shadow-sm bg-white p-4">
            <div class="text-center mb-3">
                <div class="w-16 h-16 bg-danger text-white rounded-circle d-flex align-items-center justify-content-center mx-auto fs-3 fw-bold mb-2" style="width:64px; height:64px;">
                    <?php echo strtoupper(substr($user_data['full_name'], 0, 1)); ?>
                </div>
                <h5 class="font-serif font-bold text-dark mb-0"><?php echo htmlspecialchars($user_data['full_name']); ?></h5>
                <span class="text-muted fs-7"><?php echo htmlspecialchars($user_data['email']); ?></span>
            </div>
            <hr>
            <div class="space-y-2 fs-7">
                <p class="mb-1"><strong class="text-uppercase text-muted fs-8">Phone:</strong> <?php echo htmlspecialchars($user_data['phone']); ?></p>
                <p class="mb-0"><strong class="text-uppercase text-muted fs-8">Delivery Address:</strong><br><?php echo htmlspecialchars($user_data['address']); ?></p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border rounded shadow-sm bg-white p-4">
            <h4 class="font-serif font-bold text-dark mb-3">Order History</h4>
            <div class="table-responsive">
                <table class="table table-hover align-middle fs-7">
                    <thead class="table-light uppercase fs-8">
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Track</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($orders_res && $orders_res->num_rows > 0): ?>
                            <?php while ($ord = $orders_res->fetch_assoc()): ?>
                                <tr>
                                    <td class="fw-bold text-danger">#<?php echo $ord['id']; ?></td>
                                    <td><?php echo date('d M Y', strtotime($ord['order_date'])); ?></td>
                                    <td class="fw-bold"><?php echo CURRENCY . number_format($ord['total_amount'], 2); ?></td>
                                    <td><span class="badge bg-light text-dark border"><?php echo $ord['payment_method']; ?></span></td>
                                    <td><span class="badge bg-danger"><?php echo $ord['order_status']; ?></span></td>
                                    <td><a href="order_tracking.php?order_id=<?php echo $ord['id']; ?>" class="btn btn-outline-dark btn-sm fs-8 fw-bold">Track</a></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No orders placed yet. <a href="menu.php" class="text-danger fw-bold">Order now!</a></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
