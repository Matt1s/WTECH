<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminMaterialController;
use App\Http\Controllers\AdminBrandController;
use App\Http\Controllers\AdminShippingController;
use App\Http\Controllers\AdminPaymentController;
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

Route::get('/admin', [AdminDashboardController::class, 'index'])->middleware(['checkRole'])->name('admin');

Route::get('/admin/categories', [AdminCategoryController::class, 'getCategories'])->middleware(['checkRole']);
Route::get('/admin/category/{id}/delete', [AdminCategoryController::class, 'delete'])->middleware(['checkRole']);
Route::post('/admin/category/add', [AdminCategoryController::class, 'add'])->middleware(['checkRole']);

Route::get('/admin/materials', [AdminMaterialController::class, 'getMaterials'])->middleware(['checkRole']);
Route::get('/admin/material/{id}/delete', [AdminMaterialController::class, 'delete'])->middleware(['checkRole']);
Route::post('/admin/material/add', [AdminMaterialController::class, 'add'])->middleware(['checkRole']);

Route::get('/admin/brands', [AdminBrandController::class, 'getBrands'])->middleware(['checkRole']);
Route::get('/admin/brand/{id}/delete', [AdminBrandController::class, 'delete'])->middleware(['checkRole']);
Route::post('/admin/brand/add', [AdminBrandController::class, 'add'])->middleware(['checkRole']);

Route::get('/admin/shippings', [AdminShippingController::class, 'getShippings'])->middleware(['checkRole']);
Route::get('/admin/shipping/{id}/delete', [AdminShippingController::class, 'delete'])->middleware(['checkRole']);
Route::post('/admin/shipping/add', [AdminShippingController::class, 'add'])->middleware(['checkRole']);

Route::get('/admin/payments', [AdminPaymentController::class, 'getPayment'])->middleware(['checkRole']);
Route::get('/admin/payment/{id}/delete', [AdminPaymentController::class, 'delete'])->middleware(['checkRole']);
Route::post('/admin/payment/add', [AdminPaymentController::class, 'add'])->middleware(['checkRole']);




require __DIR__ . '/auth.php';