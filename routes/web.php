<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PayTRController;
use App\Livewire\Admin\Brands\Index as AdminBrands;
use App\Livewire\Admin\Categories\Index as AdminCategories;
use App\Livewire\Admin\Customers\Index as AdminCustomers;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\Orders\Index as AdminOrders;
use App\Livewire\Admin\Pages\Index as AdminPages;
use App\Livewire\Admin\Products\Index as AdminProducts;
use App\Livewire\Admin\Reviews\Index as AdminReviews;
use App\Livewire\Admin\Settings\Index as AdminSettings;
use App\Livewire\Admin\Sliders\Index as AdminSliders;
use App\Livewire\Shop\Cart;
use App\Livewire\Shop\Catalog;
use App\Livewire\Shop\CatalogPage;
use App\Livewire\Shop\Checkout;
use App\Livewire\Shop\ProductShow;
use Illuminate\Support\Facades\Route;

Route::get('/', Catalog::class)->name('shop.home');
Route::get('/katalog', CatalogPage::class)->name('shop.catalog');
Route::get('/urun/{product:slug}', ProductShow::class)->name('product.show');
Route::get('/sepet', Cart::class)->name('cart');
Route::get('/odeme', Checkout::class)->name('checkout')->middleware('auth');
Route::get('/odeme/paytr/{order}', [PayTRController::class, 'checkout'])->name('paytr.checkout');
Route::get('/odeme/paytr/basarili', [PayTRController::class, 'success'])->name('paytr.success');
Route::get('/odeme/paytr/basarisiz', [PayTRController::class, 'fail'])->name('paytr.fail');
Route::post('/odeme/paytr/bildirim', [PayTRController::class, 'notify'])->name('paytr.notify');
Route::get('/sayfa/{page:slug}', [PageController::class, 'show'])->name('page.show');

Route::middleware('guest')->group(function () {
    Route::get('/giris', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/giris', [CustomerAuthController::class, 'login'])->name('login.submit');
    Route::get('/kayit', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/kayit', [CustomerAuthController::class, 'register'])->name('register.submit');
});

Route::post('/cikis', [CustomerAuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/hesabim', [AccountController::class, 'profile'])->name('account.profile');
    Route::put('/hesabim', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::get('/hesabim/siparisler', [AccountController::class, 'orders'])->name('account.orders');
    Route::get('/hesabim/siparisler/{order}', [AccountController::class, 'showOrder'])->name('account.orders.show');
    Route::get('/hesabim/yorumlarim', [AccountController::class, 'reviews'])->name('account.reviews');
    Route::get('/hesabim/sifre', [AccountController::class, 'password'])->name('account.password');
    Route::put('/hesabim/sifre', [AccountController::class, 'updatePassword'])->name('account.password.update');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', AdminDashboard::class)->name('dashboard');
        Route::get('products', AdminProducts::class)->name('products.index');
        Route::get('categories', AdminCategories::class)->name('categories.index');
        Route::get('brands', AdminBrands::class)->name('brands.index');
        Route::get('customers', AdminCustomers::class)->name('customers.index');
        Route::get('sliders', AdminSliders::class)->name('sliders.index');
        Route::get('pages', AdminPages::class)->name('pages.index');
        Route::get('orders', AdminOrders::class)->name('orders.index');
        Route::get('reviews', AdminReviews::class)->name('reviews.index');
        Route::get('settings', AdminSettings::class)->name('settings.edit');
    });
});
