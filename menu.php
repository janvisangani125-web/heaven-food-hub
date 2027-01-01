<?php
$page_title = "Food Menu";
require_once __DIR__ . '/includes/header.php';

// Fetch all active categories from database
$all_cats_query = $conn->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY id ASC");
$categories_list = [];
if ($all_cats_query && $all_cats_query->num_rows > 0) {
    while ($c = $all_cats_query->fetch_assoc()) {
        $categories_list[] = $c;
    }
}

// Get filter parameters safely (accepting category, cat_id, cat, and search/q)
$raw_category = isset($_GET['category']) ? trim($_GET['category']) : (isset($_GET['cat_id']) ? trim($_GET['cat_id']) : (isset($_GET['cat']) ? trim($_GET['cat']) : '0'));
$category_val = html_entity_decode(urldecode($raw_category), ENT_QUOTES, 'UTF-8');
$search = isset($_GET['q']) && $_GET['q'] !== '' ? trim($_GET['q']) : (isset($_GET['search']) ? trim($_GET['search']) : '');
$max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 1000;

$active_cat_id = 0;
$active_cat_name = '';

if ($category_val !== '0' && $category_val !== '' && strtolower($category_val) !== 'all' && strtolower($category_val) !== 'all categories') {
    if (is_numeric($category_val)) {
        $active_cat_id = intval($category_val);
        foreach ($categories_list as $c) {
            if (intval($c['id']) === $active_cat_id) {
                $active_cat_name = $c['name'];
                break;
            }
        }
    } else {
        $active_cat_name = $category_val;
        foreach ($categories_list as $c) {
            if (strcasecmp($c['name'], $category_val) === 0 || stripos($c['name'], $category_val) !== false || stripos($category_val, $c['name']) !== false) {
                $active_cat_id = intval($c['id']);
                $active_cat_name = $c['name'];
                break;
            }
        }
    }
}

// Build SQL query conditions
$where = ["f.is_available = 1", "f.price <= $max_price"];

if ($active_cat_id > 0) {
    $where[] = "f.category_id = " . intval($active_cat_id);
} elseif (!empty($active_cat_name)) {
    $escaped_name = $conn->real_escape_string($active_cat_name);
    $where[] = "c.name LIKE '%$escaped_name%'";
}

if (!empty($search)) {
    $search_safe = $conn->real_escape_string($search);
    $where[] = "(f.title LIKE '%$search_safe%' OR f.description LIKE '%$search_safe%' OR c.name LIKE '%$search_safe%')";
}

$where_clause = implode(" AND ", $where);
$sql = "SELECT f.*, c.name as category_name FROM food_items f JOIN categories c ON f.category_id = c.id WHERE $where_clause ORDER BY f.category_id ASC, f.id ASC";
$result = $conn->query($sql);
?>

