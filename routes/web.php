<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::get('/', function(){ return redirect()->route('login'); });
Route::get('login', [AuthController::class,'loginForm'])->name('login');
Route::post('login', [AuthController::class,'login']);
Route::get('register', [AuthController::class,'registerForm'])->name('register');
Route::post('register', [AuthController::class,'register']);
Route::get('logout', [AuthController::class,'logout'])->name('logout');

// Authenticated routes
Route::middleware('auth')->group(function(){

    // Dashboard visible to all logged-in users
    Route::get('dashboard', [AdminController::class,'dashboard'])->name('dashboard');

    // Profile route for all users
    Route::get('profile', [AdminController::class,'profile'])->name('profile');

    // Users CRUD - only accessible by admin
    Route::get('users', [AdminController::class,'index'])->name('users.index');
    Route::get('users/create', [AdminController::class,'create'])->name('users.create');
    Route::post('users/store', [AdminController::class,'store'])->name('users.store');
    Route::get('users/{id}/edit', [AdminController::class,'edit'])->name('users.edit');
    Route::post('users/{id}/update', [AdminController::class,'update'])->name('users.update');
    Route::post('users/{id}/delete', [AdminController::class,'destroy'])->name('users.destroy');

});
