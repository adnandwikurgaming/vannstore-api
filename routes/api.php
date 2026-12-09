<?php

use App\Http\Controllers\Api\V1\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\V1\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\RecommendationController;
use App\Http\Controllers\Api\V1\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Api\V1\Seller\ProductController as SellerProductController;
use App\Http\Controllers\AuthController;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // --- Authentication publik ---
    Route::post('/register', [AuthController::class, 'register']);

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    // --- Endpoint yang membutuhkan autentikasi ---
    Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {

        // Authentication
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/user', function (Request $request) {
            return $request->user();
        });

        // --- Katalog produk pembeli ---
        Route::get('/products', [ProductController::class, 'index']);
        Route::get('/products/{product}', [ProductController::class, 'show']);

        // --- Kategori pembeli ---
        Route::get('/categories', [CategoryController::class, 'index']);

        // --- Pesanan pembeli ---
        Route::post('/orders', [OrderController::class, 'store'])
            ->can('create', Order::class);

        Route::get('/orders/me', [OrderController::class, 'mine']);

        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->can('view', 'order');

        // --- Rekomendasi produk ---
        Route::get('/recommendations', RecommendationController::class);

        // --- Penjual ---
        Route::prefix('seller')
            ->middleware('role:penjual')
            ->group(function () {

                // Produk penjual
                Route::get('/products', [SellerProductController::class, 'index']);

                Route::post('/products', [SellerProductController::class, 'store'])
                    ->can('create', Product::class);

                Route::patch('/products/{product}', [SellerProductController::class, 'update'])
                    ->can('update', 'product');

                Route::patch('/products/{product}/stock', [SellerProductController::class, 'updateStock'])
                    ->can('updateStock', 'product');

                // Pesanan penjual
                Route::get('/orders', [SellerOrderController::class, 'index']);

                Route::patch('/orders/{order}/status', [
                    SellerOrderController::class,
                    'updateStatus'
                ])->can('updateStatus', 'order');
            });

        // --- Admin ---
        Route::prefix('admin')
            ->middleware('can:admin')
            ->group(function () {

                // Kategori admin
                Route::get('/categories', [AdminCategoryController::class, 'index']);

                Route::post('/categories', [AdminCategoryController::class, 'store']);

                Route::patch('/categories/{category}', [
                    AdminCategoryController::class,
                    'update'
                ]);

                // Menonaktifkan produk
                Route::patch('/products/{product}/deactivate', [
                    AdminProductController::class,
                    'deactivate'
                ]);
            });

    });
});
