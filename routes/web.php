<?php

use App\Support\QuranAcademyData;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing', [
        'pengajar' => QuranAcademyData::pengajar(),
        'testimoni' => QuranAcademyData::testimoni(),
        'faqs' => QuranAcademyData::faqs(),
    ]);
})->name('home');
