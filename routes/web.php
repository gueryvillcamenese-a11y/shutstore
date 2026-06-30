<?php

use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Public Welcome / Landing page
Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Shop Catalog & Cart routes (publicly viewable)
Route::get('/shop', [CartController::class, 'shopIndex'])->name('shop.index');
Route::get('/shop/cart', [CartController::class, 'cartIndex'])->name('cart.index');
Route::post('/shop/cart/add', [CartController::class, 'cartAdd'])->name('cart.add');
Route::post('/shop/cart/update', [CartController::class, 'cartUpdate'])->name('cart.update');
Route::post('/shop/cart/remove', [CartController::class, 'cartRemove'])->name('cart.remove');

// Client Checkout & Order Tracking (auth protected)
Route::middleware('auth')->group(function () {
    Route::get('/shop/checkout', [CartController::class, 'checkout'])->name('shop.checkout');
    Route::post('/shop/checkout', [CartController::class, 'processCheckout'])->name('shop.process-checkout');
    Route::get('/shop/orders', [OrderController::class, 'clientIndex'])->name('shop.orders');
    Route::post('/shop/orders/{order}/cancel', [OrderController::class, 'clientCancel'])->name('shop.orders.cancel');
});

// Admin Panel (auth & admin middleware protected)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports/print', [DashboardController::class, 'printReport'])->name('reports.print');

    // Resource route for sports products CRUD
    Route::resource('products', ProductController::class);

    // Manage client orders
    Route::get('/orders', [OrderController::class, 'adminIndex'])->name('orders.index');
    Route::post('/orders/{order}/status', [OrderController::class, 'adminUpdateStatus'])->name('orders.status');

    // Export routes
    Route::prefix('exports')->name('exports.')->group(function () {
        // Products
        Route::get('/products/csv', [ExportController::class, 'productsCsv'])->name('products.csv');
        Route::get('/products/xls', [ExportController::class, 'productsXls'])->name('products.xls');
        Route::get('/products/pdf', [ExportController::class, 'productsPdf'])->name('products.pdf');
        // Orders
        Route::get('/orders/csv', [ExportController::class, 'ordersCsv'])->name('orders.csv');
        Route::get('/orders/xls', [ExportController::class, 'ordersXls'])->name('orders.xls');
        Route::get('/orders/pdf', [ExportController::class, 'ordersPdf'])->name('orders.pdf');
        // Report
        Route::get('/report/csv', [ExportController::class, 'reportCsv'])->name('report.csv');
        Route::get('/report/xls', [ExportController::class, 'reportXls'])->name('report.xls');
        Route::get('/report/pdf', [ExportController::class, 'reportPdf'])->name('report.pdf');
    });
});
