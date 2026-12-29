<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthPageController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\OfferPageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderLifecycleController;
use App\Http\Controllers\DeliveryManagementController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\KitchenDisplayController;
use App\Http\Controllers\ServiceDeskController;
use App\Http\Controllers\TableManagementController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\TableController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'role:admin'])->group(function () {
    // Catalog management is restricted to administrators.
    Route::resource('foods', FoodController::class)->except(['show']);
    Route::resource('categories', CategoryController::class);
});

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/category/{slug}', [MenuController::class, 'category'])->name('menu.category');
Route::get('/food/{food}', [FoodController::class, 'show'])->name('food.show');

Route::get('/offers/active', [OfferController::class, 'active'])->name('offers.active');
Route::get('/offers/{offer}', [OfferPageController::class, 'show'])->name('offers.show');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/offers', [OfferController::class, 'index'])->name('offers.index');
    Route::post('/offers', [OfferController::class, 'store'])->name('offers.store');
    Route::put('/offers/{offer}', [OfferController::class, 'update'])->name('offers.update');
    Route::post('/offers/{offer}/activate', [OfferController::class, 'activate'])->name('offers.activate');
    Route::post('/offers/{offer}/cancel', [OfferController::class, 'cancel'])->name('offers.cancel');
    Route::delete('/offers/{offer}', [OfferController::class, 'destroy'])->name('offers.destroy');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
});


Route::middleware(['auth', 'role:admin|manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/orders', [DeliveryManagementController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [DeliveryManagementController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/delivery-assignment', [DeliveryManagementController::class, 'assign'])
        ->name('orders.delivery-assignment');
});

Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verifyOtp');
Route::middleware('auth')->post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthPageController::class, 'register'])->name('registerPage');
Route::get('/login', [AuthPageController::class, 'login'])->name('loginPage');
Route::get('/forgot-password', [AuthPageController::class, 'forgotPassword'])->name('forgot-password');
Route::get('/reset-password', [AuthPageController::class, 'resetPassword'])->name('reset-password');
Route::get('/verify-email', [AuthPageController::class, 'verifyEmail'])->name('verify-email');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

Route::get('/kitchen', [KitchenDisplayController::class, 'index'])
    ->middleware(['auth', 'role:admin|manager|chef'])
    ->name('kitchen.index');

Route::get('/service-desk', [ServiceDeskController::class, 'index'])
    ->middleware(['auth', 'role:admin|manager|waiter|cashier'])
    ->name('service-desk.index');

Route::middleware(['auth', 'role:admin|manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/tables', [TableManagementController::class, 'index'])->name('tables.index');
    Route::post('/tables', [TableManagementController::class, 'store'])->name('tables.store');
    Route::put('/tables/{table}', [TableManagementController::class, 'update'])->name('tables.update');
});

Route::middleware(['auth', 'role:admin|manager|waiter'])->group(function () {
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::post('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');
});

Route::middleware(['auth', 'role:admin|manager|chef|waiter|delivery'])
    ->prefix('orders/{order}')
    ->name('orders.')
    ->group(function () {
        Route::post('/transition', [OrderLifecycleController::class, 'transition'])
            ->name('transition');
    });

Route::middleware(['auth', 'role:admin|manager|cashier'])
    ->post('/orders/{order}/complete', [OrderLifecycleController::class, 'complete'])
    ->name('orders.complete');

Route::middleware(['auth', 'role:admin|manager'])
    ->post('/orders/{order}/cancel', [OrderLifecycleController::class, 'cancel'])
    ->name('orders.cancel');

Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/order', [OrderController::class, 'store'])->name('order.store');
    Route::get('/tables', [TableController::class, 'index'])->name('tables.select');
    Route::get('/order/success/{order}', [OrderController::class, 'success'])->name('order.success');
});
