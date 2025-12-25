<?php

use App\Http\Controllers\Dashboard\BookController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])
        ->prefix('dashboard')
        ->name('dashboard.')
        ->group(function () {
    Route::resource('books', BookController::class)->only(['index',]);
    Route::middleware('admin')->group(function () {
        Route::resource('books', BookController::class)->except(['index',]);
    });
});



require __DIR__.'/auth.php';
