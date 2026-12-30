<?php

use App\Http\Controllers\AdminAuthController;
use App\Support\QuranAcademyData;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing', [
        'pengajar' => QuranAcademyData::pengajar(),
        'testimoni' => QuranAcademyData::testimoni(),
        'faqs' => QuranAcademyData::faqs(),
    ]);
})->name('home');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.store');
    });

    Route::middleware('auth')->group(function (): void {
        Route::view('/', 'admin.dashboard')->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});
