<?php


namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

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

    public function simpan(Request $request)
    {
        // VALIDASI
        $request->validate([
            'nim'   => 'required',
            'nama'  => 'required|string|max:255',
            'prodi' => 'required|string|max:100',
        ]);

        // SIMPAN DATA
        Mahasiswa::create([
            'nim'          => $request->nim,
            'nama'         => $request->nama,
            'id_prodi'     => $request->prodi,
            'status_aktif' => $request->has('status_keaktifan') ? '1' : '0'
        ]);

        // REDIRECT
        return redirect()->back()->with('success', 'Data mahasiswa berhasil ditambahkan');
    }

    public function show($id)
    {
        return response()->json(Mahasiswa::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $mhs = Mahasiswa::findOrFail($id);

        $mhs->update([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'id_prodi' => $request->prodi,
            'status_aktif' => $request->status_keaktifan,
        ]);

        return response()->json(['success' => true]);
    }

    public function hapus($id)
    {
        $data = Mahasiswa::findOrFail($id);
        $data->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }

    public function pdf()
    {
        $data = Mahasiswa::all(); // Mengambil semua data mahasiswa
        $pdf = Pdf::loadview('pdf', ['data' => $data]); // Memanggil view pdf.blade.php
        return $pdf->download('laporan-mahasiswa.pdf'); // Download file hasil generate
    }
}
