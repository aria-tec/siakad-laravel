@extends('adminlte::page')

@section('title', 'Data Dosen')

@section('content_header')
    <h1>Manajemen Pegawai (SIMPEG)</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Pegawai</h3>
        <div class="card-tools">
            <a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
                <i class="fas fa-plus"></i> Tambah Data
            </a>
            <button class="btn btn-warning btn-sm" onclick="location.reload()">
                <i class="fas fa-sync"></i> Refresh
            </button>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered" id="tableDosen">
            <thead>
                <tr>
                    <th>NIDN</th>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th>Jabatan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $item)
                <tr>
                    <td>{{ $item->nip }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>
                        @if($item->unit_kerja == 1)
                            Sistem Informasi
                        @elseif($item->unit_kerja == 2)
                            Teknik Informatika
                        @elseif($item->unit_kerja == 3)
                            Teknik Komputer
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $item->jenis_pegawai }}</td>
                    <td>
                        @if($item->status_kepegawaian == 'Tetap')
                            <span class="badge badge-success">Tetap</span>
                        @else
                            <span class="badge badge-danger">Kontrak</span>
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

{{-- ================= MODAL TAMBAH ================= --}}
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog">
        <form action="/pegawai/simpan" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Tambah Dosen</h5>
                </div>
                <div class="modal-body">
                    <input type="text" name="nip" class="form-control mb-2" placeholder="NIP" required>
                    <input type="text" name="nama" class="form-control mb-2" placeholder="Nama" required>
                    <select name="unit_kerja" class="form-control mb-2">
                        <option value="1">Sistem Informasi</option>
                        <option value="2">Teknik Informatika</option>
                        <option value="3">Teknik Komputer</option>
                    </select>
                    <select name="jenis_pegawai" class="form-control mb-2">
                        <option value="Dosen">Dosen</option>
                        <option value="Tenaga Kependidikan">Tenaga Kependidikan</option>
                    </select>
                    <select name="status_kepegawaian" class="form-control mb-2">
                        <option value="Tetap">Tetap</option>
                        <option value="Kontrak">Kontrak</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ================= MODAL EDIT ================= --}}
<div class="modal fade" id="modalEdit">
    <div class="modal-dialog">
        <form id="formEdit">
            @csrf
            <input type="hidden" id="edit_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Edit Dosen</h5>
                </div>
                <div class="modal-body">
                    <input type="text" id="edit_nip" class="form-control mb-2" placeholder="NIP">
                    <input type="text" id="edit_nama" class="form-control mb-2" placeholder="Nama">
                    <select id="edit_unit_kerja" class="form-control mb-2">
                        <option value="1">Sistem Informasi</option>
                        <option value="2">Teknik Informatika</option>
                        <option value="3">Teknik Komputer</option>
                    </select>
                    <select id="edit_jenis_pegawai" class="form-control mb-2">
                        <option value="Dosen">Dosen</option>
                        <option value="Tenaga Kependidikan">Tenaga Kependidikan</option>
                    </select>
                    <select id="edit_status_kepegawaian" class="form-control mb-2">
                        <option value="Tetap">Tetap</option>
                        <option value="Kontrak">Kontrak</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function(){
    $('#tableDosen').DataTable({
        responsive: true,
        autoWidth: false,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json'
        }
    });

    // ================= DELETE =================
    $('.btn-delete').click(function(){
        let id = $(this).data('id');
        if(confirm('Yakin hapus?')){
            $.post('/pegawai/hapus/' + id, {
                _token: '{{ csrf_token() }}',
                _method: 'DELETE'
            }, function(){
                location.reload();
            });
        }
    });

    // ================= EDIT LOAD =================
    $('.btn-edit').click(function(){
        let id = $(this).data('id');
        $.get('/pegawai/' + id, function(data){
            $('#edit_id').val(data.id);
            $('#edit_nip').val(data.nip);
            $('#edit_nama').val(data.nama);
            $('#edit_unit_kerja').val(data.unit_kerja);
            $('#edit_jenis_pegawai').val(data.jenis_pegawai);
            $('#edit_status_kepegawaian').val(data.status_kepegawaian);
            $('#modalEdit').modal('show');
        });
    });

    // ================= UPDATE =================
    $('#formEdit').submit(function(e){
        e.preventDefault();
        let id = $('#edit_id').val();
        $.post('/pegawai/' + id, {
            _token: '{{ csrf_token() }}',
            _method: 'PUT',
            nip: $('#edit_nip').val(),
            nama: $('#edit_nama').val(),
            unit_kerja: $('#edit_unit_kerja').val(),
            jenis_pegawai: $('#edit_jenis_pegawai').val(),
            status_kepegawaian: $('#edit_status_kepegawaian').val()
        }, function(){
            location.reload();
        });
    });
});
</script>
@endsection