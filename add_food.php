<?php
require_once __DIR__ . '/../../frontend/includes/db_connect.php';
require_once __DIR__ . '/../../frontend/includes/session.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = intval($_POST['category_id']);
    $title = clean_input($_POST['title']);
    $description = clean_input($_POST['description']);
    $price = floatval($_POST['price']);
    $rating = floatval($_POST['rating']);
    $is_veg = isset($_POST['is_veg']) ? intval($_POST['is_veg']) : 1;
    $image = clean_input($_POST['image']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    $stmt = $conn->prepare("INSERT INTO food_items (category_id, title, description, price, rating, is_veg, image, is_featured, is_available) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)");
    $stmt->bind_param("issddisi", $category_id, $title, $description, $price, $rating, $is_veg, $image, $is_featured);

    if ($stmt->execute()) {
        set_flash('success', 'New food item added to the menu!');
        header('Location: manage_food.php');
        exit;
    } else {
        set_flash('danger', 'Error adding food item.');
    }
}

$categories_res = $conn->query("SELECT * FROM categories WHERE is_active = 1");
require_once __DIR__ . '/admin_header.php';
?>

<div class="max-w-2xl mx-auto py-3">
    <div class="card border rounded shadow-sm bg-white p-4">
        <h4 class="font-serif font-bold text-dark border-bottom pb-2 mb-4"><i class="fas fa-plus-circle text-danger me-2"></i> Add New Food Item</h4>

        <form action="add_food.php" method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label font-bold text-uppercase fs-8 text-muted">Food Title</label>
                <input type="text" name="title" required class="form-control" placeholder="e.g. Tandoori Chicken Pizza">
            </div>
            <div class="col-md-6">
                <label class="form-label font-bold text-uppercase fs-8 text-muted">Category</label>
                <select name="category_id" required class="form-select">
                    <?php if ($categories_res): ?>
                        <?php while ($cat = $categories_res->fetch_assoc()): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label font-bold text-uppercase fs-8 text-muted">Price (₹)</label>
                <input type="number" name="price" step="0.01" required class="form-control" placeholder="299.00">
            </div>
            <div class="col-md-6">
                <label class="form-label font-bold text-uppercase fs-8 text-muted">Rating (0 - 5)</label>
                <input type="number" name="rating" step="0.1" value="4.8" min="1" max="5" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label font-bold text-uppercase fs-8 text-muted">Image URL</label>
                <input type="url" name="image" required class="form-control" placeholder="https://images.unsplash.com/...">
            </div>
            <div class="col-12">
                <label class="form-label font-bold text-uppercase fs-8 text-muted">Description</label>
                <textarea name="description" rows="3" required class="form-control" placeholder="Enter ingredients & flavor details"></textarea>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured">
                    <label class="form-check-label font-bold text-dark fs-7" for="isFeatured">Mark as Chef Special / Featured Item</label>
                </div>
            </div>
            <div class="col-12 pt-2">
                <button type="submit" class="btn btn-danger font-bold text-uppercase px-4 py-2 shadow">Save Food Item</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
