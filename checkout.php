<?php
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/session.php';
require_login();

if (empty($_SESSION['cart'])) {
    header('Location: menu.php');
    exit;
}

// Compute totals
$ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
$result = $conn->query("SELECT * FROM food_items WHERE id IN ($ids)");
$subtotal = 0;
if ($result) {
    while ($item = $result->fetch_assoc()) {
        $subtotal += $item['price'] * $_SESSION['cart'][$item['id']];
    }
}
$delivery_fee = 40;
$total = $subtotal + $delivery_fee;

$user_id = $_SESSION['user_id'] ?? 0;
$user_info = null;
if ($user_id > 0) {
    $u_res = $conn->query("SELECT * FROM users WHERE id = $user_id");
    if ($u_res && $u_res->num_rows > 0) {
        $user_info = $u_res->fetch_assoc();
    }
}
$cust_name = $user_info['full_name'] ?? ($_SESSION['user_name'] ?? '');
$cust_phone = $user_info['phone'] ?? '';
$cust_address = $user_info['address'] ?? '';

$page_title = "Checkout";
require_once __DIR__ . '/includes/header.php';
?>

<div class="py-4">
    <h2 class="font-serif font-bold text-dark mb-4"><i class="fas fa-credit-card text-danger me-2"></i> Delivery & Payment Checkout</h2>

    <form action="payment.php" method="POST" class="row g-4">
        <div class="col-lg-7">
            <div class="card border rounded shadow-sm bg-white p-4">
                <h5 class="font-serif font-bold text-dark border-bottom pb-2 mb-3">Delivery Information</h5>
                <div class="mb-3">
                    <label class="form-label font-bold text-uppercase fs-8 text-muted">Full Name</label>
                    <input type="text" name="customer_name" value="<?php echo htmlspecialchars($cust_name); ?>" required class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label font-bold text-uppercase fs-8 text-muted">Phone Number</label>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($cust_phone); ?>" required class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label font-bold text-uppercase fs-8 text-muted">Delivery Address</label>
                    <textarea name="address" rows="3" required class="form-control"><?php echo htmlspecialchars($cust_address); ?></textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border rounded shadow-sm bg-white p-4">
                <h5 class="font-serif font-bold text-dark border-bottom pb-2 mb-3">Payment Method</h5>
                <div class="form-check p-3 bg-light border rounded mb-2">
                    <input class="form-check-input ms-0 me-2" type="radio" name="payment_method" id="payUPI" value="UPI" checked>
                    <label class="form-check-label fw-bold text-dark fs-7" for="payUPI">UPI / GPay / PhonePe (Instant)</label>
                </div>
                <div class="form-check p-3 bg-light border rounded mb-3">
                    <input class="form-check-input ms-0 me-2" type="radio" name="payment_method" id="payCOD" value="COD">
                    <label class="form-check-label fw-bold text-dark fs-7" for="payCOD">Cash On Delivery (COD)</label>
                </div>

                <div class="border-top pt-3 space-y-2 mb-4 fs-7">
                    <div class="d-flex justify-content-between text-muted">
                        <span>Items Total</span>
                        <span class="fw-bold text-dark"><?php echo CURRENCY . number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between text-muted">
                        <span>Delivery Fee</span>
                        <span class="fw-bold text-dark"><?php echo CURRENCY . number_format($delivery_fee, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold fs-6 pt-2 border-top">
                        <span>Total Amount</span>
                        <span class="text-danger"><?php echo CURRENCY . number_format($total, 2); ?></span>
                    </div>
                </div>

                <button type="submit" class="btn btn-danger w-100 font-bold text-uppercase py-2.5 shadow">Place Order & Pay</button>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
