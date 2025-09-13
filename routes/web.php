<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController; // <-- 1. Tambahkan ini

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Rute untuk halaman depan (landing page)
Route::get('/', function () {
    return view('landing');
});

// Grup rute yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    // Rute untuk dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Rute untuk manajemen data siswa
    Route::resource('siswa', SiswaController::class);

    // Rute untuk manajemen data guru
    Route::resource('guru', GuruController::class);

    // Rute untuk manajemen data kelas (TAMBAHKAN INI)
    Route::resource('kelas', KelasController::class); // <-- 2. Tambahkan ini

    // Rute untuk profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';