<?php
require_once __DIR__ . '/../../frontend/includes/db_connect.php';
require_once __DIR__ . '/../../frontend/includes/session.php';
require_admin();

$id = isset($_GET['id']) ? intval($_GET['id']) : (isset($_POST['id']) ? intval($_POST['id']) : 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $category_id = intval($_POST['category_id']);
    $title = clean_input($_POST['title']);
    $description = clean_input($_POST['description']);
    $price = floatval($_POST['price']);
    $rating = floatval($_POST['rating']);
    $is_veg = isset($_POST['is_veg']) ? intval($_POST['is_veg']) : 1;
    $image = clean_input($_POST['image']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE food_items SET category_id=?, title=?, description=?, price=?, rating=?, is_veg=?, image=?, is_featured=? WHERE id=?");
    $stmt->bind_param("issddisii", $category_id, $title, $description, $price, $rating, $is_veg, $image, $is_featured, $id);

    if ($stmt->execute()) {
        set_flash('success', 'Food item updated successfully.');
        header('Location: manage_food.php');
        exit;
    }
}

$stmt = $conn->prepare("SELECT * FROM food_items WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$food = ($res && $res->num_rows > 0) ? $res->fetch_assoc() : null;

if (!$food) {
    header('Location: manage_food.php');
    exit;
}

$categories_res = $conn->query("SELECT * FROM categories WHERE is_active = 1");
require_once __DIR__ . '/admin_header.php';
?>

<div class="max-w-2xl mx-auto py-3">
    <div class="card border rounded shadow-sm bg-white p-4">
        <h4 class="font-serif font-bold text-dark border-bottom pb-2 mb-4"><i class="fas fa-edit text-danger me-2"></i> Edit Food Item #<?php echo $food['id']; ?></h4>

        <form action="edit_food.php" method="POST" class="row g-3">
            <input type="hidden" name="id" value="<?php echo $food['id']; ?>">
            <div class="col-md-6">
                <label class="form-label font-bold text-uppercase fs-8 text-muted">Food Title</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($food['title']); ?>" required class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label font-bold text-uppercase fs-8 text-muted">Category</label>
                <select name="category_id" required class="form-select">
                    <?php if ($categories_res): ?>
                        <?php while ($cat = $categories_res->fetch_assoc()): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo $food['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label font-bold text-uppercase fs-8 text-muted">Price (₹)</label>
                <input type="number" name="price" step="0.01" value="<?php echo $food['price']; ?>" required class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label font-bold text-uppercase fs-8 text-muted">Rating</label>
                <input type="number" name="rating" step="0.1" value="<?php echo $food['rating']; ?>" min="1" max="5" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label font-bold text-uppercase fs-8 text-muted">Image URL</label>
                <input type="url" name="image" value="<?php echo htmlspecialchars($food['image']); ?>" required class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label font-bold text-uppercase fs-8 text-muted">Description</label>
                <textarea name="description" rows="3" required class="form-control"><?php echo htmlspecialchars($food['description']); ?></textarea>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured" <?php echo $food['is_featured'] ? 'checked' : ''; ?>>
                    <label class="form-check-label font-bold text-dark fs-7" for="isFeatured">Mark as Chef Special / Featured Item</label>
                </div>
            </div>
            <div class="col-12 pt-2">
                <button type="submit" class="btn btn-danger font-bold text-uppercase px-4 py-2 shadow">Update Food Item</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
