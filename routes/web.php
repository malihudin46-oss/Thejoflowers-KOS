<?php

use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\AboutController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\GalleryController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\CategoryController;
use App\Http\Controllers\Web\CartController;
use App\Http\Controllers\Web\CheckoutController;
use App\Http\Controllers\Web\Auth\LoginController;
use App\Http\Controllers\Web\Auth\RegisterController;
use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Web\Admin\DashboardController;
use App\Http\Controllers\Web\LanguageController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Apply SetLocale middleware to all routes
Route::middleware(['web', SetLocale::class])->group(function () {

    // Language Switch
    Route::post('/language/switch', [LanguageController::class, 'switch'])->name('language.switch');

    // Home Page
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Company Profile Routes
    Route::get('/about', [AboutController::class, 'index'])->name('about');
    Route::get('/contact', [ContactController::class, 'index'])->name('contact');
    Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');

    // E-commerce Routes
    Route::prefix('shop')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('products.index');
        Route::get('/search', [ProductController::class, 'search'])->name('products.search');
        Route::get('/{slug}', [ProductController::class, 'show'])->name('products.show');
    });

    Route::prefix('categories')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/{slug}', [CategoryController::class, 'show'])->name('categories.show');
    });

    // Shopping Cart
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('cart.index');
        Route::post('/add', [CartController::class, 'add'])->name('cart.add');
        Route::put('/{item}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/{item}', [CartController::class, 'remove'])->name('cart.remove');
        Route::delete('/', [CartController::class, 'clear'])->name('cart.clear');
    });

    // Checkout
    Route::prefix('checkout')->group(function () {
        Route::get('/', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/', [CheckoutController::class, 'process'])->name('checkout.process');
        Route::get('/success', [CheckoutController::class, 'success'])->name('checkout.success');
        Route::get('/failed', [CheckoutController::class, 'failed'])->name('checkout.failed');
        Route::get('/pending', [CheckoutController::class, 'pending'])->name('checkout.pending');
    });

    // Payment Routes
    Route::prefix('payment')->group(function () {
        Route::get('/midtrans/notification', [CheckoutController::class, 'notification'])->name('payment.notification');
    });

    // Authentication Routes
    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'create'])->name('login');
        Route::post('/login', [LoginController::class, 'store']);
        Route::get('/register', [RegisterController::class, 'create'])->name('register');
        Route::post('/register', [RegisterController::class, 'store']);
        Route::get('/forgot-password', [LoginController::class, 'forgotPassword'])->name('password.request');
        Route::post('/forgot-password', [LoginController::class, 'sendResetLink'])->name('password.email');
    });

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

    // Profile Routes
    Route::prefix('profile')->middleware('auth')->group(function () {
        Route::get('/', [ProfileController::class, 'dashboard'])->name('profile.dashboard');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/orders', [ProfileController::class, 'orders'])->name('profile.orders');
        Route::get('/orders/{order}', [ProfileController::class, 'orderDetail'])->name('profile.orders.show');
        Route::get('/addresses', [ProfileController::class, 'addresses'])->name('profile.addresses');
        Route::post('/addresses', [ProfileController::class, 'storeAddress'])->name('profile.addresses.store');
        Route::put('/addresses/{address}', [ProfileController::class, 'updateAddress'])->name('profile.addresses.update');
        Route::delete('/addresses/{address}', [ProfileController::class, 'deleteAddress'])->name('profile.addresses.delete');
    });

    // Admin Routes
    Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Admin Products
        Route::prefix('products')->group(function () {
            Route::get('/', [App\Http\Controllers\Web\Admin\ProductController::class, 'index'])->name('products.index');
            Route::get('/create', [App\Http\Controllers\Web\Admin\ProductController::class, 'create'])->name('products.create');
            Route::post('/', [App\Http\Controllers\Web\Admin\ProductController::class, 'store'])->name('products.store');
            Route::get('/{product}/edit', [App\Http\Controllers\Web\Admin\ProductController::class, 'edit'])->name('products.edit');
            Route::put('/{product}', [App\Http\Controllers\Web\Admin\ProductController::class, 'update'])->name('products.update');
            Route::delete('/{product}', [App\Http\Controllers\Web\Admin\ProductController::class, 'destroy'])->name('products.destroy');
        });

        // Admin Categories
        Route::prefix('categories')->group(function () {
            Route::get('/', [App\Http\Controllers\Web\Admin\CategoryController::class, 'index'])->name('categories.index');
            Route::get('/create', [App\Http\Controllers\Web\Admin\CategoryController::class, 'create'])->name('categories.create');
            Route::post('/', [App\Http\Controllers\Web\Admin\CategoryController::class, 'store'])->name('categories.store');
            Route::get('/{category}/edit', [App\Http\Controllers\Web\Admin\CategoryController::class, 'edit'])->name('categories.edit');
            Route::put('/{category}', [App\Http\Controllers\Web\Admin\CategoryController::class, 'update'])->name('categories.update');
            Route::delete('/{category}', [App\Http\Controllers\Web\Admin\CategoryController::class, 'destroy'])->name('categories.destroy');
        });

        // Admin Orders
        Route::prefix('orders')->group(function () {
            Route::get('/', [App\Http\Controllers\Web\Admin\OrderController::class, 'index'])->name('orders.index');
            Route::get('/{order}', [App\Http\Controllers\Web\Admin\OrderController::class, 'show'])->name('orders.show');
            Route::put('/{order}/status', [App\Http\Controllers\Web\Admin\OrderController::class, 'updateStatus'])->name('orders.update-status');
            Route::delete('/{order}', [App\Http\Controllers\Web\Admin\OrderController::class, 'destroy'])->name('orders.destroy');
        });

        // Admin Customers
        Route::prefix('customers')->group(function () {
            Route::get('/', [App\Http\Controllers\Web\Admin\CustomerController::class, 'index'])->name('customers.index');
            Route::get('/{customer}', [App\Http\Controllers\Web\Admin\CustomerController::class, 'show'])->name('customers.show');
        });

        // Admin Reports
        Route::prefix('reports')->group(function () {
            Route::get('/sales', [App\Http\Controllers\Web\Admin\ReportController::class, 'sales'])->name('reports.sales');
            Route::get('/inventory', [App\Http\Controllers\Web\Admin\ReportController::class, 'inventory'])->name('reports.inventory');
            Route::get('/customers', [App\Http\Controllers\Web\Admin\ReportController::class, 'customers'])->name('reports.customers');
        });
    });

    // Utility Routes
    Route::get('/faq', function () {
        return Inertia::render('FAQ');
    })->name('faq');

    Route::get('/terms', function () {
        return Inertia::render('Terms');
    })->name('terms');

    Route::get('/privacy', function () {
        return Inertia::render('Privacy');
    })->name('privacy');

    Route::get('/shipping', function () {
        return Inertia::render('Shipping');
    })->name('shipping');

    Route::get('/returns', function () {
        return Inertia::render('Returns');
    })->name('returns');
});
