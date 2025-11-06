<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AuthMiddleware;
use App\Http\Middleware\EnsureGuestMiddleware;
use App\Http\Controllers\auth\AuthController;


Route::get('/', function () {
    return view('welcome');
})->middleware(AuthMiddleware::class);

Route::get('/login', [AuthController::class, 'loginShow'])
    ->middleware(EnsureGuestMiddleware::class)
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'registerShow'])
    ->middleware(EnsureGuestMiddleware::class)
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);