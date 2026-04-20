@extends('adminlte::page')

@section('title', 'Data Mahasiswa')

@section('content_header')
    <h1>Manajemen Mahasiswa (SIAKAD)</h1>
@endsection

@section('css')
<style>
    .form-switch .form-check-input {
        width: 40px;
        height: 20px;
        cursor: pointer;
    }
</style>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Mahasiswa Aktif</h3>
        <div class="card-tools">
            <a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
                <i class="fas fa-plus"></i> Tambah Data
            </a>
            <button type="button" class="btn btn-default btn-sm" onclick="window.location.reload()">
                <i class="fas fa-sync"></i> Refresh
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success m-2">
            {{ session('success') }}
        </div>
    @endif

    <div class="card-body">
        <table id="tableMahasiswa" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Program Studi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                    <tr>
                        <td>{{ $item->nim }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>
                            @if($item->id_prodi == 1)
                                Sistem Informasi
                            @elseif($item->id_prodi == 2)
                                Teknik Informatika
                            @elseif($item->id_prodi == 3)
                                Teknik Komputer
                            @elseif($item->id_prodi == 4)
                                TRPL
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <nobr>
                                <button class="btn btn-xs btn-default text-primary mx-1 shadow btn-edit" data-id="{{ $item->id }}">
                                    <i class="fa fa-pen"></i>
                                </button>
                                <button class="btn btn-xs btn-default text-danger mx-1 shadow btn-delete" data-id="{{ $item->id }}">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </nobr>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@stop