<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return view('dashboard', [
            'jumlahMahasiswa' => Mahasiswa::count(),
            'jumlahProgramStudi' => ProgramStudi::count(),
        ]);
    })->name('dashboard');

    Route::get('/mahasiswa/tambah', [MahasiswaController::class, 'create'])
        ->name('mahasiswa.create');
    Route::resource('mahasiswa', MahasiswaController::class)->except(['show', 'create']);

    Route::get('/data-program-studi', function () {
        return response()->json(
            ProgramStudi::query()
                ->orderBy('nama_prodi')
                ->get(['id', 'kode_prodi', 'nama_prodi'])
        );
    })->name('data-program-studi');
});
