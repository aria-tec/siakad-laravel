<?php

use Illuminate\Support\Facades\Route;
use App\Models\Mahasiswa;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\DosenController;


Route::get('/', function () {
    return view('dashboard');
});

Route::get('/dosen', [DosenController::class, 'tampil']);

Route::get('/mahasiswa', [MahasiswaController::class, 'tampil']);

Route::post('/mahasiswa/simpan', [MahasiswaController::class, 'simpan']);

Route::get('/mahasiswa/pdf', [MahasiswaController::class, 'pdf']);

Route::get('/mahasiswa/csv', [MahasiswaController::class, 'csv']);
Route::get('/mahasiswa/excel', [MahasiswaController::class, 'excel']);

// Untuk Pegawai
Route::get('/pegawai/{id}', [PegawaiController::class, 'show']);
Route::put('/pegawai/{id}', [PegawaiController::class, 'update']);

// Untuk Dosen
Route::get('/dosen/{id}', [DosenController::class, 'show']);
Route::put('/dosen/{id}', [DosenController::class, 'update']);

Route::get('/pegawai', [PegawaiController::class, 'tampil']);
Route::post('/pegawai/simpan', [PegawaiController::class, 'simpan']);
Route::delete('/pegawai/hapus/{id}', [PegawaiController::class, 'hapus']);

Route::get('/mahasiswa/{id}', [MahasiswaController::class, 'show']);

Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update']);

Route::delete('/mahasiswa/hapus/{id}', [MahasiswaController::class, 'hapus']);