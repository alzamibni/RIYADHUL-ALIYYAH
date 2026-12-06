<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentApplicationController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sejarah', function () {
    return view('sejarah');
});

Route::get('/pendaftaran', [StudentApplicationController::class, 'create'])->name('pendaftaran.create');
Route::post('/pendaftaran', [StudentApplicationController::class, 'store'])->name('pendaftaran.store');
