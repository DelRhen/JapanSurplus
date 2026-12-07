<?php
// ============================================================
// SaleItem.inc.php — CHILD CLASS (extends Product)
// Location: japan_surplus/classes/SaleItem.inc.php
//
// Represents an item currently ON SALE with a discount.
//
// Adds:
//   ✅ $discountPercent — how much % off
//   ✅ getSalePrice()   — computed discounted price
//   ✅ getSavings()     — how much the buyer saves
//   ✅ renderCard() override — shows original price crossed out,
//                              sale price, and % badge
// ============================================================

require_once __DIR__ . '/Product.inc.php';

class SaleItem extends Product {

    private float $discountPercent;

    public function __construct(array $dbRow, float $discountPercent = 10.0) {
        parent::__construct($dbRow);

        // Clamp discount between 1% and 90%
        $this->discountPercent = max(1, min(90, $discountPercent));
    }

    public function __toString(): string {
        return "[🏷 SaleItem] " . parent::__toString()
             . " | Discount: {$this->discountPercent}%"
             . " | Sale Price: ₱" . number_format($this->getSalePrice(), 2);
    }

    // ── Computed sale price
    public function getSalePrice(): float {
        return round($this->price * (1 - $this->discountPercent / 100), 2);
    }

    // ── How much the buyer saves
    public function getSavings(): float {
        return round($this->price - $this->getSalePrice(), 2);
    }

    public function getDiscountPercent(): float {
        return $this->discountPercent;
    }

    // ── Override renderCard — shows strikethrough original + sale price
    public function renderCard(): string {
        $img   = $this->getImageHtml();
        $badge = $this->getConditionBadge();
        $disc  = (int)$this->discountPercent;

        $priceHtml = "
            <div style='margin-bottom:4px;'>
                <span style='text-decoration:line-through; color:#8d7051;
                             font-size:0.82rem;'>₱" . number_format($this->price, 2) . "</span>
                <span style='background:#9f3434; color:white; font-size:0.7rem;
                             border-radius:4px; padding:1px 6px; margin-left:4px;
                             font-weight:700;'>-{$disc}%</span>
            </div>
            <div class='price-tag' style='color:#9f3434;'>
                ₱" . number_format($this->getSalePrice(), 2) . "
            </div>
            <div style='font-size:0.76rem; color:#198754; margin-bottom:4px;'>
                You save ₱" . number_format($this->getSavings(), 2) . "!
            </div>";

        return "
        <div class='product-card h-100' style='border:2px solid #e1b486; position:relative;'>

            <!-- 🏷 SALE BADGE -->
            <div style='position:absolute; top:0; right:0; z-index:10;
                        background:#e1b486; color:#331d1d; font-size:0.72rem;
                        font-weight:700; padding:4px 10px;
                        border-radius:0 0 0 8px; letter-spacing:0.05em;'>
                🏷 SALE
            </div>

            <a href='/japan_surplus/user/product.php?id={$this->id}' style='text-decoration:none;'>
                {$img}
            </a>

            <div class='card-body'>
                <div class='card-title'>" . htmlspecialchars($this->name) . "</div>
                {$priceHtml}
                <div class='mb-2'>{$badge}</div>
                <div class='card-footer-actions'>
                    <a href='/japan_surplus/user/product.php?id={$this->id}'
                       class='btn btn-outline-surplus flex-fill' style='font-size:0.8rem;'>View</a>
                    " . ($this->isAvailable() ? "
                    <a href='/japan_surplus/user/cart.php?add={$this->id}'
                       class='btn btn-primary-surplus flex-fill' style='font-size:0.8rem;'>
                       <i class='bi bi-cart-plus'></i>
                    </a>" : "") . "
                </div>
            </div>
        </div>";
    }
}
?>
