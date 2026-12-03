<?php

use App\Http\Controllers\Storefront\BlogController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\PageController;
use App\Http\Controllers\Storefront\PaymentController;
use App\Http\Controllers\Storefront\ProductController;
use App\Http\Controllers\Storefront\SearchController;
use App\Http\Controllers\Storefront\ShopController;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Dashboard\Dashboard;
use App\Livewire\Dashboard\OrderDetail;
use App\Livewire\Dashboard\Password;
use App\Livewire\Dashboard\Profile;
use App\Livewire\Landing3d;
use App\Models\Category;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/3d', Landing3d::class)->name('landing.3d');

// Shop / products
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// Category (sub)pages
Route::get('/categories/{category:slug}', function (Category $category) {
    $products = $category->products()->where('is_active', true)->orderByDesc('created_at')->paginate(12);

    return view('storefront.category', [
        'category' => $category,
        'products' => $products,
    ])->with('title', $category->name);
})->name('category.show');

// Search
Route::get('/search', SearchController::class)->name('search');

// Blog
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blog:slug}', [BlogController::class, 'show'])->name('blog.show');

// Static pages
Route::get('/about', [PageController::class, 'about'])->name('about');

// Cart & checkout
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');

// Order outcomes
Route::get('/order-success', fn () => view('storefront.order-success'))->name('order.success');
Route::get('/order-failed', fn () => view('storefront.order-failed'))->name('order.failed');
// Customer auth (OTP / password)
Route::get('/register', Register::class)->name('register');
Route::get('/login', Login::class)->name('login');

// Customer dashboard (auth:web)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/dashboard/order/{order}', OrderDetail::class)->name('dashboard.order');
    Route::get('/dashboard/profile', Profile::class)->name('profile');
    Route::get('/dashboard/password', Password::class)->name('dashboard.password');
});

// Payment gateway flow
Route::get('/payment/start/{order}', [PaymentController::class, 'start'])
    ->middleware('auth')
    ->name('payment.start');
Route::get('/payment/callback/{order}', [PaymentController::class, 'callback'])
    ->name('payment.callback');
