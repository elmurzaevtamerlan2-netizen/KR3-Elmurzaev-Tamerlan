<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Repositories\ProductRepository;
final class CatalogController {
    public function __construct(private ProductRepository $products) {}
    public function index(): void {
        $categorySlug = trim((string)($_GET['category'] ?? ''));
        $sort = (string)($_GET['sort'] ?? 'name');
        $products = $this->products->all();
        $category = null;
        if ($categorySlug !== '') {
            $category = $this->products->categoryBySlug($categorySlug);
            $products = $category ? array_values(array_filter($products, fn($p) => $p->categoryId === $category->id)) : [];
        }
        if ($sort === 'price') usort($products, fn($a,$b) => $a->price <=> $b->price);
        else usort($products, fn($a,$b) => strcmp($a->name,$b->name));
        render('catalog', ['title'=>'Каталог', 'products'=>$products, 'categories'=>$this->products->categories(), 'selectedCategory'=>$categorySlug, 'sort'=>$sort]);
    }
    public function show(string $id): void {
        $product = ctype_digit($id) ? $this->products->find((int)$id) : null;
        if (!$product) { http_response_code(404); render('404',['title'=>'Товар не найден']); return; }
        render('product', ['title'=>$product->name, 'product'=>$product]);
    }
}
