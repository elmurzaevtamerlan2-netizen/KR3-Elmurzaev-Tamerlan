<?php
declare(strict_types=1);
namespace App\Services;

use App\Repositories\ProductRepository;

final class CartService {
    public function __construct(private ProductRepository $products) {}
    public function items(array $cart): array {
        $items = [];
        foreach ($cart as $id => $quantity) {
            $product = $this->products->find((int)$id);
            if ($product && is_int($quantity) && $quantity > 0) $items[] = ['product'=>$product, 'quantity'=>$quantity, 'subtotal'=>$product->price*$quantity];
        }
        return $items;
    }
    public function total(array $cart): int {
        return array_sum(array_map(static fn($item) => $item['subtotal'], $this->items($cart)));
    }
    public function add(array &$cart, int $id, int $quantity): void {
        if ($quantity < 1 || $quantity > 99) throw new \InvalidArgumentException('Количество должно быть от 1 до 99');
        if (!$this->products->find($id)) throw new \InvalidArgumentException('Товар не найден');
        $cart[$id] = min(99, (int)($cart[$id] ?? 0) + $quantity);
    }
    public function update(array &$cart, int $id, int $quantity): void {
        if ($quantity < 1 || $quantity > 99) throw new \InvalidArgumentException('Количество должно быть от 1 до 99');
        if (!$this->products->find($id)) throw new \InvalidArgumentException('Товар не найден');
        $cart[$id] = $quantity;
    }
}
