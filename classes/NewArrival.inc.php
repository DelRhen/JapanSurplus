<?php

require_once __DIR__ . '/Product.inc.php';

class NewArrival extends Product {

    private int $maxDays;

    public function __construct(array $dbRow, int $maxDays = 14) {
        parent::__construct($dbRow);
        $this->maxDays = $maxDays;
    }

    public function __toString(): string {
        return "[✨ NewArrival] " . parent::__toString()
             . " | Added: " . $this->getNewLabel();
    }

    // ── Is this item still considered "new"?
    public function isNew(): bool {
        return $this->getDaysOld() <= $this->maxDays;
    }

    // ── Human-readable label for how recently it was added
    public function getNewLabel(): string {
        $days = $this->getDaysOld();
        if ($days === 0) return 'Added today!';
        if ($days === 1) return 'Added yesterday';
        if ($days <= 7)  return "Added {$days} days ago";
        if ($days <= 14) return "Added this week";
        return "Added " . date('M j', strtotime($this->created_at));
    }

    // ── Override renderCard — adds ✨ NEW ribbon + arrival date
    public function renderCard(): string {
        $img      = $this->getImageHtml();
        $badge    = $this->getConditionBadge();
        $price    = $this->getFormattedPrice();
        $newLabel = $this->getNewLabel();

        return "
        <div class='product-card h-100' style='border:2px solid #8d7051; position:relative;'>

            <!-- ✨ NEW RIBBON -->
            <div style='position:absolute; top:0; left:0; z-index:10;
                        background:#331d1d; color:#e1b486; font-size:0.72rem;
                        font-weight:700; padding:4px 10px;
                        border-radius:0 0 8px 0; letter-spacing:0.05em;'>
                ✨ NEW
            </div>

            <a href='/japan_surplus/user/product.php?id={$this->id}' style='text-decoration:none;'>
                {$img}
            </a>

            <div class='card-body'>
                <div class='card-title'>" . htmlspecialchars($this->name) . "</div>
                <div class='price-tag'>{$price}</div>
                <div class='mb-1'>{$badge}</div>
                <div style='color:#8d7051; font-size:0.76rem; margin-bottom:6px;'>
                    🕐 {$newLabel}
                </div>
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
