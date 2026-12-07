<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../functions/helper.php';
requireAdmin();

$pageTitle = 'Edit Item';
$isAdmin = true;

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) redirect('/japan_surplus/admin/items.php');

$stmt = $conn->prepare("SELECT * FROM items WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();
if (!$item) redirect('/japan_surplus/admin/items.php');

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = sanitize($_POST['name'] ?? '');
    $cat_id    = (int)($_POST['category_id'] ?? 0);
    $price     = (float)($_POST['price'] ?? 0);
    $condition = sanitize($_POST['condition_rating'] ?? 'A');
    $quantity  = (int)($_POST['quantity'] ?? 0);
    $desc      = sanitize($_POST['description'] ?? '');
    $status    = sanitize($_POST['status'] ?? 'available');

    if (!$name || $price <= 0) {
        $error = 'Item name and price are required.';
    } else {
        $image = $item['image'];
        if (!empty($_FILES['image']['name'])) {
            $newImg = uploadImage($_FILES['image'], __DIR__ . '/../uploads/');
            if ($newImg) {
                // Delete old image
                if ($image && file_exists(__DIR__ . '/../uploads/' . $image)) {
                    unlink(__DIR__ . '/../uploads/' . $image);
                }
                $image = $newImg;
            } else {
                $error = 'Invalid image file.';
            }
        }

        if (!$error) {
            $stmt = $conn->prepare("UPDATE items SET name=?, category_id=?, price=?, condition_rating=?, quantity=?, description=?, image=?, status=? WHERE id=?");
            $stmt->bind_param('sidsisssi', $name, $cat_id, $price, $condition, $quantity, $desc, $image, $status, $id);
            if ($stmt->execute()) {
                $success = "Item updated successfully!";
                // Refresh item data
                $stmt2 = $conn->prepare("SELECT * FROM items WHERE id = ?");
                $stmt2->bind_param('i', $id);
                $stmt2->execute();
                $item = $stmt2->get_result()->fetch_assoc();
            } else {
                $error = 'Database error. Please try again.';
            }
        }
    }
}

$cats = $conn->query("SELECT * FROM categories ORDER BY name");
include __DIR__ . '/../includes/admin_header.php';
?>

<?php if ($error): ?>
<div class="alert alert-danger auto-dismiss"><?= $error ?></div>
<?php endif; ?>
<?php if ($success): ?>
<div class="alert alert-success auto-dismiss">
    <i class="bi bi-check-circle me-1"></i> <?= $success ?>
</div>
<?php endif; ?>

<div class="d-flex align-items-center gap-2 mb-3">
    <a href="/japan_surplus/admin/items.php" class="btn btn-outline-surplus btn-sm">← Back</a>
    <h5 class="mb-0 fw-bold" style="color:var(--darkbrown);">Edit: <?= htmlspecialchars($item['name']) ?></h5>
</div>

<div class="form-card" style="max-width:680px;">
    <form method="POST" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Item Name *</label>
                <input type="text" name="name" class="form-control"
                       value="<?= htmlspecialchars($item['name']) ?>" required>
            </div>

            <div class="col-12 col-sm-6">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select">
                    <option value="0">— Select Category —</option>
                    <?php if ($cats) while ($cat = $cats->fetch_assoc()): ?>
                    <option value="<?= $cat['id'] ?>" <?= $item['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-12 col-sm-6">
                <label class="form-label">Price (₱) *</label>
                <input type="number" name="price" class="form-control" step="0.01" min="0"
                       value="<?= $item['price'] ?>" required>
            </div>

            <div class="col-12 col-sm-4">
                <label class="form-label">Condition</label>
                <select name="condition_rating" class="form-select">
                    <option value="A" <?= $item['condition_rating']==='A' ? 'selected' : '' ?>>Grade A — Excellent</option>
                    <option value="B" <?= $item['condition_rating']==='B' ? 'selected' : '' ?>>Grade B — Good</option>
                    <option value="C" <?= $item['condition_rating']==='C' ? 'selected' : '' ?>>Grade C — Fair</option>
                </select>
            </div>

            <div class="col-12 col-sm-4">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control"
                       value="<?= $item['quantity'] ?>" min="0">
            </div>

            <div class="col-12 col-sm-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="available" <?= $item['status']==='available' ? 'selected' : '' ?>>Available</option>
                    <option value="sold" <?= $item['status']==='sold' ? 'selected' : '' ?>>Sold</option>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($item['description'] ?? '') ?></textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Item Image</label>
                <?php if ($item['image'] && file_exists(__DIR__ . '/../uploads/' . $item['image'])): ?>
                <div class="mb-2">
                    <img src="/japan_surplus/uploads/<?= htmlspecialchars($item['image']) ?>"
                         id="imgPreview"
                         style="max-height:160px; border-radius:8px; border:1px solid var(--tan);">
                    <small class="d-block text-muted mt-1">Current image — upload new to replace</small>
                </div>
                <?php else: ?>
                <img id="imgPreview" src="#" alt="Preview" style="display:none; max-height:160px; border-radius:8px; border:1px solid var(--tan); margin-bottom:0.5rem;">
                <?php endif; ?>
                <input type="file" name="image" class="form-control" accept="image/*"
                       onchange="previewImage(this, 'imgPreview')">
            </div>

            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary-surplus px-4">
                    <i class="bi bi-save me-1"></i> Save Changes
                </button>
                <a href="/japan_surplus/admin/items.php" class="btn btn-outline-surplus">Cancel</a>
            </div>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
