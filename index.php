<?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/functions/helper.php';

$pageTitle = 'Home';

// Filters
$search   = isset($_GET['q'])   ? sanitize($_GET['q'])   : '';
$cat_id   = isset($_GET['cat']) ? (int)$_GET['cat']       : 0;

// Build query
$where = ["i.status = 'available'", "i.quantity > 0"];
$params = [];
$types  = '';

if ($search) {
    $where[]  = "i.name LIKE ?";
    $params[] = "%$search%";
    $types   .= 's';
}
if ($cat_id) {
    $where[]  = "i.category_id = ?";
    $params[] = $cat_id;
    $types   .= 'i';
}

$whereStr = 'WHERE ' . implode(' AND ', $where);
$sql = "SELECT i.*, c.name AS cat_name FROM items i
        LEFT JOIN categories c ON c.id = i.category_id
        $whereStr
        ORDER BY i.created_at DESC";

$stmt = $conn->prepare($sql);
if ($types) $stmt->bind_param($types, ...$params);
$stmt->execute();
$items = $stmt->get_result();

// All categories for pills
$cats = $conn->query("SELECT * FROM categories ORDER BY name");

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- HERO -->
<section class="hero-section">
    <div class="container">
        <h1>🇯🇵 Japan Surplus Items</h1>
        <p>Affordable Quality from Japan — Tested & Reliable</p>
        <form method="GET" action="/japan_surplus/index.php" class="search-wrapper mx-auto">
            <div class="input-group">
                <input type="text" class="form-control" name="q"
                       placeholder="Search items..."
                       value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-search" type="submit">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>
        </form>
    </div>
</section>

<!-- FEATURED ITEMS (OOP Classes: HotItem, SaleItem, NewArrival) -->
<?php if (!$search && !$cat_id): ?>
<?php include __DIR__ . '/includes/featured_items.php'; ?>
<?php endif; ?>

<!-- MAIN CONTENT -->
<div class="container py-4">

    <!-- Category pills -->
    <div class="category-pills">
        <a href="/japan_surplus/index.php" class="cat-pill <?= !$cat_id ? 'active' : '' ?>">All</a>
        <?php if ($cats) while ($cat = $cats->fetch_assoc()): ?>
        <a href="/japan_surplus/index.php?cat=<?= $cat['id'] ?>"
           class="cat-pill <?= $cat_id == $cat['id'] ? 'active' : '' ?>">
            <?= htmlspecialchars($cat['name']) ?>
        </a>
        <?php endwhile; ?>
    </div>

    <h2 class="section-title">
        <?php if ($search): ?>
            Search: "<?= htmlspecialchars($search) ?>"
        <?php elseif ($cat_id): ?>
            Category Items
        <?php else: ?>
            🛒 All Items
        <?php endif; ?>
    </h2>

    <?php if ($items->num_rows === 0): ?>
    <div class="empty-state">
        <i class="bi bi-inbox"></i>
        <p class="fs-5">No items found.</p>
        <a href="/japan_surplus/index.php" class="btn-primary-surplus btn">Browse All</a>
    </div>
    <?php else: ?>
    <div class="row g-3 row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5">
        <?php while ($item = $items->fetch_assoc()): ?>
        <div class="col">
            <div class="product-card">
                <?php if ($item['image'] && file_exists(__DIR__ . '/uploads/' . $item['image'])): ?>
                    <img src="/japan_surplus/uploads/<?= htmlspecialchars($item['image']) ?>"
                         alt="<?= htmlspecialchars($item['name']) ?>" loading="lazy">
                <?php else: ?>
                    <div class="no-img">📦</div>
                <?php endif; ?>

                <div class="card-body">
                    <div class="card-title"><?= htmlspecialchars($item['name']) ?></div>
                    <div class="price-tag"><?= formatPrice($item['price']) ?></div>
                    <div class="mb-1">
                        <?= getConditionBadge($item['condition_rating']) ?>
                        <small class="text-muted ms-1"><?= htmlspecialchars($item['cat_name'] ?? '') ?></small>
                    </div>
                    <div class="card-footer-actions">
                        <a href="/japan_surplus/user/product.php?id=<?= $item['id'] ?>"
                           class="btn btn-outline-surplus flex-fill">View</a>
                        <?php if ($item['quantity'] > 0): ?>
                        <a href="/japan_surplus/user/cart.php?add=<?= $item['id'] ?>"
                           class="btn btn-primary-surplus flex-fill">
                            <i class="bi bi-cart-plus"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
