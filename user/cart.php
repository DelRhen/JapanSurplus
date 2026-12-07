<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../functions/helper.php';

$pageTitle = 'My Cart';

// Add to cart
if (isset($_GET['add'])) {
    $addId = (int)$_GET['add'];
    $stmt = $conn->prepare("SELECT id, name, price, quantity, image FROM items WHERE id = ? AND status='available' AND quantity > 0");
    $stmt->bind_param('i', $addId);
    $stmt->execute();
    $addItem = $stmt->get_result()->fetch_assoc();
    if ($addItem) {
        if (!isset($_SESSION['cart'][$addId])) {
            $_SESSION['cart'][$addId] = ['id'=>$addId,'name'=>$addItem['name'],'price'=>$addItem['price'],'image'=>$addItem['image'],'qty'=>0,'stock'=>$addItem['quantity']];
        }
        if ($_SESSION['cart'][$addId]['qty'] < $addItem['quantity']) {
            $_SESSION['cart'][$addId]['qty']++;
        }
    }
    redirect('/japan_surplus/user/cart.php');
}

// Update qty
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $itemId = (int)$_POST['item_id'];
    $qty    = (int)$_POST['qty'];
    if ($_POST['action'] === 'update') {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$itemId]);
        } else {
            if (isset($_SESSION['cart'][$itemId])) {
                $_SESSION['cart'][$itemId]['qty'] = min($qty, $_SESSION['cart'][$itemId]['stock']);
            }
        }
    } elseif ($_POST['action'] === 'remove') {
        unset($_SESSION['cart'][$itemId]);
    }
    redirect('/japan_surplus/user/cart.php');
}

$cart  = $_SESSION['cart'] ?? [];
$total = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart));

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="container py-4">
    <h2 class="section-title">🛒 My Cart</h2>

    <?php if (empty($cart)): ?>
    <div class="empty-state">
        <i class="bi bi-cart-x"></i>
        <p class="fs-5">Your cart is empty.</p>
        <a href="/japan_surplus/index.php" class="btn btn-primary-surplus">Browse Items</a>
    </div>
    <?php else: ?>
    <div class="row g-4">
        <!-- Cart Table -->
        <div class="col-12 col-lg-8">
            <div class="table-responsive">
                <table class="table cart-table align-middle">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th class="text-center">Price</th>
                            <th class="text-center">Qty</th>
                            <th class="text-center">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart as $row): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <?php if ($row['image'] && file_exists(__DIR__ . '/../uploads/' . $row['image'])): ?>
                                        <img src="/japan_surplus/uploads/<?= htmlspecialchars($row['image']) ?>"
                                             width="52" height="52"
                                             style="object-fit:cover; border-radius:6px; border:1px solid var(--cream);">
                                    <?php else: ?>
                                        <div style="width:52px;height:52px;background:var(--cream);border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:1.6rem;">📦</div>
                                    <?php endif; ?>
                                    <span style="font-weight:600; color:var(--darkbrown); font-size:0.9rem;">
                                        <?= htmlspecialchars($row['name']) ?>
                                    </span>
                                </div>
                            </td>
                            <td class="text-center" style="color:var(--crimson); font-weight:600;">
                                <?= formatPrice($row['price']) ?>
                            </td>
                            <td class="text-center" style="width:120px;">
                                <div class="d-flex align-items-center justify-content-center gap-1">
                                    <button onclick="updateCartQty(<?= $row['id'] ?>, <?= $row['qty']-1 ?>)"
                                            class="btn btn-sm btn-outline-secondary px-2">−</button>
                                    <span class="fw-bold px-2"><?= $row['qty'] ?></span>
                                    <button onclick="updateCartQty(<?= $row['id'] ?>, <?= $row['qty']+1 ?>)"
                                            class="btn btn-sm btn-outline-secondary px-2">+</button>
                                </div>
                            </td>
                            <td class="text-center fw-bold" style="color:var(--darkbrown);">
                                <?= formatPrice($row['price'] * $row['qty']) ?>
                            </td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="item_id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="action" value="remove">
                                    <button class="btn btn-sm" style="color:var(--crimson);" title="Remove">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <a href="/japan_surplus/index.php" class="btn btn-outline-surplus">
                ← Continue Shopping
            </a>
        </div>

        <!-- Order Summary -->
        <div class="col-12 col-lg-4">
            <div class="cart-total-box">
                <h4>Order Summary</h4>
                <hr style="border-color:var(--tan);">
                <div class="d-flex justify-content-between mb-1">
                    <span>Items (<?= array_sum(array_column($cart,'qty')) ?>)</span>
                    <span><?= formatPrice($total) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Shipping</span>
                    <span class="text-muted">To be arranged</span>
                </div>
                <hr style="border-color:var(--tan);">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold">Total</span>
                    <span class="cart-total-amount"><?= formatPrice($total) ?></span>
                </div>
                <a href="/japan_surplus/user/checkout.php" class="btn btn-primary-surplus w-100 btn-lg">
                    Proceed to Checkout <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>