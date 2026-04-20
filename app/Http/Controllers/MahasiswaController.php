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

    // 1. Fungsi Export CSV
   public function csv()
    {
        $data = Mahasiswa::all();
        $filename = "laporan-mahasiswa.csv";
    
        // Header untuk browser agar mendownload file
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($data) {
            $file = fopen('php://output', 'w');
        
            // Baris Header CSV
            fputcsv($file, ['NIM', 'Nama Mahasiswa', 'Program Studi']);

            // Isi Data
            foreach ($data as $mhs) {
                $prodi = '';
                if($mhs->id_prodi == 1) $prodi = 'Sistem Informasi';
                elseif($mhs->id_prodi == 2) $prodi = 'Teknik Informatika';
                elseif($mhs->id_prodi == 3) $prodi = 'Teknik Komputer';
                elseif($mhs->id_prodi == 4) $prodi = 'TRPL';

                fputcsv($file, [$mhs->nim, $mhs->nama, $prodi]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
}

    // 2. Fungsi Export Excel (Format .xlsx/xls)
    public function excel()
    {
        // Catatan: Biasanya menggunakan package Maatwebsite\Excel
        // Untuk latihan ini, kita arahkan ke unduhan file spreadsheet
        $data = Mahasiswa::all();
        return view('excel', compact('data')); 
    }
}
