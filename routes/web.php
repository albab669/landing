<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\JadualController;
use App\Http\Controllers\Admin\PengajarController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\TestimoniController;
use App\Http\Controllers\Admin\TetapanController;
use App\Http\Controllers\AdminAuthController;
use App\Models\Faq;
use App\Models\Pengajar;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Models\Testimoni;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing', [
        'tetapan' => SiteSetting::allAsMap(),
        'jumlahProgram' => Program::query()->where('aktif', true)->count(),
        'pengajar' => Pengajar::query()->where('aktif', true)->orderBy('susunan')->orderBy('id')->get(),
        'testimoni' => Testimoni::query()->where('aktif', true)->latest()->get(),
        'faqs' => Faq::query()->where('aktif', true)->orderBy('susunan')->orderBy('id')->get(),
    ]);
})->name('home');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.store');
    });

    Route::middleware('auth')->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::view('/pendaftaran', 'admin.pendaftarans.index')->name('pendaftarans.index');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::resource('program', ProgramController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->names('programs');

        Route::resource('jadual', JadualController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->names('jaduals');

        Route::resource('pengajar', PengajarController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->names('pengajars');

        Route::resource('testimoni', TestimoniController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->names('testimonis');

        Route::resource('faq', FaqController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->names('faqs');

        Route::get('/tetapan', [TetapanController::class, 'edit'])->name('tetapan.edit');
        Route::put('/tetapan', [TetapanController::class, 'update'])->name('tetapan.update');
    });
});
