<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Back office (Blade — authentification web classique)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Authentification admin
    Route::get('login',  fn() => view('admin.auth.login'))->name('login');
    Route::post('login', [App\Http\Controllers\Auth\AdminLoginController::class, 'login'])->name('login.post');
    Route::post('logout',[App\Http\Controllers\Auth\AdminLoginController::class, 'logout'])->name('logout');

    // Pages protégées
    Route::middleware('auth')->group(function () {
        Route::get('/',            fn() => redirect()->route('admin.dashboard'));
        Route::get('dashboard',    fn() => view('admin.dashboard'))->name('dashboard');
        Route::get('produits',     fn() => view('admin.products.index'))->name('products');
        Route::get('commandes',    fn() => view('admin.orders.index'))->name('orders');
        Route::get('clients',      fn() => view('admin.customers.index'))->name('customers');
        Route::get('reductions',   fn() => view('admin.discounts.index'))->name('discounts');
        Route::get('utilisateurs', fn() => view('admin.users.index'))->name('users');
        Route::get('parametres',   fn() => view('admin.settings.index'))->name('settings');
    });
});

/*
|--------------------------------------------------------------------------
| Front office — React SPA (catch-all)
| Toutes les routes non-admin sont gérées par React Router côté client
|--------------------------------------------------------------------------
*/
Route::get('/{any?}', fn() => view('frontoffice'))->where('any', '^(?!admin|api).*$');
