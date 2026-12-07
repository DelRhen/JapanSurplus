<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../functions/helper.php';
requireAdmin();

$pageTitle = 'Add Item';
$isAdmin = true;

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = sanitize($_POST['name'] ?? '');
    $cat_id     = (int)($_POST['category_id'] ?? 0);
    $price      = (float)($_POST['price'] ?? 0);
    $condition  = sanitize($_POST['condition_rating'] ?? 'A');
    $quantity   = (int)($_POST['quantity'] ?? 1);
    $desc       = sanitize($_POST['description'] ?? '');
    $status     = sanitize($_POST['status'] ?? 'available');

    if (!$name || $price <= 0) {
        $error = 'Item name and price are required.';
    } else {
        $image = null;
        if (!empty($_FILES['image']['name'])) {
            $image = uploadImage($_FILES['image'], __DIR__ . '/../uploads/');
            if (!$image) $error = 'Invalid image file (JPEG, PNG, GIF, WebP only).';
        }

        if (!$error) {
            $stmt = $conn->prepare("INSERT INTO items (name, category_id, price, condition_rating, quantity, description, image, status) VALUES (?,?,?,?,?,?,?,?)");
            $stmt->bind_param('sidsisss', $name, $cat_id, $price, $condition, $quantity, $desc, $image, $status);
            if ($stmt->execute()) {
                $success = "Item \"$name\" added successfully!";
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
    — <a href="/japan_surplus/admin/items.php">View all items</a> or add another below.
</div>
<?php endif; ?>

<div class="form-card" style="max-width:680px;">
    <h5 class="fw-bold mb-4" style="color:var(--darkbrown);">
        <i class="bi bi-plus-circle me-2"></i>Add New Item
    </h5>

    <form method="POST" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Item Name *</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Panasonic Washing Machine" required>
            </div>

            <div class="col-12 col-sm-6">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select">
                    <option value="0">— Select Category —</option>
                    <?php if ($cats) while ($cat = $cats->fetch_assoc()): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-12 col-sm-6">
                <label class="form-label">Price (₱) *</label>
                <input type="number" name="price" class="form-control" step="0.01" min="0" placeholder="0.00" required>
            </div>

            <div class="col-12 col-sm-4">
                <label class="form-label">Condition Rating</label>
                <select name="condition_rating" class="form-select">
                    <option value="A">Grade A — Excellent</option>
                    <option value="B">Grade B — Good</option>
                    <option value="C">Grade C — Fair</option>
                </select>
            </div>

            <div class="col-12 col-sm-4">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control" value="1" min="0" required>
            </div>

            <div class="col-12 col-sm-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="available">Available</option>
                    <option value="sold">Sold</option>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"
                          placeholder="Item description, features, condition notes..."></textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Item Image</label>
                <input type="file" name="image" class="form-control" accept="image/*"
                       onchange="previewImage(this, 'imgPreview')">
                <img id="imgPreview" src="#" alt="Preview"
                     style="display:none; margin-top:0.75rem; max-height:200px; border-radius:8px; border:1px solid var(--tan);">
            </div>

            <div class="col-12 d-flex gap-2 mt-2">
                <button type="submit" class="btn btn-primary-surplus px-4">
                    <i class="bi bi-plus-circle me-1"></i> Add Item
                </button>
                <a href="/japan_surplus/admin/items.php" class="btn btn-outline-surplus">Cancel</a>
            </div>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
