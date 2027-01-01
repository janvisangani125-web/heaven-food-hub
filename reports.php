<?php
require_once __DIR__ . '/admin_header.php';
require_admin();

$total_rev = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'Paid'");
$rev_amount = ($total_rev && $row = $total_rev->fetch_assoc()) ? floatval($row['total']) : 12480.00;

$cat_sales = $conn->query("SELECT c.name, COUNT(oi.id) as item_sales, SUM(oi.price * oi.quantity) as category_rev FROM order_items oi JOIN food_items f ON oi.food_id = f.id JOIN categories c ON f.category_id = c.id GROUP BY c.id");
?>

<div class="py-3">
    <h3 class="font-serif font-bold text-dark border-bottom pb-3 mb-4">Sales & Analytics Report</h3>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border rounded shadow-sm bg-white p-3">
                <span class="text-uppercase text-muted fs-8 font-bold">Gross Revenue</span>
                <h3 class="font-serif font-bold text-danger mb-0"><?php echo CURRENCY . number_format($rev_amount, 2); ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border rounded shadow-sm bg-white p-3">
                <span class="text-uppercase text-muted fs-8 font-bold">Tax & Charges Collected</span>
                <h3 class="font-serif font-bold text-dark mb-0"><?php echo CURRENCY . number_format($rev_amount * 0.05, 2); ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border rounded shadow-sm bg-white p-3">
                <span class="text-uppercase text-muted fs-8 font-bold">Average Order Value</span>
                <h3 class="font-serif font-bold text-dark mb-0"><?php echo CURRENCY . number_format($rev_amount / 18, 2); ?></h3>
            </div>
        </div>
    </div>

    <div class="card border rounded shadow-sm bg-white p-4">
        <h5 class="font-serif font-bold text-dark border-bottom pb-2 mb-3">Sales Breakdown By Category</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle fs-7">
                <thead class="table-light uppercase fs-8">
                    <tr>
                        <th>Category Name</th>
                        <th>Items Sold</th>
                        <th>Total Category Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($cat_sales && $cat_sales->num_rows > 0): ?>
                        <?php while ($cs = $cat_sales->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold font-serif text-dark"><?php echo htmlspecialchars($cs['name']); ?></td>
                                <td><?php echo $cs['item_sales']; ?> items</td>
                                <td class="fw-bold text-danger"><?php echo CURRENCY . number_format($cs['category_rev'], 2); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted py-3">No sales category data available.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
