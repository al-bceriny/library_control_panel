<?php

use App\Http\Controllers\Dashboard\BorrowRequestController;
use App\Http\Controllers\Dashboard\BookController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {return view('dashboard');})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->prefix('dashboard')->name('dashboard.')->group(function () {

    // الكل قادر يتصفح الكتب
    Route::resource('books', BookController::class)->only(['index',]);
    // المستخدمين قادرين يقدموا طلبات استعارة
    Route::post('books/{book}/borrow-requests', [BorrowRequestController::class, 'store'])->name('borrow-requests.store');
    Route::get('my-borrow-requests', [BorrowRequestController::class, 'myRequests'])->name('borrow-requests.my');

    // بس الأدمن قادر يشوف ويعدل الكتب
    Route::middleware('admin')->group(function () {
        Route::resource('books', BookController::class)->except(['index',]);
        // الأدمن قادر يدير طلبات الاستعارة
        Route::get('borrow-requests', [BorrowRequestController::class, 'index'])->name('borrow-requests.index');
        Route::patch('borrow-requests/{borrowRequest}/approve', [BorrowRequestController::class, 'approve'])->name('borrow-requests.approve');
        Route::patch('borrow-requests/{borrowRequest}/reject', [BorrowRequestController::class, 'reject'])->name('borrow-requests.reject');
        Route::patch('borrow-requests/{borrowRequest}/return', [BorrowRequestController::class, 'markReturned'])->name('borrow-requests.return');




    });
});



require __DIR__.'/auth.php';
