<?php

use Illuminate\Support\Facades\Route;
use App\Models\Mahasiswa;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/dosen', function () {
    return view('dosen');
});

Route::get('/mahasiswa', [MahasiswaController::class, 'tampil']);

Route::post('/mahasiswa/simpan', [MahasiswaController::class, 'simpan']);

Route::get('/mahasiswa/pdf', [MahasiswaController::class, 'pdf']);

Route::get('/mahasiswa/csv', [MahasiswaController::class, 'csv']);
Route::get('/mahasiswa/excel', [MahasiswaController::class, 'excel']);

Route::get('/mahasiswa/{id}', [MahasiswaController::class, 'show']);

Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update']);

Route::delete('/mahasiswa/hapus/{id}', [MahasiswaController::class, 'hapus']);