<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Public as PublicCtrl;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques (Front office React)
|--------------------------------------------------------------------------
*/
Route::prefix('public')->group(function () {
    Route::get('categories',        [PublicCtrl\CategoryController::class, 'index']);
    Route::get('products',          [PublicCtrl\ProductController::class,  'index']);
    Route::get('products/{id}',     [PublicCtrl\ProductController::class,  'show']);
    Route::post('events/visit',     [PublicCtrl\EventController::class,    'visit']);
    Route::post('orders',           [PublicCtrl\OrderController::class,    'store']);
    Route::get('orders/lookup',     [PublicCtrl\OrderController::class,    'lookup']);
});

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
Route::post('auth/login',  [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('auth/me',      [AuthController::class, 'me']);
    Route::post('auth/logout', [AuthController::class, 'logout']);

    /*
    |--------------------------------------------------------------------------
    | Routes Admin (Back office)
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->group(function () {

        // Gestion des utilisateurs / rôles
        Route::middleware('permission:manage_users')->group(function () {
            Route::get('users',          [Admin\UserController::class, 'index']);
            Route::post('users',         [Admin\UserController::class, 'store']);
            Route::patch('users/{id}',   [Admin\UserController::class, 'update']);
            Route::get('roles',          [Admin\UserController::class, 'roles']);
        });

        // Gestion des produits
        Route::middleware('permission:manage_products')->group(function () {
            Route::get('products',         [Admin\ProductController::class, 'index']);
            Route::post('products',        [Admin\ProductController::class, 'store']);
            Route::patch('products/{id}',  [Admin\ProductController::class, 'update']);
            Route::delete('products/{id}', [Admin\ProductController::class, 'destroy']);
        });

        // Gestion des réductions
        Route::middleware('permission:manage_discounts')->group(function () {
            Route::get('discounts',          [Admin\DiscountController::class, 'index']);
            Route::post('discounts',         [Admin\DiscountController::class, 'store']);
            Route::patch('discounts/{id}',   [Admin\DiscountController::class, 'update']);
            Route::delete('discounts/{id}',  [Admin\DiscountController::class, 'destroy']);
        });

        // Commandes (plusieurs permissions acceptées)
        Route::middleware('permission:read_orders,read_assigned_deliveries,read_delivered_orders')->group(function () {
            Route::get('orders',                       [Admin\OrderController::class, 'index']);
            Route::get('orders/{id}',                  [Admin\OrderController::class, 'show']);
            Route::patch('orders/{id}/status',         [Admin\OrderController::class, 'updateStatus']);
            Route::patch('orders/{id}/assign',         [Admin\OrderController::class, 'assign']);
        });

        // Clients
        Route::middleware('permission:read_customers')->group(function () {
            Route::get('customers',      [Admin\CustomerController::class, 'index']);
            Route::get('customers/{id}', [Admin\CustomerController::class, 'show']);
        });

        // Métriques
        Route::middleware('permission:view_statistics')->group(function () {
            Route::get('metrics', [Admin\MetricController::class, 'index']);
        });
    });
});
