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
use App\Http\Controllers\CartController;
use App\Http\Controllers\TableController;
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

use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('foods', FoodController::class);
Route::resource(
    'categories',
    CategoryController::class
);

Route::get('/menu', [FoodController::class, 'index'])
    ->name('menu.index');

Route::get('/menu/category/{slug}', [CategoryController::class, 'show'])
    ->name('menu.category');

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');

Route::get('/menu/category/{slug}', [MenuController::class, 'category'])
    ->name('menu.category');

Route::get('/food/{food}', [FoodController::class, 'show'])
    ->name('food.show');

Route::resource(
    'offers',
    OfferController::class
);

Route::get(
    '/offers/active',
    [OfferController::class, 'active']
)->name('offers.active');

Route::get(
    '/offers/{offer}',
    [OfferPageController::class, 'show']
)->name('offers.show');

Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verifyOtp');
Route::middleware('auth')
    ->post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

//     Route::middleware([
//     'auth:sanctum',
//     'role:admin'
// ])->group(function () {

//     Route::get('/dashboard',);
// });

// Route::middleware([
//     'auth:sanctum',
//     'role:chef'
// ]);

// Route::middleware([
//     'auth:sanctum',
//     'role:admin|accountant'
// ]);

Route::get('/register', [AuthPageController::class, 'register'])->name('registerPage');

Route::get('/login', [AuthPageController::class, 'login'])->name('loginPage');

Route::get('/forgot-password', [AuthPageController::class, 'forgotPassword'])->name('forgot-password');

Route::get('/reset-password', [AuthPageController::class, 'resetPassword'])->name('reset-password');

Route::get('/verify-email', [AuthPageController::class, 'verifyEmail'])->name('verify-email');
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');


    Route::post('/order', [OrderController::class,'store'])->name('order.store');

Route::get('/tables', [TableController::class,'index'])->name('tables.select');

Route::middleware('auth')->group(function () {

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/add', [CartController::class, 'add'])
        ->name('cart.add');

    Route::delete('/cart/{id}', [CartController::class, 'remove'])
        ->name('cart.remove');
});

Route::get('/checkout', [OrderController::class, 'checkout'])
    ->middleware('auth')
    ->name('checkout');

    Route::post('/order', [OrderController::class, 'store'])
    ->middleware('auth')
    ->name('order.store');

    Route::get('/tables', [TableController::class, 'index'])
    ->middleware('auth')
    ->name('tables.select');

    Route::get('/order/success/{order}', [OrderController::class, 'success'])
    ->middleware('auth')
    ->name('order.success');