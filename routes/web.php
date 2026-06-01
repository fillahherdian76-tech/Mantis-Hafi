<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', [AuthController::class, 'index']);
Route::post('/', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', fn() => view('register'));
Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', fn() => view('product.index'))->name('index');
    Route::get('/create', fn() => view('product.create'))->name('create');
});
