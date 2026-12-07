<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../functions/helper.php';
requireAdmin();

$pageTitle = 'Manage Items';
$isAdmin = true;

$search = isset($_GET['q']) ? sanitize($_GET['q']) : '';
$cat_id = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

$where = ['1=1'];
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
        $whereStr ORDER BY i.created_at DESC";

$stmt = $conn->prepare($sql);
if ($types) $stmt->bind_param($types, ...$params);
$stmt->execute();
$items = $stmt->get_result();

$cats = $conn->query("SELECT * FROM categories ORDER BY name");

include __DIR__ . '/../includes/admin_header.php';
?>

<div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
    <a href="/japan_surplus/admin/add_item.php" class="btn btn-primary-surplus">
        <i class="bi bi-plus-circle me-1"></i> Add Item
    </a>

    <form method="GET" class="d-flex gap-2 flex-wrap ms-auto">
        <select name="cat" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
            <option value="0">All Categories</option>
            <?php if ($cats) while ($cat = $cats->fetch_assoc()): ?>
            <option value="<?= $cat['id'] ?>" <?= $cat_id == $cat['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['name']) ?>
            </option>
            <?php endwhile; ?>
        </select>
        <div class="input-group input-group-sm">
            <input type="text" name="q" class="form-control" placeholder="Search items..."
                   value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-primary-surplus" type="submit"><i class="bi bi-search"></i></button>
        </div>
    </form>
</div>

<div class="table-responsive form-card p-0" style="overflow:hidden;">
    <table class="table table-hover mb-0" style="font-size:0.88rem;">
        <thead>
            <tr style="background:var(--darkbrown); color:var(--cream);">
                <th style="width:52px;">Img</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Condition</th>
                <th>Qty</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($items->num_rows === 0): ?>
            <tr><td colspan="8" class="text-center text-muted py-4">No items found.</td></tr>
            <?php else: ?>
            <?php while ($item = $items->fetch_assoc()): ?>
            <tr>
                <td>
                    <?php if ($item['image'] && file_exists(__DIR__ . '/../uploads/' . $item['image'])): ?>
                        <img src="/japan_surplus/uploads/<?= htmlspecialchars($item['image']) ?>"
                             width="44" height="44" style="object-fit:cover; border-radius:5px;">
                    <?php else: ?>
                        <div style="width:44px;height:44px;background:var(--cream);border-radius:5px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;">📦</div>
                    <?php endif; ?>
                </td>
                <td class="fw-600" style="max-width:200px;">
                    <span style="color:var(--darkbrown); font-weight:600;">
                        <?= htmlspecialchars($item['name']) ?>
                    </span>
                </td>
                <td><?= htmlspecialchars($item['cat_name'] ?? '—') ?></td>
                <td style="color:var(--crimson); font-weight:700;"><?= formatPrice($item['price']) ?></td>
                <td><?= getConditionBadge($item['condition_rating']) ?></td>
                <td>
                    <?php if ($item['quantity'] <= 2): ?>
                        <span class="badge bg-danger"><?= $item['quantity'] ?></span>
                    <?php else: ?>
                        <?= $item['quantity'] ?>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($item['status'] === 'available'): ?>
                        <span class="badge bg-success">Available</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Sold</span>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="/japan_surplus/admin/edit_item.php?id=<?= $item['id'] ?>"
                           class="btn btn-sm btn-outline-surplus" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="/japan_surplus/admin/delete_item.php?id=<?= $item['id'] ?>"
                           class="btn btn-sm" style="color:var(--crimson); border:1px solid var(--crimson);"
                           title="Delete"
                           onclick="return confirmDelete('Delete \"<?= addslashes($item['name']) ?>\"?')">
                            <i class="bi bi-trash3"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>