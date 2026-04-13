<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\QuoteRequestController;
use App\Http\Controllers\TradeDashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::redirect('/index', '/', 301);

Route::get('/login', [FrontendController::class, 'login'])->name('login');
Route::get('/sign-up', [FrontendController::class, 'signup'])->name('signup');
Route::get('/add-to-cart', [FrontendController::class, 'addToCart'])->name('cart.page');
Route::get('/our-products', [FrontendController::class, 'ourProducts'])->name('our-products');
Route::get('/view-details', [FrontendController::class, 'viewDetails'])->name('view-details');
Route::post('/contactus', [FrontendController::class, 'submitContact'])->name('contact.submit');
Route::get('/other-brands', [FrontendController::class, 'otherBrands'])->name('other-brands');
Route::get('/brands/{brandSlug}', [FrontendController::class, 'brandProducts'])->name('brands.show');
Route::get('/thekkans', [FrontendController::class, 'brandProducts'])->defaults('brandSlug', 'thekkans')->name('brands.thekkans');
Route::get('/brahmins', [FrontendController::class, 'brandProducts'])->defaults('brandSlug', 'brahmins')->name('brands.brahmins');
Route::get('/marias', [FrontendController::class, 'brandProducts'])->defaults('brandSlug', 'marias')->name('brands.marias');
Route::get('/vishnubhavan', [FrontendController::class, 'brandProducts'])->defaults('brandSlug', 'vishnubhavan')->name('brands.vishnubhavan');
Route::get('/vishnu-bhavan', [FrontendController::class, 'brandProducts'])->defaults('brandSlug', 'vishnu-bhavan');

Route::middleware('guest')->group(function (): void {
    Route::post('/login', [CustomerAuthController::class, 'login'])->name('customer.login');
    Route::post('/sign-up', [CustomerAuthController::class, 'register'])->name('customer.register');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');
    Route::get('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'Logged out successfully.');
    });
    Route::post('/quote-request', [QuoteRequestController::class, 'store'])->name('quote-request.store');
    Route::get('/trade/dashboard', [TradeDashboardController::class, 'index'])->name('trade.dashboard');
    Route::patch('/trade/profile', [TradeDashboardController::class, 'updateProfile'])->name('trade.profile.update');
    Route::put('/trade/password', [TradeDashboardController::class, 'updatePassword'])->name('trade.password.update');
});

Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::match(['GET', 'POST'], '/cart/add-safe', [CartController::class, 'addSafe'])->name('cart.add-safe');
Route::delete('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/remove-safe', [CartController::class, 'removeSafe'])->name('cart.remove-safe');

Route::get('/{page}', [FrontendController::class, 'page'])
    ->where('page', 'aboutus|contactus|privacy-policy|terms-and-condition')
    ->name('frontend.page');

// Legacy .html URLs redirected to extensionless paths.
Route::get('/{page}.html', function (string $page) {
    if ($page === 'index') {
        return redirect('/', 301);
    }

    return redirect('/'.$page, 301);
})->where('page', 'index|aboutus|add-to-cart|brahmins|contactus|login|marias|other-brands|our-products|privacy-policy|sign-up|terms-and-condition|thekkans|view-details|vishnubhavan');

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.attempt');

Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/logout', function (Request $request) {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'Logged out successfully.');
    })->name('logout.get');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('brands', BrandController::class)->except(['show']);

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});
