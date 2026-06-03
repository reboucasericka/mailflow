<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmailListController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    Auth::loginUsingId(1);

    return to_route('dashboard');
});

Route::view('/dashboard', 'dashboard')->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/email-lists', [EmailListController::class, 'index'])->name('email-lists.index');
    Route::get('/email-lists/create', [EmailListController::class, 'create'])->name('email-lists.create');
    Route::post('/email-lists/store', [EmailListController::class, 'store'])->name('email-lists.store');

});

require __DIR__.'/auth.php';
