<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function tampil()
    {
        // Mengambil semua data dari tabel mahasiswa
        $data = Mahasiswa::all();
        
        // Mengirim data ke view mahasiswa.blade.php
        return view('mahasiswa', ['data' => $data]);
    }
}
