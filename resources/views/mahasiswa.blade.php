@extends('adminlte::page')

@section('title', 'Data Mahasiswa')

@section('content_header')
    <h1>Manajemen Mahasiswa (SIAKAD)</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Mahasiswa Aktif</h3>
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
            'NIM',
            'Nama Mahasiswa',
            ['label' => 'Prodi', 'width' => 20],
            ['label' => 'Status Bayar (SIKEU)', 'width' => 15],
            ['label' => 'Opsi', 'no-export' => true, 'width' => 5],
        ];

        $config = [
            'language' => [ 
                'url' => '//cdn.datatables.net/plug-ins/1.10.19/i18n/Indonesian.json' 
            ],
        ];
        @endphp

        <x-adminlte-datatable id="tableMahasiswa" :heads="$heads" :config="$config" striped hoverable bordered compressed>
            {{-- Data Dummy untuk Testing Tampilan --}}
            <tr>
                <td>1</td>
                <td>20240001</td>
                <td>Budi Santoso</td>
                <td>Teknik Informatika</td>
                <td><span class="badge badge-success">Lunas</span></td>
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