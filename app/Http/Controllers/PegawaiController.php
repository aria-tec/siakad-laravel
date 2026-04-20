<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class PegawaiController extends Controller
{
    /**
     * Menampilkan semua data pegawai ke view
     */
    public function tampil()
    {
        $data = Pegawai::all();
        return view('pegawai', ['data' => $data]);
    }

    /**
     * Menyimpan data pegawai baru ke database
     */
    public function simpan(Request $request)
    {
        $request->validate([
            'nip'                => 'required',
            'nama'               => 'required|string|max:255',
            'jenis_pegawai'      => 'required|string|max:100',
            'status_kepegawaian' => 'required|string|max:100',
            'unit_kerja'         => 'required'
        ]);

        Pegawai::create([
            'nip'                => $request->nip,
            'nama'               => $request->nama,
            'jenis_pegawai'      => $request->jenis_pegawai,
            'status_kepegawaian' => $request->status_kepegawaian,
            'unit_kerja'         => $request->unit_kerja
        ]);

        return redirect()->back()->with('success', 'Data pegawai berhasil ditambahkan');
    }

    /**
     * Menghapus data pegawai berdasarkan ID
     */
    public function hapus($id)
    {
        $data = Pegawai::findOrFail($id);
        $data->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }

    /**
     * Mengambil satu data pegawai dalam format JSON (untuk AJAX Edit)
     */
    public function show($id)
    {
        return response()->json(Pegawai::findOrFail($id));
    }

    /**
     * Memperbarui data pegawai (biasanya dipanggil via AJAX)
     */
    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $pegawai->update([
            'nip'                => $request->nip,
            'nama'               => $request->nama,
            'jenis_pegawai'      => $request->jenis_pegawai,
            'status_kepegawaian' => $request->status_kepegawaian,
            'unit_kerja'         => $request->unit_kerja
        ]);

        return response()->json(['success' => true]);
    }
}