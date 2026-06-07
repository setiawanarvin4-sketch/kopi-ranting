<?php
// ═══════════════════════════════════════════════════════════════
// FILE: routes/web.php   (GANTI SELURUH ISI FILE INI)
// ═══════════════════════════════════════════════════════════════
 
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\FooterController;
use Illuminate\Support\Facades\Route;
 
// ── PUBLIC ──────────────────────────────────────────────────
Route::get('/',            [HomeController::class, 'index'])->name('home');
Route::get('/menu',        [MenuController::class, 'index'])->name('menu');
Route::get('/promo',       [HomeController::class, 'promo'])->name('promo');
Route::get('/dokumentasi', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/about',       [HomeController::class, 'about'])->name('about');
Route::get('/contact',     [HomeController::class, 'contact'])->name('contact');

// Order
Route::post('/order',                    [App\Http\Controllers\OrderController::class, 'store'])->name('order.store');
Route::get('/order/tracking/{orderNumber}', [App\Http\Controllers\OrderController::class, 'tracking'])->name('order.tracking');
Route::get('/api/order/status/{orderNumber}', [App\Http\Controllers\OrderController::class, 'status'])->name('api.order.status');
 
// ── AUTH (hanya login, tanpa register) ──────────────────────
require __DIR__ . '/auth.php';
 
// API ongkir settings (public)
Route::get('/api/ongkir-settings', [App\Http\Controllers\MenuController::class, 'ongkirSettings'])->name('api.ongkir');

// ── ADMIN ────────────────────────────────────────────────────
    Route::prefix('admin')
        ->name('admin.')
        ->middleware(['auth'])
        ->group(function () {

        Route::post('settings/upload-qris', [SettingController::class, 'uploadQris'])->name('settings.upload-qris');

    // Orders
    Route::get('orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::delete('orders/{order}', [App\Http\Controllers\Admin\OrderController::class, 'destroy'])->name('orders.destroy');
    Route::get('api/orders/poll', [App\Http\Controllers\Admin\OrderController::class, 'poll'])->name('orders.poll');

    Route::get('content',  [\App\Http\Controllers\Admin\ContentController::class, 'index'])->name('content.index');
    Route::post('content', [\App\Http\Controllers\Admin\ContentController::class, 'update'])->name('content.update');
 
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
 
    Route::resource('products',   ProductController::class)->except(['show']);
    Route::patch('products/{product}/toggle-active',
        [ProductController::class, 'toggleActive'])->name('products.toggle-active');
 
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('promos',     PromoController::class)->except(['show']);
    Route::resource('galleries',  GalleryController::class)->except(['show']);
 
    // Settings — POST bukan PUT
    Route::get('settings',  [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
 
    // Footer
    Route::get('footer',        [FooterController::class, 'index'])->name('footer.index');
    Route::post('footer',       [FooterController::class, 'update'])->name('footer.update');
    Route::post('footer/reset', [FooterController::class, 'reset'])->name('footer.reset');
});