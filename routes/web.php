<?php

use App\Http\Controllers\TamuController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::redirect('dashboard', 'tamu')->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::resource('tamu', TamuController::class)->except('show');
    Route::patch('tamu/{tamu}/checkout', [TamuController::class, 'checkout'])
        ->name('tamu.checkout');
});

require __DIR__.'/settings.php';
    