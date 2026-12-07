<?php

require_once __DIR__ . '/Product.inc.php';

class HotItem extends Product {

    private string $hotReason;

    public function __construct(array $dbRow, string $hotReason = 'Staff Pick') {
        parent::__construct($dbRow);   // Call parent constructor with DB row
        $this->hotReason = $hotReason;
    }

    public function __toString(): string {
        return "[🔥 HotItem] " . parent::__toString() . " | Reason: {$this->hotReason}";
    }

    // ── Detects based on stocks
    public static function detectReason(int $inventory): string {
        if ($inventory <= 1) return 'Last One!';
        if ($inventory <= 3) return 'Almost Gone';
        if ($inventory <= 5) return 'Low Stock';
        return 'Staff Pick';
    }

    // ── Urgency message shown on card
    public function getUrgencyMessage(): string {
        if (!$this->isAvailable()) return '';
        if ($this->inventory === 1)  return "⚡ Only 1 left!";
        if ($this->inventory <= 3)   return "⚡ Only {$this->inventory} left!";
        if ($this->inventory <= 5)   return "🔥 Selling fast!";
        return "🔥 Popular item!";
    }

    public function getHotReason(): string {
        return $this->hotReason;
    }

    // ── Override renderCard — adds 🔥 ribbon + urgency text
    public function renderCard(): string {
        $img     = $this->getImageHtml();
        $badge   = $this->getConditionBadge();
        $price   = $this->getFormattedPrice();
        $urgency = $this->getUrgencyMessage();

        return "
        <div class='product-card h-100' style='border:2px solid #9f3434; position:relative;'>

            <!-- 🔥 HOT RIBBON -->
            <div style='position:absolute; top:0; left:0; z-index:10;
                        background:#9f3434; color:white; font-size:0.72rem;
                        font-weight:700; padding:4px 10px; border-radius:0 0 8px 0;
                        letter-spacing:0.05em;'>
                🔥 {$this->hotReason}
            </div>

            <a href='/japan_surplus/user/product.php?id={$this->id}' style='text-decoration:none;'>
                {$img}
            </a>

            <div class='card-body'>
                <div class='card-title'>" . htmlspecialchars($this->name) . "</div>
                <div class='price-tag'>{$price}</div>
                <div class='mb-1'>{$badge}</div>

                <!-- Urgency message -->
                " . ($urgency ? "<div style='color:#9f3434; font-size:0.78rem;
                                             font-weight:600; margin-bottom:6px;'>
                                    {$urgency}
                                 </div>" : "") . "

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
