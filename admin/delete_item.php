<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../functions/helper.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) redirect('/japan_surplus/admin/items.php');

$stmt = $conn->prepare("SELECT * FROM items WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();

if (!$item) redirect('/japan_surplus/admin/items.php');

// Delete image file if exists
if ($item['image'] && file_exists(__DIR__ . '/../uploads/' . $item['image'])) {
    unlink(__DIR__ . '/../uploads/' . $item['image']);
}

$del = $conn->prepare("DELETE FROM items WHERE id = ?");
$del->bind_param('i', $id);
$del->execute();

$_SESSION['flash'] = 'Item "' . htmlspecialchars($item['name']) . '" deleted.';
redirect('/japan_surplus/admin/items.php');
?>
