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
            <a href="/mahasiswa/pdf" class="btn btn-danger btn-sm">
                <i class="fas fa-file-pdf"></i> Cetak PDF
            </a>
            <a href="/mahasiswa/excel" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel"></i> Excel
            </a>
            <a href="/mahasiswa/csv" class="btn btn-info btn-sm">
                <i class="fas fa-file-csv"></i> CSV
            </a>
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

<div class="modal fade" id="modalEdit">
    <div class="modal-dialog">
        <form id="formEdit">
            @csrf
            <input type="hidden" id="edit_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Mahasiswa</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>NIM</label>
                        <input type="text" id="edit_nim" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" id="edit_nama" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Prodi</label>
                        <select id="edit_prodi" class="form-control">
                            <option value="1">Sistem Informasi</option>
                            <option value="2">Teknik Informatika</option>
                            <option value="3">Teknik Komputer</option>
                            <option value="4">TRPL</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="edit_status">
                            <label class="custom-control-label" for="edit_status">Active</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="/mahasiswa/simpan" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Mahasiswa</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>NIM</label>
                        <input type="text" name="nim" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Mahasiswa</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Program Studi</label>
                        <select name="prodi" class="form-control">
                            <option value="1">Sistem Informasi</option>
                            <option value="2">Teknik Informatika</option>
                            <option value="3">Teknik Komputer</option>
                            <option value="4">TRPL</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status Mahasiswa</label>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="statusSwitch" name="status_keaktifan" value="active" checked>
                            <label class="custom-control-label" for="statusSwitch">Active</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

@section('js')
<script>
    $(document).ready(function() {
        // 1. AMBIL DATA SAAT TOMBOL PENSIL DIKLIK
        $('.btn-edit').on('click', function() {
            let id = $(this).data('id');
            
            $.get('/mahasiswa/' + id, function(data) {
                $('#edit_id').val(data.id);
                $('#edit_nim').val(data.nim);
                $('#edit_nama').val(data.nama);
                $('#edit_prodi').val(data.id_prodi);
                $('#edit_status').prop('checked', data.status_aktif == 1);
                
                $('#modalEdit').modal('show');
            });
        });

        // 2. SIMPAN PERUBAHAN SAAT FORM DISUBMIT
        $('#formEdit').on('submit', function(e) {
            e.preventDefault();
            let id = $('#edit_id').val();
            
            $.ajax({
                url: '/mahasiswa/' + id,
                type: 'PUT',
                data: {
                    _token: '{{ csrf_token() }}',
                    nim: $('#edit_nim').val(),
                    nama: $('#edit_nama').val(),
                    prodi: $('#edit_prodi').val(),
                    status_keaktifan: $('#edit_status').is(':checked') ? '1' : '0'
                },
                success: function() {
                    location.reload();
                }
            });
        });

        // 3. LOGIKA HAPUS DATA
        $('.btn-delete').on('click', function() {
            let id = $(this).data('id');
            

            if (confirm('Yakin ingin menghapus data mahasiswa ini?')) {
                $.ajax({
                    url: '/mahasiswa/hapus/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function(xhr) {
                        alert("Terjadi kesalahan saat menghapus data.");
                    }
                });
            }
        });
    });
</script>
@stop
@stop