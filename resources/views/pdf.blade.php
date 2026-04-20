<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Mahasiswa</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body>
    <h3 class="text-center">DAFTAR MAHASISWA SIAKAD</h3>
    <br/>
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama Mahasiswa</th>
                <th>Program Studi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $mhs)
            <tr>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->nama }}</td>
                <td>
                    @if($mhs->id_prodi == 1) Sistem Informasi
                    @elseif($mhs->id_prodi == 2) Teknik Informatika
                    @elseif($mhs->id_prodi == 3) Teknik Komputer
                    @elseif($mhs->id_prodi == 4) TRPL
                    @else - @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>