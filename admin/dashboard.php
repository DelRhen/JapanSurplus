<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../functions/helper.php';
requireAdmin();

$pageTitle = 'Dashboard';
$isAdmin = true;

// Stats
$totalItems  = $conn->query("SELECT COUNT(*) AS n FROM items WHERE status='available'")->fetch_assoc()['n'];
$soldItems   = $conn->query("SELECT COUNT(*) AS n FROM items WHERE status='sold'")->fetch_assoc()['n'];
$totalOrders = $conn->query("SELECT COUNT(*) AS n FROM orders")->fetch_assoc()['n'];
$revenue     = $conn->query("SELECT IFNULL(SUM(total_amount),0) AS r FROM orders WHERE status='completed'")->fetch_assoc()['r'];
$pendingOrders = $conn->query("SELECT COUNT(*) AS n FROM orders WHERE status='pending'")->fetch_assoc()['n'];

// Recent orders
$recentOrders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 8");

// Low stock items
$lowStock = $conn->query("SELECT * FROM items WHERE quantity <= 2 AND status='available' ORDER BY quantity ASC LIMIT 5");

include __DIR__ . '/../includes/admin_header.php';
?>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card red">
            <div>
                <div class="stat-label">Available Items</div>
                <div class="stat-value"><?= $totalItems ?></div>
            </div>
            <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card brown">
            <div>
                <div class="stat-label">Total Orders</div>
                <div class="stat-value"><?= $totalOrders ?></div>
            </div>
            <div class="stat-icon"><i class="bi bi-receipt"></i></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card tan">
            <div>
                <div class="stat-label">Pending</div>
                <div class="stat-value"><?= $pendingOrders ?></div>
            </div>
            <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card gold">
            <div>
                <div class="stat-label">Revenue</div>
                <div class="stat-value" style="font-size:1.3rem;">₱<?= number_format($revenue, 0) ?></div>
            </div>
            <div class="stat-icon"><i class="bi bi-cash-coin"></i></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Orders -->
    <div class="col-12 col-lg-7">
        <div class="form-card p-0" style="overflow:hidden;">
            <div class="px-3 py-2 d-flex justify-content-between align-items-center"
                 style="background:var(--darkbrown); color:var(--cream);">
                <span class="fw-bold">Recent Orders</span>
                <a href="/japan_surplus/admin/orders.php" style="color:var(--gold); font-size:0.85rem;">View All →</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr style="background:var(--cream);">
                            <th>#</th>
                            <th>Customer</th>
                            <th>Contact</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($recentOrders->num_rows === 0): ?>
                        <tr><td colspan="6" class="text-center text-muted py-3">No orders yet.</td></tr>
                        <?php else: ?>
                        <?php while ($order = $recentOrders->fetch_assoc()): ?>
                        <tr>
                            <td><strong>#<?= $order['id'] ?></strong></td>
                            <td><?= htmlspecialchars($order['customer_name']) ?></td>
                            <td><?= htmlspecialchars($order['contact']) ?></td>
                            <td style="color:var(--crimson); font-weight:600;">
                                <?= formatPrice($order['total_amount']) ?>
                            </td>
                            <td>
                                <?php
                                $statusColors = ['pending'=>'warning','confirmed'=>'info','completed'=>'success','cancelled'=>'danger'];
                                $sc = $statusColors[$order['status']] ?? 'secondary';
                                ?>
                                <span class="badge bg-<?= $sc ?>"><?= ucfirst($order['status']) ?></span>
                            </td>
                            <td style="font-size:0.8rem; color:var(--tan);">
                                <?= date('M j, Y', strtotime($order['created_at'])) ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Low Stock -->
    <div class="col-12 col-lg-5">
        <div class="form-card p-0" style="overflow:hidden;">
            <div class="px-3 py-2 d-flex justify-content-between align-items-center"
                 style="background:var(--crimson); color:white;">
                <span class="fw-bold"><i class="bi bi-exclamation-triangle me-1"></i> Low Stock</span>
                <a href="/japan_surplus/admin/items.php" style="color:var(--cream); font-size:0.85rem;">Manage →</a>
            </div>
            <?php if ($lowStock->num_rows === 0): ?>
            <p class="text-muted text-center py-4 mb-0">All items have sufficient stock.</p>
            <?php else: ?>
            <ul class="list-group list-group-flush">
                <?php while ($ls = $lowStock->fetch_assoc()): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center"
                    style="font-size:0.9rem;">
                    <span><?= htmlspecialchars($ls['name']) ?></span>
                    <span class="badge bg-danger"><?= $ls['quantity'] ?> left</span>
                </li>
                <?php endwhile; ?>
            </ul>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="form-card mt-3">
            <h6 class="fw-bold mb-3" style="color:var(--darkbrown);">Quick Actions</h6>
            <div class="d-grid gap-2">
                <a href="/japan_surplus/admin/add_item.php" class="btn btn-primary-surplus">
                    <i class="bi bi-plus-circle me-1"></i> Add New Item
                </a>
                <a href="/japan_surplus/admin/orders.php" class="btn btn-outline-surplus">
                    <i class="bi bi-receipt me-1"></i> Manage Orders
                </a>
                <a href="/japan_surplus/index.php" target="_blank" class="btn btn-gold">
                    <i class="bi bi-shop me-1"></i> View Store
                </a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
