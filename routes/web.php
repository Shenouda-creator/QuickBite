<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\AdminNotificationController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\AddressController;

use App\Http\Controllers\SearchController;
use App\Http\Controllers\AIBotController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/api/ai/chat', [AIBotController::class, 'chat'])->name('api.ai.chat');
Route::get('/search/suggestions', [SearchController::class, 'suggestions'])->name('search.suggestions');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/restaurants', [RestaurantController::class, 'index'])->name('restaurants.index');
Route::get('/restaurants/{id}', [RestaurantController::class, 'show'])->name('restaurants.show');
Route::get('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'authenticate'])->name('login.authenticate');
Route::get('/register', [App\Http\Controllers\AuthController::class, 'register'])->name('register');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'store'])->name('register.store');
Route::get('/verify-otp', [App\Http\Controllers\AuthController::class, 'showVerifyOtp'])->name('otp.verify');
Route::post('/verify-otp', [App\Http\Controllers\AuthController::class, 'verifyOtp'])->name('otp.verify.post');
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
Route::get('/track-order', [OrderController::class, 'track'])->name('orders.track');
Route::get('/api/orders/{orderNumber}/track', [OrderTrackingController::class, 'show'])->name('api.orders.track');

Route::middleware('auth')->group(function () {
    Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [App\Http\Controllers\CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{item}', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{item}', [App\Http\Controllers\CartController::class, 'destroy'])->name('cart.destroy');
    
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout.index');
    Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');
    
    Route::post('/menu-items/{menuItem}/toggle-like', [LikeController::class, 'toggle'])->name('menu.toggle-like');

    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.update-avatar');
    Route::resource('addresses', AddressController::class)->only(['store', 'update', 'destroy']);
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('categories', App\Http\Controllers\AdminCategoryController::class);
    Route::resource('restaurants', App\Http\Controllers\AdminRestaurantController::class);
    Route::resource('menu', App\Http\Controllers\AdminMenuController::class);
    Route::resource('orders', App\Http\Controllers\AdminOrderController::class)->except(['create', 'store', 'edit']);
    Route::resource('roles', App\Http\Controllers\AdminRoleController::class);
    Route::resource('users', App\Http\Controllers\AdminUserController::class);
    Route::get('settings', [App\Http\Controllers\AdminSettingsController::class, 'index'])->name('settings');
    Route::put('settings', [App\Http\Controllers\AdminSettingsController::class, 'update'])->name('settings.update');
    
    // Notifications
    Route::post('/notifications/{id}/mark-as-read', [AdminNotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
    Route::post('/notifications/mark-all-as-read', [AdminNotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-as-read');
});
