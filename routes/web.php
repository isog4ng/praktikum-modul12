<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Global Route
Route::get('/', function () {
    return view('welcome');
});

// User sudah login
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//Admin route
Route::middleware(['auth', 'role:admin'])->group(function () {
Route::get('/products', function (){
    return view('products.index');
})->name('products.index');
});
require __DIR__.'/auth.php';
