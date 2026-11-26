<?php
declare(strict_types=1);
require dirname(__DIR__).'/bootstrap.php';

session_start();
$_SESSION['cart'] ??= [];
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

use App\Core\Router;
use App\Repositories\ProductRepository;
use App\Repositories\OrderRepository;
use App\Services\CartService;
use App\Validators\OrderValidator;
use App\Controllers\HomeController;
use App\Controllers\CatalogController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;

$base=dirname(__DIR__);
$products=new ProductRepository($base.'/dataset');
$cartService=new CartService($products);
$orders=new OrderRepository($base.'/storage/orders.json');
$router=new Router();
$home=new HomeController($products);
$catalog=new CatalogController($products);
$cart=new CartController($cartService);
$checkout=new CheckoutController($products,$orders,$cartService,new OrderValidator());

$router->get('/',[$home,'index']);
$router->get('/catalog',[$catalog,'index']);
$router->get('/product/{id}',[$catalog,'show']);
$router->get('/cart',[$cart,'index']);
$router->post('/cart/add',[$cart,'add']);
$router->post('/cart/update',[$cart,'update']);
$router->post('/cart/remove',[$cart,'remove']);
$router->get('/checkout',[$checkout,'show']);
$router->post('/checkout',[$checkout,'store']);
$router->get('/order/success',[$checkout,'success']);

try { $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET',$_SERVER['REQUEST_URI'] ?? '/'); }
catch (Throwable $e) {
    error_log((string)$e);
    http_response_code(500);
    render('500',['title'=>'Ошибка сервера']);
}
