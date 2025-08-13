<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\CheckUserCookieMiddleware;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::get('/register-page',[AuthController::class, 'registerPage']);
Route::get('/login-page',[AuthController::class, 'loginPage']);

Route::post('/register',[AuthController::class, 'register']);
Route::post('/login',[AuthController::class, 'login']);

Route::middleware('user-cookie')->group(function(){
    Route::get('/dashboard',[DashboardController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);
});



