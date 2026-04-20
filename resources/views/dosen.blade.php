@extends('adminlte::page')

@section('title', 'Data Dosen')

@section('content_header')
    <h1>Manajemen Dosen (SIAKAD)</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Dosen</h3>
        <div class="card-tools">
            <a href="#" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Data
            </a>
            <button type="button" class="btn btn-default btn-sm" onclick="window.location.reload()">
                <i class="fas fa-sync"></i> Refresh
            </button>
        </div>
    </div>

    <div class="card-body">
        {{-- Komponen DataTable --}}
        @php
        $heads = [
            'ID',
            'NIDN',
            'Nama Dosen',
            ['label' => 'Program Studi', 'width' => 20],
            ['label' => 'Jabatan Akademik', 'width' => 20],
            ['label' => 'Status', 'width' => 10],
            ['label' => 'Opsi', 'no-export' => true, 'width' => 5],
        ];

        $config = [
            'language' => [ 
                'url' => '//cdn.datatables.net/plug-ins/1.10.19/i18n/Indonesian.json' 
            ],
        ];
        @endphp

        <x-adminlte-datatable id="tableDosen" :heads="$heads" :config="$config" striped hoverable bordered compressed>
            
            {{-- Data Dummy 1 --}}
            <tr>
                <td>1</td>
                <td>0123456789</td>
                <td>Dr. Ahmad Wijaya, M.Kom</td>
                <td>Teknik Informatika</td>
                <td>Lektor</td>
                <td><span class="badge badge-success">Aktif</span></td>
                <td>
                    <nobr>
                        <button class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">
                            <i class="fa fa-lg fa-fw fa-pen"></i>
                        </button>
                        <button class="btn btn-xs btn-default text-danger mx-1 shadow" title="Delete">
                            <i class="fa fa-lg fa-fw fa-trash"></i>
                        </button>
                    </nobr>
                </td>
            </tr>

            {{-- Data Dummy 2 --}}
            <tr>
                <td>2</td>
                <td>9876543210</td>
                <td>Dr. Siti Nuraini, M.T</td>
                <td>Sistem Informasi</td>
                <td>Asisten Ahli</td>
                <td><span class="badge badge-success">Aktif</span></td>
                <td>
                    <nobr>
                        <button class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">
                            <i class="fa fa-lg fa-fw fa-pen"></i>
                        </button>
                        <button class="btn btn-xs btn-default text-danger mx-1 shadow" title="Delete">
                            <i class="fa fa-lg fa-fw fa-trash"></i>
                        </button>
                    </nobr>
                </td>
            </tr>

        </x-adminlte-datatable>
    </div>
</div>
@endsection