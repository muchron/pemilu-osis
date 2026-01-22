<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('siswa', App\Http\Controllers\SiswaController::class);
Route::resource('pemilihan', App\Http\Controllers\PemilihanController::class);
Route::resource('kandidat', App\Http\Controllers\KandidatController::class);
