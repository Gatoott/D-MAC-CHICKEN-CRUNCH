<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout-kasir');

Route::middleware('auth')->group(function () {
    Route::get('/kasir', function () {
        return view('kasir'); 
    })->name('kasir');
});
