<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../functions/helper.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) redirect('/japan_surplus/index.php');

$stmt = $conn->prepare("SELECT i.*, c.name AS cat_name FROM items i
                         LEFT JOIN categories c ON c.id = i.category_id
                         WHERE i.id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();

if (!$item) redirect('/japan_surplus/index.php');

$pageTitle = htmlspecialchars($item['name']);
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<!-- ===== TOAST NOTIFICATION ===== -->
<div id="cartToast"
     style="position:fixed; bottom:90px; right:20px; z-index:9999;
            background:#331d1d; color:#f2d1b5; border-left:4px solid #9f3434;
            border-radius:8px; padding:12px 18px; box-shadow:0 4px 20px rgba(0,0,0,0.35);
            display:none; align-items:center; gap:10px; max-width:300px; font-size:0.9rem;">
    <span style="font-size:1.3rem;">🛒</span>
    <div>
        <strong style="display:block; color:#e1b486; font-size:0.85rem;">Added to Cart!</strong>
        <span id="toastItemName" style="font-size:0.82rem;"></span>
    </div>
    <button onclick="closeToast()"
            style="background:none; border:none; color:#8d7051;
                   cursor:pointer; font-size:1rem; margin-left:auto; padding:0;">✕</button>
</div>

<!-- ===== LIGHTBOX ===== -->
<div id="lightbox"
     onclick="closeLightbox()"
     style="display:none; position:fixed; inset:0; z-index:10000;
            background:rgba(0,0,0,0.93); align-items:center;
            justify-content:center; cursor:zoom-out;">

    <div style="position:relative; max-width:94vw; max-height:94vh;"
         onclick="event.stopPropagation()">

        <!-- Controls -->
        <div style="position:absolute; top:-46px; right:0;
                    display:flex; gap:6px; z-index:2;">
            <button onclick="zoomIn()"
                    title="Zoom In (+)"
                    style="background:#331d1d; color:#e1b486; border:1px solid #8d7051;
                           border-radius:6px; padding:5px 13px; cursor:pointer; font-size:1rem;">
                🔍+
            </button>
            <button onclick="zoomOut()"
                    title="Zoom Out (-)"
                    style="background:#331d1d; color:#e1b486; border:1px solid #8d7051;
                           border-radius:6px; padding:5px 13px; cursor:pointer; font-size:1rem;">
                🔍−
            </button>
            <button onclick="resetZoom()"
                    style="background:#331d1d; color:#f2d1b5; border:1px solid #8d7051;
                           border-radius:6px; padding:5px 11px; cursor:pointer; font-size:0.82rem;">
                ↺ Reset
            </button>
            <button onclick="closeLightbox()"
                    style="background:#9f3434; color:white; border:none;
                           border-radius:6px; padding:5px 13px; cursor:pointer; font-size:1rem;">
                ✕
            </button>
        </div>

        <!-- Scrollable image container -->
        <div id="zoomContainer"
             style="overflow:auto; max-width:94vw; max-height:86vh;
                    border-radius:8px; border:2px solid #8d7051; background:#1a0a0a;">
            <img id="lightboxImg" src="" alt="Zoom"
                 style="display:block; transform-origin:top left;
                        transition:transform 0.2s ease; cursor:grab;
                        user-select:none; -webkit-user-drag:none;">
        </div>

        <p style="text-align:center; color:#6b4c3b; font-size:0.75rem; margin-top:6px;">
            Click outside or press <kbd style="background:#331d1d;color:#e1b486;padding:1px 5px;border-radius:3px;">Esc</kbd> to close &nbsp;·&nbsp;
            Scroll wheel or <kbd style="background:#331d1d;color:#e1b486;padding:1px 5px;border-radius:3px;">+</kbd> / <kbd style="background:#331d1d;color:#e1b486;padding:1px 5px;border-radius:3px;">−</kbd> to zoom
        </p>
    </div>
</div>

<!-- ===== FLOATING BUTTONS (Scroll Up/Down + Cart) ===== -->
<div style="position:fixed; bottom:24px; right:18px; z-index:8888;
            display:flex; flex-direction:column; gap:8px; align-items:center;">

    <!-- Scroll to Top -->
    <button onclick="window.scrollTo({top:0,behavior:'smooth'})"
            id="btnScrollTop"
            title="Back to Top"
            style="width:42px; height:42px; border-radius:50%; border:none;
                   background:#331d1d; color:#e1b486; font-size:1.1rem;
                   cursor:pointer; box-shadow:0 3px 10px rgba(0,0,0,0.3);
                   display:none; align-items:center; justify-content:center;
                   transition:background 0.2s;"
            onmouseover="this.style.background='#9f3434'"
            onmouseout="this.style.background='#331d1d'">
        ▲
    </button>

    <!-- Scroll to Bottom -->
    <button onclick="window.scrollTo({top:document.body.scrollHeight,behavior:'smooth'})"
            id="btnScrollBottom"
            title="Scroll to Bottom"
            style="width:42px; height:42px; border-radius:50%; border:none;
                   background:#331d1d; color:#e1b486; font-size:1.1rem;
                   cursor:pointer; box-shadow:0 3px 10px rgba(0,0,0,0.3);
                   display:none; align-items:center; justify-content:center;
                   transition:background 0.2s;"
            onmouseover="this.style.background='#9f3434'"
            onmouseout="this.style.background='#331d1d'">
        ▼
    </button>

</div>

<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb" style="font-size:0.88rem;">
            <li class="breadcrumb-item"><a href="/japan_surplus/index.php">Home</a></li>
            <?php if ($item['cat_name']): ?>
            <li class="breadcrumb-item">
                <a href="/japan_surplus/index.php?cat=<?= $item['category_id'] ?>">
                    <?= htmlspecialchars($item['cat_name']) ?>
                </a>
            </li>
            <?php endif; ?>
            <li class="breadcrumb-item active"><?= htmlspecialchars($item['name']) ?></li>
        </ol>
    </nav>

    <div class="row g-4 align-items-start">

        <!-- IMAGE -->
        <div class="col-12 col-md-5">
            <?php if ($item['image'] && file_exists(__DIR__ . '/../uploads/' . $item['image'])): ?>
                <div style="position:relative;">
                    <img src="/japan_surplus/uploads/<?= htmlspecialchars($item['image']) ?>"
                         class="product-detail-img w-100"
                         alt="<?= htmlspecialchars($item['name']) ?>"
                         onclick="openLightbox(this.src)"
                         style="cursor:zoom-in; transition:box-shadow 0.2s, transform 0.2s;"
                         onmouseover="this.style.boxShadow='0 0 0 3px #9f3434'; this.style.transform='scale(1.01)'"
                         onmouseout="this.style.boxShadow='none'; this.style.transform='scale(1)'">
                    <!-- Zoom hint badge -->
                    <div style="position:absolute; bottom:12px; right:12px;
                                background:rgba(51,29,29,0.82); color:#e1b486;
                                font-size:0.72rem; border-radius:5px;
                                padding:3px 9px; pointer-events:none;">
                        🔍 Click to zoom
                    </div>
                </div>
            <?php else: ?>
                <div class="product-detail-img w-100 d-flex align-items-center justify-content-center"
                     style="height:320px; background:var(--cream); border-radius:10px;
                            font-size:6rem; color:var(--tan);">
                    📦
                </div>
            <?php endif; ?>
        </div>

        <!-- DETAILS -->
        <div class="col-12 col-md-7">
            <h1 class="fs-3 fw-bold" style="color:var(--darkbrown);">
                <?= htmlspecialchars($item['name']) ?>
            </h1>

            <div class="mb-3">
                <?= getConditionBadge($item['condition_rating']) ?>
                <?php if ($item['cat_name']): ?>
                <span class="badge ms-1" style="background:var(--tan);">
                    <?= htmlspecialchars($item['cat_name']) ?>
                </span>
                <?php endif; ?>
            </div>

            <div class="product-detail-price mb-3">
                <?= formatPrice($item['price']) ?>
            </div>

            <table class="table table-sm mb-3" style="font-size:0.9rem; max-width:340px;">
                <tr>
                    <td style="color:var(--tan); width:110px;">Availability</td>
                    <td>
                        <?php if ($item['status'] === 'available' && $item['quantity'] > 0): ?>
                            <span class="text-success fw-bold">✔ Available</span>
                            <small class="text-muted">(<?= $item['quantity'] ?> in stock)</small>
                        <?php else: ?>
                            <span class="text-danger fw-bold">✗ Sold Out</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td style="color:var(--tan);">Condition</td>
                    <td>Grade <?= $item['condition_rating'] ?>
                        <?php
                        $condDesc = ['A'=>'Excellent','B'=>'Good','C'=>'Fair'];
                        echo ' — ' . ($condDesc[$item['condition_rating']] ?? '');
                        ?>
                    </td>
                </tr>
            </table>

            <?php if ($item['description']): ?>
            <p style="color:var(--text-mid); line-height:1.7;">
                <?= nl2br(htmlspecialchars($item['description'])) ?>
            </p>
            <?php endif; ?>

            <?php if ($item['status'] === 'available' && $item['quantity'] > 0): ?>
            <div class="d-flex gap-2 flex-wrap mt-3">
                <button onclick="addToCart(<?= $item['id'] ?>, '<?= addslashes(htmlspecialchars($item['name'])) ?>')"
                        class="btn btn-primary-surplus btn-lg px-4">
                    <i class="bi bi-cart-plus me-1"></i> Add to Cart
                </button>
                <a href="/japan_surplus/user/cart.php" class="btn btn-outline-surplus btn-lg">
                    View Cart
                </a>
            </div>
            <?php else: ?>
            <div class="alert-surplus p-3 rounded mt-3">
                This item is currently unavailable.
            </div>
            <?php endif; ?>

            <div class="mt-4">
                <a href="javascript:history.back()" style="color:var(--tan); font-size:0.88rem;">
                    ← Back to listings
                </a>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes slideInToast {
    from { transform: translateX(120%); opacity:0; }
    to   { transform: translateX(0);   opacity:1; }
}
@keyframes fadeOutToast {
    from { opacity:1; }
    to   { opacity:0; transform: translateX(40px); }
}
</style>

<script>
// ===== LIGHTBOX =====
var currentZoom = 1;

function openLightbox(src) {
    document.getElementById('lightboxImg').src = src;
    currentZoom = 1;
    document.getElementById('lightboxImg').style.transform = 'scale(1)';
    document.getElementById('zoomContainer').scrollTop = 0;
    document.getElementById('zoomContainer').scrollLeft = 0;
    var lb = document.getElementById('lightbox');
    lb.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('lightbox').style.display = 'none';
    document.body.style.overflow = '';
}

function zoomIn() {
    currentZoom = Math.min(currentZoom + 0.35, 5);
    document.getElementById('lightboxImg').style.transform = 'scale(' + currentZoom + ')';
}

function zoomOut() {
    currentZoom = Math.max(currentZoom - 0.35, 0.4);
    document.getElementById('lightboxImg').style.transform = 'scale(' + currentZoom + ')';
}

function resetZoom() {
    currentZoom = 1;
    document.getElementById('lightboxImg').style.transform = 'scale(1)';
    document.getElementById('zoomContainer').scrollTop = 0;
    document.getElementById('zoomContainer').scrollLeft = 0;
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeLightbox();
    if ((e.key === '+' || e.key === '=') && document.getElementById('lightbox').style.display === 'flex') zoomIn();
    if (e.key === '-' && document.getElementById('lightbox').style.display === 'flex') zoomOut();
});

