<?php
require_once __DIR__ . '/admin_header.php';
require_admin();

$foods_result = $conn->query("SELECT f.*, c.name as category_name FROM food_items f JOIN categories c ON f.category_id = c.id ORDER BY f.id DESC");
?>

<div class="py-3">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h3 class="font-serif font-bold text-dark mb-0">Manage Menu Items</h3>
        <a href="add_food.php" class="btn btn-danger font-bold text-uppercase fs-7 shadow"><i class="fas fa-plus me-1"></i> Add Food Item</a>
    </div>

    <div class="card border rounded shadow-sm bg-white p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle fs-7">
                <thead class="table-light uppercase fs-8">
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Item</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Rating</th>
                        <th>Featured</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($foods_result && $foods_result->num_rows > 0): ?>
                        <?php $sr_no = 1; while ($f = $foods_result->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold text-muted">#<?php echo $sr_no++; ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?php echo htmlspecialchars($f['image']); ?>" class="rounded p-1 bg-light border" style="width:40px; height:40px; object-fit:contain;">
                                        <span class="fw-bold font-serif text-dark"><?php echo htmlspecialchars($f['title']); ?></span>
                                    </div>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($f['category_name']); ?></span></td>
                                <td class="fw-bold text-danger"><?php echo CURRENCY . number_format($f['price'], 2); ?></td>
                                <td><i class="fas fa-star text-warning me-1"></i><?php echo $f['rating']; ?></td>
                                <td><?php echo $f['is_featured'] ? '<span class="badge bg-danger">Yes</span>' : '<span class="badge bg-secondary">No</span>'; ?></td>
                                <td>
                                    <a href="edit_food.php?id=<?php echo $f['id']; ?>" class="btn btn-outline-dark btn-sm me-1"><i class="fas fa-edit"></i></a>
                                    <a href="delete_food.php?id=<?php echo $f['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">No food items found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
