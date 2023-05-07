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
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminBannerController;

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
Route::post('/cart/guest', [CartController::class, "getCartGuest"]);
Route::post('/add-to-cart', [CartController::class, 'addToCart']);
Route::post('/cart/delete', [CartController::class, 'deleteFromCart']);
Route::post('/cart/update', [CartController::class, 'updateCart']);

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'save'])->name('finish_checkout');

Route::get('/thankyou', function () {
    return view('thankyou');
})->name('thankyou');

Route::get('/admin', [AdminProductController::class, 'getProducts'])->middleware(['checkRole']);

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

Route::get('/admin/payments', [AdminPaymentController::class, 'getPayments'])->middleware(['checkRole']);
Route::get('/admin/payment/{id}/delete', [AdminPaymentController::class, 'delete'])->middleware(['checkRole']);
Route::post('/admin/payment/add', [AdminPaymentController::class, 'add'])->middleware(['checkRole']);

Route::get('/admin/products', [AdminProductController::class, 'getProducts'])->middleware(['checkRole']);
Route::get('/admin/product/{id}/delete', [AdminProductController::class, 'delete'])->middleware(['checkRole']);
Route::get('/admin/product/{id}/edit', [AdminProductController::class, 'edit'])->middleware(['checkRole']);
Route::post('/admin/product/{id}/save', [AdminProductController::class, 'save'])->middleware(['checkRole']);
Route::post('/admin/product/add', [AdminProductController::class, 'add'])->middleware(['checkRole']);


Route::post('/admin/variation/{id}/save', [AdminProductController::class, 'saveVariation'])->middleware(['checkRole']);
Route::get('/admin/variation/{id}/delete', [AdminProductController::class, 'deleteVariation'])->middleware(['checkRole']);
Route::post('/admin/product/{id}/variation/add', [AdminProductController::class, 'addVariation'])->middleware(['checkRole']);
Route::post('/admin/product/{id}/gallery/add', [AdminProductController::class, 'addGallery'])->middleware(['checkRole']);
Route::get('/admin/product/{id}/gallery/delete/{index}', [AdminProductController::class, 'removeImage'])->middleware(['checkRole']);

Route::get('/admin/users', [AdminUserController::class, 'getUsers'])->middleware(['checkRole']);
Route::post('/admin/user/{id}/change', [AdminUserController::class, 'changeRole'])->middleware(['checkRole']);
Route::get('/admin/user/{id}/delete', [AdminUserController::class, 'deleteUser'])->middleware(['checkRole']);

Route::get('/admin/orders', [AdminOrderController::class, 'getOrders'])->middleware(['checkRole']);
Route::get('/admin/orders/{id}/delete', [AdminOrderController::class, 'deleteOrder'])->middleware(['checkRole']);
Route::post('/admin/orders/{id}/edit', [AdminOrderController::class, 'editOrder'])->middleware(['checkRole']);

Route::get('/admin/banners', [AdminBannerController::class, 'getBanners'])->middleware(['checkRole']);
Route::get('/admin/banners/{index}/remove', [AdminBannerController::class, 'removeBanner'])->middleware(['checkRole']);
Route::post('/admin/banners/add', [AdminBannerController::class, 'addBanner'])->middleware(['checkRole']);










require __DIR__ . '/auth.php';