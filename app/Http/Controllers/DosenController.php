<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;

class DosenController extends Controller
{
    public function tampil()
    {
        $data = Pegawai::all();
        return view('pegawai', ['data' => $data]);
    }
}