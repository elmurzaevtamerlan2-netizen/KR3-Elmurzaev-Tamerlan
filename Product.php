<?php
declare(strict_types=1);
namespace App\Models;

final class Product {
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly int $price,
        public readonly int $categoryId,
        public readonly string $description,
        public readonly string $sku,
        public readonly int $stock
    ) {}
    public function formattedPrice(): string { return number_format($this->price, 0, ',', ' ') . ' ₽'; }
}
