<?php
$page_title = "Food Item Details";
require_once __DIR__ . '/includes/header.php';

$food_id = isset($_GET['id']) ? intval($_GET['id']) : 1;
$stmt = $conn->prepare("SELECT f.*, c.name as category_name FROM food_items f JOIN categories c ON f.category_id = c.id WHERE f.id = ?");
$stmt->bind_param("i", $food_id);
$stmt->execute();
$res = $stmt->get_result();

if (!$res || $res->num_rows === 0) {
    header('Location: menu.php');
    exit;
}

$food = $res->fetch_assoc();
?>

<div class="card border rounded shadow-sm bg-white p-4 my-4">
    <div class="row g-4 align-items-center">
        <div class="col-md-5">
            <div class="bg-light p-2 rounded border text-center d-flex align-items-center justify-content-center" style="height: 320px;">
                <img src="<?php echo htmlspecialchars($food['image']); ?>" alt="<?php echo htmlspecialchars($food['title']); ?>" class="img-fluid rounded" style="max-height: 100%; max-width: 100%; object-fit: contain;">
            </div>
        </div>
        <div class="col-md-7">
            <span class="badge bg-danger text-uppercase fs-8 font-bold mb-2"><?php echo htmlspecialchars($food['category_name']); ?></span>
            <h2 class="font-serif font-bold text-dark mb-2"><?php echo htmlspecialchars($food['title']); ?></h2>
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge bg-dark"><i class="fas fa-star text-warning me-1"></i><?php echo $food['rating']; ?> / 5.0</span>
                <span class="text-muted fs-7">Authentic Gourmet Recipe</span>
            </div>
            <h3 class="text-danger fw-bold mb-3"><?php echo CURRENCY . number_format($food['price'], 2); ?></h3>
            <p class="text-muted fs-6 mb-4"><?php echo htmlspecialchars($food['description']); ?></p>

            <form action="cart.php" method="GET" class="d-flex align-items-center gap-3">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="id" value="<?php echo $food['id']; ?>">
                <div class="w-25">
                    <input type="number" name="qty" value="1" min="1" max="10" class="form-control">
                </div>
                <button type="submit" class="btn btn-danger font-bold text-uppercase px-4 py-2 shadow">
                    <i class="fas fa-shopping-cart me-2"></i> Add To Cart
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
