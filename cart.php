<?php
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/session.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle cart actions before any output is sent
$action = isset($_GET['action']) ? $_GET['action'] : '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$qty = isset($_GET['qty']) ? intval($_GET['qty']) : 1;

if ($action === 'add' && $id > 0) {
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $qty;
    } else {
        $_SESSION['cart'][$id] = $qty;
    }
    set_flash('success', 'Item added to shopping cart!');
    header('Location: cart.php');
    exit;
}

if ($action === 'remove' && $id > 0) {
    unset($_SESSION['cart'][$id]);
    set_flash('info', 'Item removed from cart.');
    header('Location: cart.php');
    exit;
}

if ($action === 'update' && isset($_POST['qty']) && is_array($_POST['qty'])) {
    foreach ($_POST['qty'] as $item_id => $item_qty) {
        $item_qty = intval($item_qty);
        if ($item_qty <= 0) {
            unset($_SESSION['cart'][$item_id]);
        } else {
            $_SESSION['cart'][$item_id] = $item_qty;
        }
    }
    set_flash('success', 'Cart updated successfully.');
    header('Location: cart.php');
    exit;
}

// Fetch items in cart
$cart_items = [];
$subtotal = 0;
if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
    $result = $conn->query("SELECT * FROM food_items WHERE id IN ($ids)");
    if ($result) {
        while ($item = $result->fetch_assoc()) {
            $quantity = $_SESSION['cart'][$item['id']];
            $item['quantity'] = $quantity;
            $item['item_total'] = $item['price'] * $quantity;
            $subtotal += $item['item_total'];
            $cart_items[] = $item;
        }
    }
}
$delivery_fee = count($cart_items) > 0 ? 40 : 0;
$total = $subtotal + $delivery_fee;

$page_title = "Shopping Cart";
require_once __DIR__ . '/includes/header.php';
?>

<div class="py-4">
    <h2 class="font-serif font-bold text-dark mb-4"><i class="fas fa-shopping-cart text-danger me-2"></i> Your Shopping Cart</h2>

    <?php if (count($cart_items) > 0): ?>
        <form action="cart.php?action=update" method="POST">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border rounded shadow-sm bg-white p-3">
                        <div class="table-responsive">
                            <table class="table align-middle fs-7">
                                <thead class="table-light uppercase fs-8">
                                    <tr>
                                        <th>Food Item</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart_items as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="rounded p-1 bg-light border" style="width: 50px; height: 50px; object-fit: contain;">
                                                    <span class="fw-bold font-serif text-dark"><?php echo htmlspecialchars($item['title']); ?></span>
                                                </div>
                                            </td>
                                            <td class="fw-bold"><?php echo CURRENCY . number_format($item['price'], 2); ?></td>
                                            <td style="width: 100px;">
                                                <input type="number" name="qty[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" max="10" class="form-control form-control-sm">
                                            </td>
                                            <td class="fw-bold text-danger"><?php echo CURRENCY . number_format($item['item_total'], 2); ?></td>
                                            <td>
                                                <a href="cart.php?action=remove&id=<?php echo $item['id']; ?>" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-between pt-2">
                            <a href="menu.php" class="btn btn-outline-dark btn-sm text-uppercase font-bold"><i class="fas fa-arrow-left me-1"></i> Continue Shopping</a>
                            <button type="submit" class="btn btn-dark btn-sm text-uppercase font-bold"><i class="fas fa-sync me-1"></i> Update Quantities</button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border rounded shadow-sm bg-white p-4">
                        <h5 class="font-serif font-bold text-dark border-bottom pb-2 mb-3">Order Summary</h5>
                        <div class="d-flex justify-content-between text-muted fs-7 mb-2">
                            <span>Subtotal</span>
                            <span class="fw-bold text-dark"><?php echo CURRENCY . number_format($subtotal, 2); ?></span>
                        </div>
                        <div class="d-flex justify-content-between text-muted fs-7 mb-3">
                            <span>Delivery Fee</span>
                            <span class="fw-bold text-dark"><?php echo CURRENCY . number_format($delivery_fee, 2); ?></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fs-6 fw-bold mb-4">
                            <span>Total Payable</span>
                            <span class="text-danger"><?php echo CURRENCY . number_format($total, 2); ?></span>
                        </div>
                        <a href="checkout.php" class="btn btn-danger w-100 font-bold text-uppercase py-2.5 shadow">Proceed To Checkout</a>
                    </div>
                </div>
            </div>
        </form>
    <?php else: ?>
        <div class="text-center py-5 bg-white border rounded shadow-sm">
            <i class="fas fa-shopping-basket fs-1 text-muted mb-3"></i>
            <h5 class="font-serif font-bold text-dark">Your cart is currently empty.</h5>
            <p class="text-muted fs-7 mb-3">Explore our delicious menu and add items to your basket!</p>
            <a href="menu.php" class="btn btn-danger font-bold text-uppercase px-4 py-2 fs-7">Explore Food Menu</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
