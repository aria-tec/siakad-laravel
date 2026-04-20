@php
// Memberitahu browser bahwa ini adalah file Excel (.xls)
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=laporan-mahasiswa.xls");
@endphp

<table border="1">
    <thead>
        <tr>
            <th style="background-color: #f2f2f2;">NIM</th>
            <th style="background-color: #f2f2f2;">Nama Mahasiswa</th>
            <th style="background-color: #f2f2f2;">Program Studi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $mhs)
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