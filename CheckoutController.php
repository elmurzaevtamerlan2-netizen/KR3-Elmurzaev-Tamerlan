<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Repositories\ProductRepository;
use App\Repositories\OrderRepository;
use App\Services\CartService;
use App\Validators\OrderValidator;
final class CheckoutController {
    public function __construct(private ProductRepository $products, private OrderRepository $orders, private CartService $cart, private OrderValidator $validator) {}
    public function show(): void {
        $items=$this->cart->items($_SESSION['cart'] ?? []);
        render('checkout',['title'=>'Оформление заказа','items'=>$items,'total'=>$this->cart->total($_SESSION['cart'] ?? []),'methods'=>$this->deliveryMethods(),'errors'=>$_SESSION['errors'] ?? [],'old'=>$_SESSION['old'] ?? [],'csrf'=>$_SESSION['csrf']]);
        unset($_SESSION['errors'],$_SESSION['old']);
    }
    public function store(): void {
        if (!hash_equals((string)$_SESSION['csrf'], (string)($_POST['_token'] ?? ''))) { http_response_code(419); exit('Недействительный CSRF-токен'); }
        $methods=$this->deliveryMethods();
        [$data,$errors]=$this->validator->validate($_POST,$methods);
        $items=$this->cart->items($_SESSION['cart'] ?? []);
        if (!$items) $errors['cart']='Корзина пуста';
        if ($errors) { $_SESSION['errors']=$errors; $_SESSION['old']=$data; header('Location: /checkout',true,303); exit; }
        $method=current(array_filter($methods,fn($m)=>$m['id']===$data['delivery_id']));
        $id='ORD-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
        $order=['id'=>$id,'created_at'=>date(DATE_ATOM),'customer'=>['name'=>$data['name'],'email'=>$data['email'],'phone'=>$data['phone'],'address'=>$data['address']],'delivery'=>$method['name'],'items'=>array_map(fn($i)=>['name'=>$i['product']->name,'quantity'=>$i['quantity'],'subtotal'=>$i['subtotal']],$items),'total'=>$this->cart->total($_SESSION['cart']) + (int)($method['price'] ?? 0)];
        $this->orders->save($order);
        $_SESSION['cart']=[]; $_SESSION['last_order_id']=$id;
        header('Location: /order/success',true,303); exit;
    }
    public function success(): void {
        $id=(string)($_SESSION['last_order_id'] ?? '');
        $order=$id!=='' ? $this->orders->find($id) : null;
        render('success',['title'=>'Заказ оформлен','order'=>$order]);
    }
    private function deliveryMethods(): array { return json_decode((string)file_get_contents(dirname(__DIR__,2).'/dataset/delivery_methods.json'),true,512,JSON_THROW_ON_ERROR); }
}