document.getElementById('lightboxImg').addEventListener('wheel', function(e) {
    if (document.getElementById('lightbox').style.display === 'flex') {
        e.preventDefault();
        if (e.deltaY < 0) zoomIn(); else zoomOut();
    }
}, { passive: false });

// ===== TOAST =====
function addToCart(itemId, itemName) {
    fetch('/japan_surplus/user/cart.php?add=' + itemId)
    .then(function() { showToast(itemName); })
    .catch(function() {
        window.location.href = '/japan_surplus/user/cart.php?add=' + itemId;
    });
}

function showToast(itemName) {
    var toast = document.getElementById('cartToast');
    document.getElementById('toastItemName').textContent = itemName;
    toast.style.display = 'flex';
    toast.style.animation = 'slideInToast 0.35s ease forwards';
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(closeToast, 3500);
}

function closeToast() {
    var toast = document.getElementById('cartToast');
    toast.style.animation = 'fadeOutToast 0.3s ease forwards';
    setTimeout(function() {
        toast.style.display = 'none';
        toast.style.animation = '';
    }, 300);
}

// ===== FLOATING SCROLL BUTTONS =====
var btnTop    = document.getElementById('btnScrollTop');
var btnBottom = document.getElementById('btnScrollBottom');

window.addEventListener('scroll', function() {
    var scrolled = window.scrollY;
    var maxScroll = document.body.scrollHeight - window.innerHeight;

    // Show top button after scrolling 200px
    btnTop.style.display    = scrolled > 200 ? 'flex' : 'none';
    // Show bottom button when not near bottom
    btnBottom.style.display = scrolled < maxScroll - 100 ? 'flex' : 'none';
});

// Initial check
window.dispatchEvent(new Event('scroll'));
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>