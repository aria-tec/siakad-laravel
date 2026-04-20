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
            <button class="btn btn-primary btn-sm" onclick="location.reload()">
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
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ================= MODAL TAMBAH ================= --}}
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog">
        <form action="/dosen/simpan" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Tambah Dosen</h5>
                </div>
                <div class="modal-body">
                    <input type="text" name="nidn" class="form-control mb-2" placeholder="NIDN" required>
                    <input type="text" name="nama" class="form-control mb-2" placeholder="Nama" required>
                    <select name="prodi" class="form-control mb-2">
                        <option value="SI">Sistem Informasi</option>
                        <option value="TI">Teknik Informatika</option>
                    </select>
                    <input type="text" name="jabatan" class="form-control mb-2" placeholder="Jabatan">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" name="status" class="custom-control-input" id="statusTambah" checked>
                        <label class="custom-control-label" for="statusTambah">Aktif</label>
                    </div>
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
                    <input type="text" id="edit_nidn" class="form-control mb-2">
                    <input type="text" id="edit_nama" class="form-control mb-2">
                    <select id="edit_prodi" class="form-control mb-2">
                        <option value="SI">Sistem Informasi</option>
                        <option value="TI">Teknik Informatika</option>
                    </select>
                    <input type="text" id="edit_jabatan" class="form-control mb-2">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" id="edit_status" class="custom-control-input">
                        <label class="custom-control-label" for="edit_status">Aktif</label>
                    </div>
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
});

$(function(){
    // ================= DELETE =================
    $('.btn-delete').click(function(){
        let id = $(this).data('id');
        if(confirm('Yakin hapus?')){
            $.post('/dosen/hapus/' + id, {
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
        $.get('/dosen/' + id, function(data){
            $('#edit_id').val(data.id);
            $('#edit_nidn').val(data.nidn);
            $('#edit_nama').val(data.nama);
            $('#edit_prodi').val(data.prodi);
            $('#edit_jabatan').val(data.jabatan);
            $('#edit_status').prop('checked', data.status === 'active');
            $('#modalEdit').modal('show');
        });
    });

    // ================= UPDATE =================
    $('#formEdit').submit(function(e){
        e.preventDefault();
        let id = $('#edit_id').val();
        $.post('/dosen/' + id, {
            _token: '{{ csrf_token() }}',
            _method: 'PUT',
            nidn: $('#edit_nidn').val(),
            nama: $('#edit_nama').val(),
            prodi: $('#edit_prodi').val(),
            jabatan: $('#edit_jabatan').val(),
            status: $('#edit_status').is(':checked') ? 'active' : 'inactive'
        }, function(){
            location.reload();
        });
    });
});
</script>
@endsection