<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Services\CartService;
final class CartController {
    public function __construct(private CartService $cartService) {}
    public function index(): void {
        $cart = $_SESSION['cart'] ?? [];
        render('cart',['title'=>'Корзина','items'=>$this->cartService->items($cart),'total'=>$this->cartService->total($cart),'csrf'=>$_SESSION['csrf']]);
    }
    public function add(): void {
        $this->verifyCsrf();
        try { $this->cartService->add($_SESSION['cart'], (int)($_POST['product_id'] ?? 0), filter_var($_POST['quantity'] ?? 1, FILTER_VALIDATE_INT) ?: 0); }
        catch (\Throwable $e) { $_SESSION['flash'] = $e->getMessage(); }
        $this->redirect('/cart');
    }
    public function update(): void {
        $this->verifyCsrf();
        try { $this->cartService->update($_SESSION['cart'], (int)($_POST['product_id'] ?? 0), filter_var($_POST['quantity'] ?? 0, FILTER_VALIDATE_INT) ?: 0); }
        catch (\Throwable $e) { $_SESSION['flash'] = $e->getMessage(); }
        $this->redirect('/cart');
    }
    public function remove(): void {
        $this->verifyCsrf();
        unset($_SESSION['cart'][(int)($_POST['product_id'] ?? 0)]);
        $this->redirect('/cart');
    }
    private function verifyCsrf(): void {
        if (!hash_equals((string)($_SESSION['csrf'] ?? ''), (string)($_POST['_token'] ?? ''))) { http_response_code(419); exit('Недействительный CSRF-токен'); }
    }
    private function redirect(string $to): never { header('Location: '.$to, true, 303); exit; }
}
