<?php
declare(strict_types=1);
namespace App\Repositories;

use App\Models\Product;
use App\Models\Category;

final class ProductRepository {
    public function __construct(private string $dataDir) {}
    private function read(string $file): array {
        $path = $this->dataDir . '/' . $file;
        $json = file_get_contents($path);
        if ($json === false) throw new \RuntimeException('Не удалось прочитать ' . $file);
        $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        return is_array($data) ? $data : [];
    }
    /** @return Product[] */
    public function all(): array {
        return array_map(static fn(array $p) => new Product(
            (int)$p['id'], (string)$p['name'], (int)$p['price'], (int)$p['category_id'],
            (string)$p['description'], (string)$p['sku'], (int)$p['stock']
        ), $this->read('products.json'));
    }
    public function find(int $id): ?Product {
        foreach ($this->all() as $product) if ($product->id === $id) return $product;
        return null;
    }
    /** @return Category[] */
    public function categories(): array {
        return array_map(static fn(array $c) => new Category((int)$c['id'], (string)$c['name'], (string)$c['slug']), $this->read('categories.json'));
    }
    public function categoryBySlug(string $slug): ?Category {
        foreach ($this->categories() as $category) if ($category->slug === $slug) return $category;
        return null;
    }
    public function pageData(): array { return $this->read('pages.json'); }
}
