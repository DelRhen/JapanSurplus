<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../functions/helper.php';

$pageTitle = 'Checkout';

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) redirect('/japan_surplus/user/cart.php');

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['customer_name'] ?? '');
    $contact = sanitize($_POST['contact'] ?? '');
    $address = sanitize($_POST['address'] ?? '');

    if (!$name || !$contact) {
        $error = 'Please fill in all required fields.';
    } else {
        $total = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart));

        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare("INSERT INTO orders (customer_name, contact, address, total_amount) VALUES (?,?,?,?)");
            $stmt->bind_param('sssd', $name, $contact, $address, $total);
            $stmt->execute();
            $orderId = $conn->insert_id;

            $stmtOI = $conn->prepare("INSERT INTO order_items (order_id, item_id, quantity, price) VALUES (?,?,?,?)");
            $stmtUQ = $conn->prepare("UPDATE items SET quantity = quantity - ? WHERE id = ?");

            foreach ($cart as $row) {
                $stmtOI->bind_param('iiid', $orderId, $row['id'], $row['qty'], $row['price']);
                $stmtOI->execute();
                $stmtUQ->bind_param('ii', $row['qty'], $row['id']);
                $stmtUQ->execute();
            }

            $conn->commit();
            unset($_SESSION['cart']);
            $success = "Order #$orderId placed successfully! We will contact you soon.";
        } catch (Exception $e) {
            $conn->rollback();
            $error = 'Order failed. Please try again.';
        }
    }
}

$total = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart));

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="container py-4" style="max-width:820px;">
    <h2 class="section-title">Checkout</h2>

    <?php if ($success): ?>
    <div class="alert alert-success auto-dismiss">
        <i class="bi bi-check-circle me-2"></i> <?= $success ?>
        <div class="mt-2">
            <a href="/japan_surplus/index.php" class="btn btn-primary-surplus btn-sm">Continue Shopping</a>
        </div>
    </div>
    <?php else: ?>

    <?php if ($error): ?>
    <div class="alert alert-danger auto-dismiss"><?= $error ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Form -->
        <div class="col-12 col-md-7">
            <div class="form-card">
                <h5 class="fw-bold mb-3" style="color:var(--darkbrown);">Your Details</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="customer_name" class="form-control"
                               placeholder="e.g. Juan Dela Cruz" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Number *</label>
                        <input type="text" name="contact" class="form-control"
                               placeholder="e.g. 09XX-XXX-XXXX" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Delivery Address</label>
                        <textarea name="address" class="form-control" rows="3"
                                  placeholder="Street, Barangay, City, Province"></textarea>
                    </div>
                    <div class="alert-surplus p-3 rounded mb-3" style="font-size:0.88rem;">
                        <i class="bi bi-info-circle me-1"></i>
                        Payment & delivery details will be coordinated after order confirmation.
                    </div>
                    <button type="submit" class="btn btn-primary-surplus w-100 btn-lg">
                        <i class="bi bi-bag-check me-1"></i> Place Order
                    </button>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-12 col-md-5">
            <div class="cart-total-box">
                <h5 class="fw-bold mb-3" style="color:var(--darkbrown);">Order Summary</h5>
                <?php foreach ($cart as $row): ?>
                <div class="d-flex justify-content-between mb-2" style="font-size:0.88rem;">
                    <span><?= htmlspecialchars($row['name']) ?> × <?= $row['qty'] ?></span>
                    <span><?= formatPrice($row['price'] * $row['qty']) ?></span>
                </div>
                <?php endforeach; ?>
                <hr style="border-color:var(--tan);">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Total</span>
                    <span class="cart-total-amount"><?= formatPrice($total) ?></span>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
