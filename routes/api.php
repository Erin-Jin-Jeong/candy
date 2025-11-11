<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProductController; // PHẢI CÓ DÒNG NÀY

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ROUTE API CHO KẸO
// Route::get('/products', [ProductController::class, 'index']);