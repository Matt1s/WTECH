<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\IndexController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [IndexController::class, "index"]);

Route::get('/category/{name}', [CategoryController::class, 'index']);
Route::get('/search/{query}', [CategoryController::class, 'search']);

Route::get('/profile', [ProfileController::class, 'getProfile'])->middleware(['auth'])->name('profile');
Route::post('/profile', [ProfileController::class, 'save'])->middleware(['auth'])->name('profile');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::get('/product/{product_details_id}', [ProductController::class, 'index']);

Route::get('/cart', [CartController::class, "getCart"]);
Route::post('/add-to-cart', [CartController::class, 'addToCart']);

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'save'])->name('finish_checkout');

Route::get('/thankyou', function () {
    return view('thankyou');
})->name('thankyou');

require __DIR__ . '/auth.php';