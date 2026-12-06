<?php

 
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');
Route::middleware('guest')->group(function (): void {
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/home', [ClientController::class, 'index'])->name('home');
    Route::get('/items/{item}/order', [ClientController::class, 'orderForm'])->name('items.order');
    Route::post('/items/{item}/order', [ClientController::class, 'store'])->name('items.store');
    Route::get('/admin', [ClientController::class, 'admin'])->name('admin.index');
});
