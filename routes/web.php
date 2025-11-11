<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\CartController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Đây là nơi bạn đăng ký các route web cho ứng dụng.
| Middleware "web" đã bao gồm session, CSRF token, cookies.
|
*/

// Trang chủ
Route::get('/', function () {
    return view('home');
});

// API lấy sản phẩm (tạm thời trong web.php)
Route::get('/api/products', [ProductController::class, 'index']);

// Giỏ hàng
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');

// Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');



// Lấy trạng thái giỏ
Route::get('/cart/status', [CartController::class, 'status']);

// Thêm sản phẩm vào giỏ
Route::post('/cart/add', [CartController::class, 'add']);

// Xóa sản phẩm khỏi giỏ
Route::post('/cart/remove', [CartController::class, 'remove']);

// Cập nhật số lượng sản phẩm
Route::post('/cart/update', [CartController::class, 'update']);
