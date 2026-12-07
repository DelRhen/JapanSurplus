<?php
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireAdmin() {
    if (!isAdmin()) {
        redirect('../index.php');
    }
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('../index.php?msg=login_required');
    }
}

function formatPrice($price) {
    return '₱' . number_format($price, 2);
}

function getConditionBadge($cond) {
    $map = [
        'A' => ['label' => 'Grade A', 'class' => 'success'],
        'B' => ['label' => 'Grade B', 'class' => 'warning'],
        'C' => ['label' => 'Grade C', 'class' => 'danger'],
    ];
    $c = $map[$cond] ?? ['label' => $cond, 'class' => 'secondary'];
    return "<span class='badge bg-{$c['class']}'>{$c['label']}</span>";
}

function uploadImage($file, $uploadDir = '../uploads/') {
    if ($file['error'] !== UPLOAD_ERR_OK) return null;

    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowed)) return null;

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('item_', true) . '.' . $ext;
    $dest = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return $filename;
    }
    return null;
}

function getCartCount() {
    return isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;
}
?>
