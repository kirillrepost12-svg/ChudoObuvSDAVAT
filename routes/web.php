<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController; // ← ВОТ ЭТА СТРОКА
use App\Http\Controllers\Admin\ProductController;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| Публичные маршруты
|--------------------------------------------------------------------------
*/
Route::get('/', [CatalogController::class, 'index'])->name('catalog');

/*
|--------------------------------------------------------------------------
| Авторизованные (корзина, профиль)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Корзина
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{productSize}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{productSize}', [CartController::class, 'remove'])->name('cart.remove');
    Route::patch('/cart/update/{productSize}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    // Профиль
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile/orders', [ProfileController::class, 'orders'])->name('profile.orders');
});

/*
|--------------------------------------------------------------------------
| Менеджер и Админ (заказы)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('orders')->name('orders.')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('index');
    Route::get('/create', [OrderController::class, 'create'])->name('create');
    Route::post('/', [OrderController::class, 'store'])->name('store');
    Route::get('/{order}', [OrderController::class, 'show'])->name('show');
    Route::delete('/{order}', [OrderController::class, 'destroy'])->name('destroy');
    
    // Редактирование только для админа
    Route::get('/{order}/edit', [OrderController::class, 'edit'])->name('edit')->middleware('role:admin');
    Route::patch('/{order}', [OrderController::class, 'update'])->name('update')->middleware('role:admin');
});

/*
|--------------------------------------------------------------------------
| Только Админ (товары)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', ProductController::class);
});

/*
|--------------------------------------------------------------------------
| Авторизация (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';