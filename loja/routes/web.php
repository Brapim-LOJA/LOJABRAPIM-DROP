<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Loja
Route::get('/', HomeController::class)->name('home');
Route::get('/produtos', [CatalogController::class, 'index'])->name('catalog');
Route::get('/categoria/{category}', [CatalogController::class, 'category'])->name('category');
Route::get('/produto/{product}', [ProductController::class, 'show'])->name('product');

// Carrinho e checkout
Route::get('/carrinho', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrinho', [CartController::class, 'store'])->name('cart.store');
Route::patch('/carrinho/{product}', [CartController::class, 'update'])->name('cart.update')->whereNumber('product');
Route::delete('/carrinho/{product}', [CartController::class, 'destroy'])->name('cart.destroy')->whereNumber('product');
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store')->middleware('throttle:10,1');
Route::get('/pedido/{order}/obrigado', [CheckoutController::class, 'thanks'])->name('checkout.thanks');

// Autenticação
Route::middleware('guest')->group(function () {
    Route::get('/entrar', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/entrar', [AuthController::class, 'login']);
    Route::get('/cadastro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/cadastro', [AuthController::class, 'register']);
    Route::get('/esqueci-senha', [PasswordController::class, 'request'])->name('password.request');
    Route::post('/esqueci-senha', [PasswordController::class, 'email'])->name('password.email')->middleware('throttle:5,1');
    Route::get('/redefinir-senha/{token}', [PasswordController::class, 'reset'])->name('password.reset');
    Route::post('/redefinir-senha', [PasswordController::class, 'update'])->name('password.update');
});
Route::post('/sair', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Minha conta
Route::middleware('auth')->prefix('minha-conta')->name('account.')->group(function () {
    Route::get('/pedidos', [AccountController::class, 'orders'])->name('orders');
    Route::get('/pedidos/{order}', [AccountController::class, 'order'])->name('order');
    Route::get('/dados', [AccountController::class, 'edit'])->name('settings');
    Route::put('/dados', [AccountController::class, 'update'])->name('update');
    Route::put('/senha', [AccountController::class, 'password'])->name('password');
    Route::get('/lista-de-desejos', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/lista-de-desejos/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
});

// Painel administrativo
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::resource('produtos', Admin\ProductController::class)->except('show')
        ->parameters(['produtos' => 'product'])->names('products');
    Route::resource('categorias', Admin\CategoryController::class)->except('show')
        ->parameters(['categorias' => 'category'])->names('categories');
    Route::resource('depoimentos', Admin\TestimonialController::class)->except('show')
        ->parameters(['depoimentos' => 'testimonial'])->names('testimonials');
    Route::get('/pedidos', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/pedidos/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::put('/pedidos/{order}', [Admin\OrderController::class, 'update'])->name('orders.update');
    Route::get('/configuracoes', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/configuracoes', [Admin\SettingController::class, 'update'])->name('settings.update');
});
