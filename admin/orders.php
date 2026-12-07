<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../functions/helper.php';
requireAdmin();

$pageTitle = 'Orders';
$isAdmin = true;

$error   = '';
$success = '';

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $orderId   = (int)$_POST['order_id'];
    $newStatus = sanitize($_POST['status']);
    $allowed   = ['pending','confirmed','completed','cancelled'];

    if (in_array($newStatus, $allowed)) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param('si', $newStatus, $orderId);
        $stmt->execute();
        $success = "Order #$orderId status updated to " . ucfirst($newStatus) . ".";
    }
}

// Filter
$filterStatus = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$where = $filterStatus ? "WHERE status = '" . $conn->real_escape_string($filterStatus) . "'" : '';

$orders = $conn->query("SELECT * FROM orders $where ORDER BY created_at DESC");

// View order detail
$viewOrder = null;
$orderItems = [];
if (isset($_GET['view'])) {
    $vid = (int)$_GET['view'];
    $vs  = $conn->prepare("SELECT * FROM orders WHERE id = ?");
    $vs->bind_param('i', $vid);
    $vs->execute();
    $viewOrder = $vs->get_result()->fetch_assoc();

    if ($viewOrder) {
        $ois = $conn->prepare("SELECT oi.*, i.name AS item_name, i.image FROM order_items oi
                                LEFT JOIN items i ON i.id = oi.item_id
                                WHERE oi.order_id = ?");
        $ois->bind_param('i', $vid);
        $ois->execute();
        $orderItems = $ois->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

include __DIR__ . '/../includes/admin_header.php';
?>

<?php if ($success): ?>
<div class="alert alert-success auto-dismiss"><i class="bi bi-check-circle me-1"></i> <?= $success ?></div>
<?php endif; ?>

<!-- Filter tabs -->
<div class="d-flex gap-2 flex-wrap mb-3">
    <?php
    $statuses = [''=>'All','pending'=>'Pending','confirmed'=>'Confirmed','completed'=>'Completed','cancelled'=>'Cancelled'];
    foreach ($statuses as $val => $label):
    ?>
    <a href="/japan_surplus/admin/orders.php?status=<?= $val ?>"
       class="cat-pill <?= $filterStatus === $val ? 'active' : '' ?>">
        <?= $label ?>
    </a>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <!-- Orders Table -->
    <div class="col-12 <?= $viewOrder ? 'col-lg-6' : '' ?>">
        <div class="form-card p-0" style="overflow:hidden;">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:0.88rem;">
                    <thead>
                        <tr style="background:var(--darkbrown); color:var(--cream);">
                            <th>#</th>
                            <th>Customer</th>
                            <th>Contact</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$orders || $orders->num_rows === 0): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">No orders found.</td></tr>
                        <?php else: ?>
                        <?php while ($order = $orders->fetch_assoc()): ?>
                        <tr <?= isset($_GET['view']) && $_GET['view'] == $order['id'] ? 'style="background:rgba(242,209,181,0.3);"' : '' ?>>
                            <td><strong>#<?= $order['id'] ?></strong></td>
                            <td><?= htmlspecialchars($order['customer_name']) ?></td>
                            <td><?= htmlspecialchars($order['contact']) ?></td>
                            <td style="color:var(--crimson); font-weight:700;"><?= formatPrice($order['total_amount']) ?></td>
                            <td>
                                <?php
                                $sc = ['pending'=>'warning','confirmed'=>'info','completed'=>'success','cancelled'=>'danger'][$order['status']] ?? 'secondary';
                                ?>
                                <span class="badge bg-<?= $sc ?>"><?= ucfirst($order['status']) ?></span>
                            </td>
                            <td style="color:var(--tan);"><?= date('M j, Y', strtotime($order['created_at'])) ?></td>
                            <td>
                                <a href="?view=<?= $order['id'] ?><?= $filterStatus ? '&status='.$filterStatus : '' ?>"
                                   class="btn btn-sm btn-outline-surplus">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Order Detail -->
    <?php if ($viewOrder): ?>
    <div class="col-12 col-lg-6">
        <div class="form-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <h5 class="fw-bold mb-0" style="color:var(--darkbrown);">
                    Order #<?= $viewOrder['id'] ?>
                </h5>
                <a href="/japan_surplus/admin/orders.php<?= $filterStatus ? '?status='.$filterStatus : '' ?>"
                   class="btn btn-sm btn-outline-surplus">✕ Close</a>
            </div>

            <table class="table table-sm mb-3" style="font-size:0.88rem;">
                <tr><td style="color:var(--tan); width:110px;">Customer</td><td><?= htmlspecialchars($viewOrder['customer_name']) ?></td></tr>
                <tr><td style="color:var(--tan);">Contact</td><td><?= htmlspecialchars($viewOrder['contact']) ?></td></tr>
                <tr><td style="color:var(--tan);">Address</td><td><?= htmlspecialchars($viewOrder['address'] ?: '—') ?></td></tr>
                <tr><td style="color:var(--tan);">Date</td><td><?= date('F j, Y g:i A', strtotime($viewOrder['created_at'])) ?></td></tr>
                <tr>
                    <td style="color:var(--tan);">Total</td>
                    <td style="color:var(--crimson); font-weight:700;"><?= formatPrice($viewOrder['total_amount']) ?></td>
                </tr>
            </table>

            <h6 class="fw-bold mb-2" style="color:var(--darkbrown);">Items Ordered</h6>
            <?php if (empty($orderItems)): ?>
            <p class="text-muted">No items found.</p>
            <?php else: ?>
            <ul class="list-group list-group-flush mb-3">
                <?php foreach ($orderItems as $oi): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0" style="font-size:0.88rem;">
                    <div class="d-flex align-items-center gap-2">
                        <?php if ($oi['image'] && file_exists(__DIR__ . '/../uploads/' . $oi['image'])): ?>
                            <img src="/japan_surplus/uploads/<?= htmlspecialchars($oi['image']) ?>"
                                 width="36" height="36" style="object-fit:cover; border-radius:4px;">
                        <?php else: ?>
                            <span style="font-size:1.3rem;">📦</span>
                        <?php endif; ?>
                        <span><?= htmlspecialchars($oi['item_name'] ?? 'Deleted Item') ?></span>
                    </div>
                    <span style="color:var(--tan);">
                        <?= $oi['quantity'] ?> × <?= formatPrice($oi['price']) ?>
                        = <strong><?= formatPrice($oi['quantity'] * $oi['price']) ?></strong>
                    </span>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>

            <!-- Update Status -->
            <h6 class="fw-bold mb-2" style="color:var(--darkbrown);">Update Status</h6>
            <form method="POST" class="d-flex gap-2">
                <input type="hidden" name="order_id" value="<?= $viewOrder['id'] ?>">
                <select name="status" class="form-select form-select-sm">
                    <?php foreach (['pending','confirmed','completed','cancelled'] as $s): ?>
                    <option value="<?= $s ?>" <?= $viewOrder['status'] === $s ? 'selected' : '' ?>>
                        <?= ucfirst($s) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary-surplus btn-sm px-3">Update</button>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
