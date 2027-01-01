<?php
$page_title = "Track Order";
require_once __DIR__ . '/includes/header.php';

$logged_in_user_id = is_logged_in() ? intval($_SESSION['user_id']) : 0;
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$order = null;
$user_orders = [];
$order_items = [];

if ($logged_in_user_id > 0) {
    // Fetch all orders for this logged in user
    $list_stmt = $conn->prepare("SELECT id, total_amount, order_status, order_date FROM orders WHERE user_id = ? ORDER BY id DESC");
    $list_stmt->bind_param("i", $logged_in_user_id);
    $list_stmt->execute();
    $list_res = $list_stmt->get_result();
    if ($list_res) {
        while ($row = $list_res->fetch_assoc()) {
            $user_orders[] = $row;
        }
    }

    // If a specific order ID was requested, check if it belongs to this user
    if ($order_id > 0) {
        $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $order_id, $logged_in_user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) {
            $order = $res->fetch_assoc();
        }
    }

    // If no specific order requested or order ID not found for this user, load the latest order for this user
    if (!$order && !empty($user_orders)) {
        $latest_id = $user_orders[0]['id'];
        $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $latest_id, $logged_in_user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) {
            $order = $res->fetch_assoc();
        }
    }
} else {
    // If guest / not logged in and order ID provided in URL
    if ($order_id > 0) {
        $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) {
            $order = $res->fetch_assoc();
        }
    }
}

// If an order is found, fetch its ordered items
if ($order) {
    $items_stmt = $conn->prepare("SELECT oi.*, fi.title, fi.image FROM order_items oi LEFT JOIN food_items fi ON oi.food_id = fi.id WHERE oi.order_id = ?");
    $items_stmt->bind_param("i", $order['id']);
    $items_stmt->execute();
    $items_res = $items_stmt->get_result();
    if ($items_res) {
        while ($irow = $items_res->fetch_assoc()) {
            $order_items[] = $irow;
        }
    }
}
?>

