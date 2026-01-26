<?php

use App\Models\Kandidat;
use App\Models\Siswa;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth:admin'])->group(function () {
    Route::resource('admin', App\Http\Controllers\AdminController::class);
    Route::resource('siswa', App\Http\Controllers\SiswaController::class);
    Route::resource('pemilihan', App\Http\Controllers\PemilihanController::class);
    Route::resource('kandidat', App\Http\Controllers\KandidatController::class);
});

Route::middleware(['auth:siswa'])->group(function () {
    Route::resource('pemilihan', App\Http\Controllers\PemilihanController::class)->only(['index', 'store']);
});

Route::get('/', function () {
    $kandidat = collect(Kandidat::withCount('pemilihan')->orderBy('pemilihan_count', 'desc')->get());
    $totalSiswa = Siswa::count();
    $sudahMemilih = Siswa::whereHas('pemilihan')->count();
    $belumMemilih = $totalSiswa - $sudahMemilih;
    $persentaseMemilih = $totalSiswa > 0 ? ($sudahMemilih / $totalSiswa) * 100 : 0;

    // Pastikan semua jam (0-23) ada datanya, jika kosong isi 0
    $chartJam = [];
    for ($i = 0; $i < 24; $i++) {
        $chartJam[$i.':00'] = $perJam[$i] ?? 0;
    }

    return view('welcome', [
        'title' => 'Welcome',
        'kandidat' => $kandidat,
        'statistik' => [
            'total_siswa' => $totalSiswa,
            'sudah_memilih' => $sudahMemilih,
            'belum_memilih' => $totalSiswa - $sudahMemilih,
            'persentase_memilih' => round($persentaseMemilih, 2),
        ],

    ]);
})->name('index');


Route::middleware(['guest:admin', 'guest:siswa'])->group(function () {
    Route::get('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login');
    Route::post('/login/auth', [App\Http\Controllers\AuthController::class, 'loginSiswa'])->name('login.auth');
    Route::post('/login/auth/admin', [App\Http\Controllers\AuthController::class, 'loginAdmin'])->name('login.auth.admin');
});


Route::resource('admin', App\Http\Controllers\AdminController::class)->only(['index']);
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

