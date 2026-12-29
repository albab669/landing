<?php

use App\Support\QuranAcademyData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        Route::view('/login', 'admin.login')->name('login');
    });

    Route::middleware('auth')->group(function (): void {
        Route::view('/', 'admin.dashboard')->name('dashboard');

        Route::post('/logout', function (Request $request): RedirectResponse {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login');
        })->name('logout');
    });
});