<div class="max-w-3xl mx-auto py-4">
    <?php if ($order): ?>
        <!-- If user has multiple orders, show order selector pills -->
        <?php if (count($user_orders) > 1): ?>
            <div class="bg-white p-3 rounded border shadow-sm mb-4">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <span class="fs-7 fw-bold text-dark"><i class="fas fa-list me-1 text-danger"></i> Your Orders (<?php echo count($user_orders); ?>):</span>
                    <div class="d-flex gap-2 flex-wrap">
                        <?php foreach ($user_orders as $uo): ?>
                            <a href="order_tracking.php?order_id=<?php echo $uo['id']; ?>" class="btn btn-sm <?php echo $uo['id'] == $order['id'] ? 'btn-danger fw-bold' : 'btn-outline-secondary'; ?>">
                                #<?php echo $uo['id']; ?> (<?php echo $uo['order_status']; ?>)
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="card border rounded shadow-sm bg-white p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4 flex-wrap gap-2">
                <div>
                    <h3 class="font-serif font-bold text-dark mb-0">Track Order #<?php echo $order['id']; ?></h3>
                    <span class="text-muted fs-7">Placed on <?php echo date('d M Y, h:i A', strtotime($order['order_date'])); ?></span>
                </div>
                <div>
                    <?php 
                    $badge_class = 'bg-danger';
                    if ($order['order_status'] === 'Delivered') $badge_class = 'bg-success';
                    elseif ($order['order_status'] === 'Cancelled') $badge_class = 'bg-dark';
                    elseif ($order['order_status'] === 'Preparing') $badge_class = 'bg-warning text-dark';
                    ?>
                    <span class="badge <?php echo $badge_class; ?> fs-7 font-bold px-3 py-2 text-uppercase shadow-sm">
                        Status: <?php echo htmlspecialchars($order['order_status']); ?>
                    </span>
                </div>
            </div>

            <!-- Timeline Progress -->
            <?php 
            $status = $order['order_status'];
            $is_step1 = true;
            $is_step2 = in_array($status, ['Preparing', 'Out for Delivery', 'Delivered']);
            $is_step3 = in_array($status, ['Out for Delivery', 'Delivered']);
            $is_step4 = ($status === 'Delivered');
            ?>
            <div class="row text-center my-4 g-2">
                <div class="col-3">
                    <div class="w-10 h-10 mx-auto rounded-circle <?php echo $is_step1 ? 'bg-danger text-white shadow' : 'bg-secondary text-white'; ?> d-flex align-items-center justify-content-center fw-bold mb-2" style="width:38px; height:38px;">1</div>
                    <span class="fw-bold <?php echo $is_step1 ? 'text-danger' : 'text-muted'; ?> fs-8 text-uppercase d-block">Order Placed</span>
                </div>
                <div class="col-3">
                    <div class="w-10 h-10 mx-auto rounded-circle <?php echo $is_step2 ? 'bg-danger text-white shadow' : 'bg-secondary text-white'; ?> d-flex align-items-center justify-content-center fw-bold mb-2" style="width:38px; height:38px;">2</div>
                    <span class="fw-bold <?php echo $is_step2 ? 'text-danger' : 'text-muted'; ?> fs-8 text-uppercase d-block">Preparing</span>
                </div>
                <div class="col-3">
                    <div class="w-10 h-10 mx-auto rounded-circle <?php echo $is_step3 ? 'bg-danger text-white shadow' : 'bg-secondary text-white'; ?> d-flex align-items-center justify-content-center fw-bold mb-2" style="width:38px; height:38px;">3</div>
                    <span class="fw-bold <?php echo $is_step3 ? 'text-danger' : 'text-muted'; ?> fs-8 text-uppercase d-block">On The Way</span>
                </div>
                <div class="col-3">
                    <div class="w-10 h-10 mx-auto rounded-circle <?php echo $is_step4 ? 'bg-success text-white shadow' : 'bg-secondary text-white'; ?> d-flex align-items-center justify-content-center fw-bold mb-2" style="width:38px; height:38px;">4</div>
                    <span class="fw-bold <?php echo $is_step4 ? 'text-success' : 'text-muted'; ?> fs-8 text-uppercase d-block">Delivered</span>
                </div>
            </div>

            <!-- Customer and Payment Details -->
            <div class="row g-3 bg-light p-3 rounded border fs-7 mt-3">
                <div class="col-md-6">
                    <h6 class="fw-bold text-danger font-serif text-uppercase mb-2"><i class="fas fa-map-marker-alt me-1"></i> Delivery Address</h6>
                    <p class="mb-0 fw-bold text-dark"><?php echo htmlspecialchars($order['customer_name']); ?></p>
                    <p class="mb-0 text-muted"><?php echo htmlspecialchars($order['address']); ?></p>
                    <p class="mb-0 text-muted">Phone: <strong class="text-dark"><?php echo htmlspecialchars($order['phone']); ?></strong></p>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold text-danger font-serif text-uppercase mb-2"><i class="fas fa-receipt me-1"></i> Payment Details</h6>
                    <p class="mb-0 text-muted">Method: <strong class="text-dark"><?php echo htmlspecialchars($order['payment_method']); ?></strong></p>
                    <p class="mb-0 text-muted">Payment Status: <span class="badge bg-success"><?php echo htmlspecialchars($order['payment_status']); ?></span></p>
                    <p class="mb-0 text-dark fw-bold fs-6 mt-1">Total Amount: <span class="text-danger"><?php echo CURRENCY . number_format($order['total_amount'], 2); ?></span></p>
                </div>
            </div>

            <!-- Items Ordered Section -->
            <?php if (!empty($order_items)): ?>
                <div class="mt-4 border-top pt-3">
                    <h6 class="fw-bold text-dark font-serif mb-3"><i class="fas fa-utensils text-danger me-1"></i> Items in this Order</h6>
                    <ul class="list-group list-group-flush border rounded">
                        <?php foreach ($order_items as $item): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3 fs-7">
                                <div>
                                    <span class="fw-bold text-dark"><?php echo htmlspecialchars($item['title'] ?? 'Food Item'); ?></span>
                                    <span class="text-muted ms-2">x <?php echo $item['quantity']; ?></span>
                                </div>
                                <span class="fw-bold text-dark"><?php echo CURRENCY . number_format($item['price'] * $item['quantity'], 2); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="mt-4 text-center">
                <a href="menu.php" class="btn btn-outline-danger btn-sm font-bold text-uppercase px-4">
                    <i class="fas fa-plus me-1"></i> Order More Food
                </a>
            </div>
        </div>

    <?php elseif ($logged_in_user_id > 0): ?>
        <!-- Logged in user with NO orders -->
        <div class="card border rounded shadow-sm bg-white p-5 text-center my-4">
            <div class="mb-3">
                <span class="p-3 bg-light text-danger rounded-circle d-inline-flex justify-content-center align-items-center" style="width:64px; height:64px;">
                    <i class="fas fa-box-open fs-2"></i>
                </span>
            </div>
            <h4 class="font-serif font-bold text-dark mb-2">No orders found.</h4>
            <p class="text-muted fs-7 mb-4">You haven't placed any food orders yet. Explore our freshly prepared menu and place your first order!</p>
            <div>
                <a href="menu.php" class="btn btn-danger font-bold px-4 py-2 text-uppercase shadow-sm">
                    <i class="fas fa-utensils me-2"></i> Browse Food Menu
                </a>
            </div>
        </div>

    <?php else: ?>
        <!-- Guest / Not Logged In User -->
        <div class="card border rounded shadow-sm bg-white p-5 text-center my-4">
            <div class="mb-3">
                <span class="p-3 bg-light text-danger rounded-circle d-inline-flex justify-content-center align-items-center" style="width:64px; height:64px;">
                    <i class="fas fa-route fs-2"></i>
                </span>
            </div>
            <h4 class="font-serif font-bold text-dark mb-2">Track Your Food Order</h4>
            <p class="text-muted fs-7 mb-4">Please log in to your customer account to view your live orders and real-time delivery status, or enter your Order ID below.</p>
            
            <form action="order_tracking.php" method="GET" class="row justify-content-center g-2 mb-4">
                <div class="col-sm-7 col-md-5">
                    <input type="number" name="order_id" required class="form-control" placeholder="Enter Order # (e.g. 1001)">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-danger font-bold text-uppercase px-3">
                        <i class="fas fa-search me-1"></i> Track
                    </button>
                </div>
            </form>

            <div class="d-flex justify-content-center gap-2">
                <a href="login.php" class="btn btn-outline-dark btn-sm font-bold text-uppercase px-3">
                    <i class="fas fa-sign-in-alt me-1"></i> Login to Account
                </a>
                <a href="register.php" class="btn btn-danger btn-sm font-bold text-uppercase px-3">
                    <i class="fas fa-user-plus me-1"></i> Register
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
