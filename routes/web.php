<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;

use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Guru;
use App\Models\Siswa;

/*
|--------------------------------------------------------------------------
| ROUTE LOGIN (tidak perlu login)
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| SEMUA YANG SUDAH LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/', function () {
        return view('dashboard', [
            'totalAlat' => Alat::count(),
            'totalPeminjam' => Guru::count() + Siswa::count(),
            'totalPeminjaman' => Peminjaman::count(),
        ]);
    })->name('dashboard');

    // Bisa diakses semua user yang login
    Route::resource('alat', AlatController::class);
    Route::resource('peminjaman', PeminjamanController::class);

});


/*
|--------------------------------------------------------------------------
| KHUSUS ADMIN SAJA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::resource('guru', GuruController::class);
    Route::resource('siswa', SiswaController::class);

});