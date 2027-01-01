<?php
/**
 * Heaven Food Hub - Administrator Dashboard
 */
require_once __DIR__ . '/admin_header.php';

// Summary metrics from database
$total_revenue = 0.00;
$revenue_query = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'Paid'");
if ($revenue_query && ($row = $revenue_query->fetch_assoc()) && $row['total'] !== null) {
    $total_revenue = (float)$row['total'];
}

$orders_count = 0;
$orders_query = $conn->query("SELECT COUNT(*) as count FROM orders");
if ($orders_query && ($row = $orders_query->fetch_assoc())) {
    $orders_count = (int)$row['count'];
}

$food_count = 0;
$food_query = $conn->query("SELECT COUNT(*) as count FROM food_items");
if ($food_query && ($row = $food_query->fetch_assoc())) {
    $food_count = (int)$row['count'];
}

$users_count = 0;
$users_query = $conn->query("SELECT COUNT(*) as count FROM users");
if ($users_query && ($row = $users_query->fetch_assoc())) {
    $users_count = (int)$row['count'];
}
?>

<!-- Metrics Summary Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-danger">
            <span class="text-muted fs-8 text-uppercase fw-bold">Total Revenue</span>
            <h3 class="fw-bold text-danger mb-0 mt-1"><?php echo CURRENCY . number_format($total_revenue, 2); ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-dark">
            <span class="text-muted fs-8 text-uppercase fw-bold">Total Orders</span>
            <h3 class="fw-bold text-dark mb-0 mt-1"><?php echo $orders_count; ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-warning">
            <span class="text-muted fs-8 text-uppercase fw-bold">Food Items</span>
            <h3 class="fw-bold text-dark mb-0 mt-1"><?php echo $food_count; ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-primary">
            <span class="text-muted fs-8 text-uppercase fw-bold">Registered Users</span>
            <h3 class="fw-bold text-primary mb-0 mt-1"><?php echo $users_count; ?></h3>
        </div>
    </div>
</div>

<!-- Customer Orders Data Table -->
<div class="card border-0 shadow-sm rounded-3 p-4 bg-white mb-4" id="orders">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="font-serif fw-bold text-dark mb-0"><i class="fas fa-shopping-bag text-danger me-2"></i> Recent Customer Orders</h5>
        <span class="badge bg-danger text-uppercase fw-bold fs-8">Live Queue</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 fs-7">
            <thead class="table-dark">
                <tr>
                    <th>Order #</th>
                    <th>Customer Name</th>
                    <th>Phone</th>
                    <th>Total Amount</th>
                    <th>Payment Method</th>
                    <th>Payment Status</th>
                    <th>Order Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $recent_orders = $conn->query("SELECT * FROM orders ORDER BY id DESC LIMIT 10");
                if ($recent_orders && $recent_orders->num_rows > 0) {
                    while ($row = $recent_orders->fetch_assoc()) {
                        echo "<tr>
                                <td><strong class='text-danger'>#" . htmlspecialchars($row['id']) . "</strong></td>
                                <td>" . htmlspecialchars($row['customer_name']) . "</td>
                                <td>" . htmlspecialchars($row['phone']) . "</td>
                                <td class='fw-bold'>" . CURRENCY . number_format($row['total_amount'], 2) . "</td>
                                <td><span class='badge bg-light text-dark border'>" . htmlspecialchars($row['payment_method']) . "</span></td>
                                <td><span class='badge bg-success'>" . htmlspecialchars($row['payment_status']) . "</span></td>
                                <td><span class='badge bg-warning text-dark'>" . htmlspecialchars($row['order_status']) . "</span></td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' class='text-center py-4 text-muted'><i class='fas fa-inbox me-2'></i> No orders currently placed in the system.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>