<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ProductController;
use App\Models\Product;

Route::redirect('/', '/products', 302)->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/faq', 'pages.faq')->name('faq');
Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/legal', 'pages.legal')->name('legal');

Route::get('/products', function () {
    return view('pages.products', [
        'products' => Product::where('is_published', true)->latest()->get(),
    ]);
})->name('products');

Route::get('/products/{slug}', function (string $slug) {
    $product = Product::where('slug', $slug)->where('is_published', true)->firstOrFail();

    return view('pages.product-detail', compact('product'));
})->name('products.show');

Route::get('/admin/login', [AuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'store'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'destroy'])->name('admin.logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.products.index'))->name('dashboard');
    Route::resource('products', ProductController::class)->except(['show']);
    Route::post('/products/{product}/stock', [ProductController::class, 'adjustStock'])->name('products.stock');
});
