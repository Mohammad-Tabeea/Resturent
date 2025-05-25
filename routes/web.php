<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Usercontroller;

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

Route::get('/', function () {
    return view('welcome');
});
Route::get('/ViewLogin',[Usercontroller::class ,'ViewLogin'])->name('viewlogin');
Route::get('/ViewRegister',[Usercontroller::class ,'ViewRegister'])->name('viewregister');
Route::post('register',[Usercontroller::class ,'register'])->name('register');
Route::post('login',[Usercontroller::class ,'login'])->name('login');
Route::get('logout',[Usercontroller::class ,'logout'])->name('logout');
Route::get('/viewmenu',[Usercontroller::class ,'viewmenu'])->name('viewmenu');


