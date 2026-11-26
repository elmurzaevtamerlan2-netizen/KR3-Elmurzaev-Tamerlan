<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Repositories\ProductRepository;
final class HomeController {
    public function __construct(private ProductRepository $products) {}
    public function index(): void {
        render('home', ['title'=>'Главная', 'page'=>$this->products->pageData(), 'products'=>array_slice($this->products->all(),0,3)]);
    }
}
