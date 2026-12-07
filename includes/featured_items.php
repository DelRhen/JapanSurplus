<?php
// ============================================================
// featured_items.php — FEATURED SECTION
// Location: japan_surplus/includes/featured_items.php
//
// Include this in index.php to show the Featured/Hot Items
// section powered by OOP classes.
//
// HOW TO USE IN index.php:
//   include __DIR__ . '/includes/featured_items.php';
// ============================================================

require_once __DIR__ . '/../classes/Product.inc.php';
require_once __DIR__ . '/../classes/HotItem.inc.php';
require_once __DIR__ . '/../classes/SaleItem.inc.php';
require_once __DIR__ . '/../classes/NewArrival.inc.php';

// ── Fetch HOT items: lowest stock available items (selling fast)
$hotQuery = $conn->query("
    SELECT i.*, c.name AS cat_name
    FROM items i
    LEFT JOIN categories c ON c.id = i.category_id
    WHERE i.status = 'available' AND i.quantity > 0
    ORDER BY i.quantity ASC, i.created_at DESC
    LIMIT 4
");

// ── Fetch SALE items: highest priced items (best deals to highlight)
$saleQuery = $conn->query("
    SELECT i.*, c.name AS cat_name
    FROM items i
    LEFT JOIN categories c ON c.id = i.category_id
    WHERE i.status = 'available' AND i.quantity > 0
    ORDER BY i.price DESC
    LIMIT 4
");

// ── Fetch NEW items: most recently added
$newQuery = $conn->query("
    SELECT i.*, c.name AS cat_name
    FROM items i
    LEFT JOIN categories c ON c.id = i.category_id
    WHERE i.status = 'available' AND i.quantity > 0
    ORDER BY i.created_at DESC
    LIMIT 4
");

// Build arrays of objects using OOP classes
$hotItems  = [];
$saleItems = [];
$newItems  = [];

if ($hotQuery) {
    while ($row = $hotQuery->fetch_assoc()) {
        $reason     = HotItem::detectReason($row['quantity']);
        $hotItems[] = new HotItem($row, $reason);
    }
}

if ($saleQuery) {
    while ($row = $saleQuery->fetch_assoc()) {
        // Discount varies by condition: A=10%, B=15%, C=20%
        $disc = match($row['condition_rating']) {
            'A'     => 10,
            'B'     => 15,
            'C'     => 20,
            default => 10
        };
        $saleItems[] = new SaleItem($row, $disc);
    }
}

if ($newQuery) {
    while ($row = $newQuery->fetch_assoc()) {
        $newArrival = new NewArrival($row, 14);
        // Only include if it's actually new (within 14 days)
        // If no new items, still show the most recent ones
        $newItems[] = $newArrival;
    }
}

// ── Only render a section if it has items
function renderFeaturedSection(string $title, string $subtitle, array $items): void {
    if (empty($items)) return;
    echo "
    <div class='mb-5'>
        <h2 class='section-title'>{$title}</h2>
        <p style='color:var(--tan); font-size:0.9rem; margin-top:-0.75rem; margin-bottom:1rem;'>
            {$subtitle}
        </p>
        <div class='row g-3 row-cols-2 row-cols-sm-3 row-cols-md-4'>";

    foreach ($items as $item) {
        echo "<div class='col'>" . $item->renderCard() . "</div>";
    }

    echo "  </div>
    </div>";
}
?>

<!-- ===== FEATURED SECTIONS ===== -->
<div class="container" style="padding-top:0.5rem;">

    <?php
    //  HOT ITEMS — low stock = selling fast
    renderFeaturedSection(
        'Hot Items',
        'Selling fast Items',
        $hotItems
    );

    //  ON SALE — highlighted deals
    renderFeaturedSection(
        'Special Deals',
        'Best value items',
        $saleItems
    );
    
    //  NEW ARRIVALS — recently added
    renderFeaturedSection(
        'New Arrivals',
        'Fresh items just added to the store!',
        $newItems
    );
    ?>

</div>
