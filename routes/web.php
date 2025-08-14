<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
// use App\Http\Controllers\ProductController AS AdminProductController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;


Route::get('/', [HomeController::class, 'index']);
Route::get('/product', [ProductController::class, 'index'])->name('product.index');
Route::get('/product/{id}', [ProductController::class, 'show']);
Route::get('/contact', [HomeController::class, 'contact']);
Route::post('/send-message', [HomeController::class, 'sendMessage']);

Route::prefix('auth')->group(function(){
    Route::get('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/login', [AuthController::class, 'loginSubmint'])->name('login.submit');
Route::Post('/logout', [AuthController::class, 'logout'])->name('auth.logout');
Route::get('/register', [AuthController::class, 'register'])->name('auth.register');
Route::Post('/register', [AuthController::class, 'createUser'])->name('auth.create.user');

});

Route::prefix('admin')->middleware('auth')->group(function(){
Route::resource('products',AdminProductController::class);
});