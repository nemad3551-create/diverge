<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use Illuminate\Support\Facades\Route;

// ============================================
// Public Routes - الواجهة العامة
// ============================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

// Auth Routes (Laravel Breeze/Jetstream أو login بسيط)
// Hidden admin login route
Route::get('/admin-portal', function () {
    return view('auth.login');
})->name('admin.portal');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);
    
    if (auth()->attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/admin');
    }
    
    return back()->withErrors(['email' => 'بيانات الدخول غير صحيحة']);
})->name('login.post');

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    auth()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// ============================================
// Admin Routes - لوحة التحكم
// ============================================
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('products', AdminProductController::class);
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('brands', \App\Http\Controllers\Admin\BrandController::class);
Route::resource('brand-sections', \App\Http\Controllers\Admin\BrandSectionController::class);
});


// Brands Routes
Route::get('/brands', [HomeController::class, 'brands'])->name('brands.index');
Route::get('/brands/{slug}', [HomeController::class, 'brandShow'])->name('brands.show');
Route::get('/brand-sections/{id}/download', [HomeController::class, 'downloadPdf'])->name('brand-sections.download');



// Services Routes
Route::get('/services', [HomeController::class, 'services'])->name('services.index');
Route::get('/services/{slug}', [HomeController::class, 'serviceShow'])->name('services.show');

// Admin
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // ... routes الأخرى
    Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class);
    Route::resource('service-images', \App\Http\Controllers\Admin\ServiceImageController::class);
});