<div class="py-2">
    <!-- Top Filter Bar -->
    <div class="card border shadow-sm bg-white p-3 mb-4 rounded-3">
        <form action="menu.php" method="GET" class="row g-3 align-items-end" id="menuFilterForm">
            <div class="col-md-4">
                <label class="form-label font-bold text-uppercase fs-8 text-muted mb-1"><i class="fas fa-search me-1 text-danger"></i> Search Food</label>
                <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>" class="form-control form-control-sm" placeholder="Burgers, thalis, pizzas, dosas...">
            </div>

            <div class="col-md-3">
                <label class="form-label font-bold text-uppercase fs-8 text-muted mb-1"><i class="fas fa-list me-1 text-danger"></i> Category</label>
                <select name="category" id="categoryDropdown" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="0" <?php echo ($active_cat_id === 0 && empty($active_cat_name)) ? 'selected' : ''; ?>>All Categories</option>
                    <?php foreach ($categories_list as $cat): ?>
                        <?php 
                        $is_selected = ($active_cat_id === intval($cat['id'])) || (strcasecmp($active_cat_name, $cat['name']) === 0);
                        ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $is_selected ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label font-bold text-uppercase fs-8 text-muted mb-1"><i class="fas fa-tag me-1 text-danger"></i> Max Price: <span class="text-danger fw-bold" id="priceDisplay">₹<?php echo $max_price; ?></span></label>
                <input type="range" name="max_price" min="50" max="1000" step="25" value="<?php echo $max_price; ?>" class="form-range" oninput="document.getElementById('priceDisplay').innerText = '₹' + this.value" onchange="this.form.submit()">
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-danger btn-sm w-100 font-bold text-uppercase py-1.5"><i class="fas fa-filter me-1"></i> Filter</button>
            </div>
        </form>

        <!-- Quick Category Pills -->
        <div class="d-flex gap-1 overflow-auto pt-3 mt-2 border-top">
            <a href="menu.php?category=0<?php echo !empty($search) ? '&q='.urlencode($search) : ''; ?>&max_price=<?php echo $max_price; ?>" class="btn btn-sm <?php echo ($active_cat_id === 0 && empty($active_cat_name)) ? 'btn-danger fw-bold text-white' : 'btn-outline-secondary'; ?> rounded-pill px-3 py-1 fs-8 fw-bold text-nowrap">
                All
            </a>
            <?php foreach ($categories_list as $cat): ?>
                <?php 
                $is_sel = ($active_cat_id === intval($cat['id'])) || (strcasecmp($active_cat_name, $cat['name']) === 0);
                ?>
                <a href="menu.php?category=<?php echo $cat['id']; ?><?php echo !empty($search) ? '&q='.urlencode($search) : ''; ?>&max_price=<?php echo $max_price; ?>" class="btn btn-sm <?php echo $is_sel ? 'btn-danger fw-bold text-white' : 'btn-outline-secondary'; ?> rounded-pill px-3 py-1 fs-8 fw-bold text-nowrap">
                    <?php echo htmlspecialchars($cat['name']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Food Items Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="text-danger text-uppercase fw-bold fs-7 tracking-wider block">Gourmet Selection</span>
            <h2 class="font-serif font-bold text-dark h3 mb-0">Our Food Menu</h2>
        </div>
        <span class="badge bg-dark text-white px-3 py-2 fs-7 fw-bold"><?php echo ($result) ? $result->num_rows : 0; ?> Items Available</span>
    </div>

    <!-- 4-Column Food Items Grid -->
    <div class="row g-4">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php $sr_no = 1; while ($food = $result->fetch_assoc()): ?>
                <div class="col-12 col-sm-6 col-md-6 col-lg-3">
                    <div class="food-card shadow-sm">
                        <div class="food-card-img-wrapper">
                            <img src="<?php echo htmlspecialchars($food['image']); ?>" class="food-card-img" alt="<?php echo htmlspecialchars($food['title']); ?>">
                            <span class="position-absolute top-0 start-0 bg-danger text-white fs-8 fw-bold px-2 py-1 m-2 rounded shadow">
                                #<?php echo $sr_no++; ?>
                            </span>
                            <span class="position-absolute top-0 end-0 bg-dark text-white fs-8 fw-bold px-2 py-1 m-2 rounded shadow opacity-90">
                                <i class="fas fa-star text-warning me-1"></i><?php echo $food['rating']; ?>
                            </span>
                        </div>
                        <div class="food-card-body">
                            <div>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle text-uppercase fs-8 fw-bold mb-2"><?php echo htmlspecialchars($food['category_name']); ?></span>
                                <h5 class="food-card-title">
                                    <a href="food_details.php?id=<?php echo $food['id']; ?>" class="text-dark text-decoration-none hover-danger"><?php echo htmlspecialchars($food['title']); ?></a>
                                </h5>
                                <p class="food-card-desc"><?php echo htmlspecialchars($food['description']); ?></p>
                            </div>
                            <div class="food-card-footer">
                                <span class="fs-5 fw-bold text-danger"><?php echo CURRENCY . number_format($food['price'], 2); ?></span>
                                <a href="cart.php?action=add&id=<?php echo $food['id']; ?>" class="btn btn-dark btn-sm text-uppercase fw-bold px-3 py-1.5 fs-8">
                                    <i class="fas fa-shopping-cart me-1"></i> Add
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted fs-6 mb-2">No food items found matching your filters.</p>
                <a href="menu.php" class="btn btn-outline-danger btn-sm text-uppercase fw-bold">Reset Filters</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
