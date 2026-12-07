<?php


class Product {

    // Private core properties (db)
    protected int    $id;
    protected string $name;
    protected float  $price;
    protected int    $inventory;
    protected string $condition;   // A, B, C
    protected string $status;
    protected string $image;
    protected string $description;
    protected string $category;
    protected string $created_at;

    // Cconsstructors to accepts raw array
    public function __construct(array $dbRow) {
        $this->id          = (int)($dbRow['id']              ?? 0);
        $this->name        = $dbRow['name']                  ?? 'Unknown Item';
        $this->price       = (float)($dbRow['price']         ?? 0);
        $this->inventory   = (int)($dbRow['quantity']        ?? 0);
        $this->condition   = $dbRow['condition_rating']      ?? 'A';
        $this->status      = $dbRow['status']                ?? 'available';
        $this->image       = $dbRow['image']                 ?? '';
        $this->description = $dbRow['description']           ?? '';
        $this->category    = $dbRow['cat_name']              ?? '';
        $this->created_at  = $dbRow['created_at']            ?? date('Y-m-d H:i:s');
    }

    // set/get
    public function __set(string $name, mixed $value): void {
        if (property_exists($this, $name)) {
            $this->$name = $value;
        }
    }

    public function __get(string $name): mixed {
        return property_exists($this, $name) ? $this->$name : null;
    }

    // __clone: reset price & inventory (safe copy)
    public function __clone(): void {
        $this->price     = 0;
        $this->inventory = 0;
    }

    //  __toString: basic product info string
    public function __toString(): string {
        return "[Product] {$this->name} | ₱" . number_format($this->price, 2)
             . " | Stock: {$this->inventory} | Grade: {$this->condition}";
    }

    // ── Public getters
    public function getId(): int        { return $this->id;        }
    public function getName(): string   { return $this->name;      }
    public function getPrice(): float   { return $this->price;     }
    public function getInventory(): int { return $this->inventory; }
    public function getCondition(): string { return $this->condition; }
    public function getImage(): string  { return $this->image;     }
    public function getCategory(): string { return $this->category; }
    public function getCreatedAt(): string { return $this->created_at; }
    public function isAvailable(): bool { return $this->status === 'available' && $this->inventory > 0; }

    // ── Condition label
    public function getConditionLabel(): string {
        return match($this->condition) {
            'A' => 'Excellent',
            'B' => 'Good',
            'C' => 'Fair',
            default => 'Unknown'
        };
    }

    // ── Condition badge HTML
    public function getConditionBadge(): string {
        return match($this->condition) {
            'A' => "<span class='badge' style='background:#198754;'>Grade A</span>",
            'B' => "<span class='badge' style='background:#ffc107;color:#333;'>Grade B</span>",
            'C' => "<span class='badge' style='background:#dc3545;'>Grade C</span>",
            default => "<span class='badge bg-secondary'>Grade ?</span>"
        };
    }

    // ── Image HTML — returns img tag or placeholder emoji
    public function getImageHtml(string $height = '190px'): string {
        $imgPath = __DIR__ . '/../uploads/' . $this->image;
        if ($this->image && file_exists($imgPath)) {
            return "<img src='/japan_surplus/uploads/" . htmlspecialchars($this->image) . "'
                        alt='" . htmlspecialchars($this->name) . "'
                        style='width:100%; height:{$height}; object-fit:cover;'>";
        }
        return "<div style='width:100%; height:{$height}; background:var(--cream);
                            display:flex; align-items:center; justify-content:center;
                            font-size:3rem; color:var(--tan);'>📦</div>";
    }

    // ── Formatted price
    public function getFormattedPrice(): string {
        return '₱' . number_format($this->price, 2);
    }

    // ── Days since item was added
    public function getDaysOld(): int {
        $created = new DateTime($this->created_at);
        $now     = new DateTime();
        return (int)$now->diff($created)->days;
    }

    // ── Base card render — child classes override/extend this
    public function renderCard(): string {
        $img   = $this->getImageHtml();
        $badge = $this->getConditionBadge();
        $price = $this->getFormattedPrice();
        $stock = $this->isAvailable()
            ? "<span style='color:#198754; font-size:0.8rem;'>✔ In Stock</span>"
            : "<span style='color:#dc3545; font-size:0.8rem;'>✗ Sold Out</span>";

        return "
        <div class='product-card h-100'>
            <a href='/japan_surplus/user/product.php?id={$this->id}' style='text-decoration:none;'>
                {$img}
            </a>
            <div class='card-body'>
                <div class='card-title'>" . htmlspecialchars($this->name) . "</div>
                <div class='price-tag'>{$price}</div>
                <div class='mb-1'>{$badge}</div>
                <div class='mb-2'>{$stock}</div>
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
