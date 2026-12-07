<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | Admin' : 'Admin Panel' ?> — Japan Surplus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:wght@400;600;700&family=Noto+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/japan_surplus/assets/css/style.css" rel="stylesheet">
    <style>
        body { font-family: 'Noto Sans', sans-serif; background:#faf7f4; }
    </style>
</head>
<body>

<div class="d-flex admin-layout">
    <!-- Sidebar -->
    <div class="admin-sidebar" id="adminSidebar">
        <a class="sidebar-brand d-flex align-items-center gap-2" href="/japan_surplus/admin/dashboard.php">
            🇯🇵 <span>Admin Panel</span>
        </a>
        <nav class="nav flex-column mt-2">
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>"
               href="/japan_surplus/admin/dashboard.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a class="nav-link <?= in_array(basename($_SERVER['PHP_SELF']), ['add_item.php','edit_item.php','delete_item.php']) ? 'active' : '' ?>"
               href="/japan_surplus/admin/add_item.php">
                <i class="bi bi-plus-circle"></i> Add Item
            </a>
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'items.php' ? 'active' : '' ?>"
               href="/japan_surplus/admin/items.php">
                <i class="bi bi-box-seam"></i> Manage Items
            </a>
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'orders.php' ? 'active' : '' ?>"
               href="/japan_surplus/admin/orders.php">
                <i class="bi bi-receipt"></i> Orders
            </a>
            <hr style="border-color:rgba(242,209,181,0.2); margin:0.5rem 1rem;">
            <a class="nav-link" href="/japan_surplus/index.php" target="_blank">
                <i class="bi bi-shop"></i> View Store
            </a>
            <a class="nav-link" href="/japan_surplus/logout.php">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </nav>
    </div>

    <!-- Main -->
    <div class="admin-main">
        <div class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm" id="sidebarToggle" style="color:var(--darkbrown); display:none;">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h6 class="mb-0" style="color:var(--darkbrown); font-weight:700;">
                    <?= isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Dashboard' ?>
                </h6>
            </div>
            <small style="color:var(--tan);">
                Welcome, <strong><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></strong>
            </small>
        </div>
        <div class="p-3 p-md-4">
