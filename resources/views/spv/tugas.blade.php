@extends('template.boot')

@section('meta_header')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('page_style')
<link rel="stylesheet" href="{{ url('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<style>
    .main-content {
        margin-left: 270px;
        padding: 20px;
    }
</style>
@endsection

@section('content')
<div class="row main-content">
    <div class="col-md-8 col-12">
        <h4 class="fw-bold text-sm">Tugas Mahasiswa</h4>
    </div>
    <div class="col-md-4 col-12 text-end">
        <button class="btn btn-warning waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#modal-tugas">Tambah Tugas</button>
    </div>

    <div class="col-xl-12 mt-3">
        <div class="card-datatable table-responsive">
            <table class="table table-bordered table-striped" id="table-tugas">
                <thead class="table-white">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Mahasiswa Ditugaskan</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-tugas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header justify-content-center position-relative">
                <h5 class="modal-title">Tambah Tugas</h5>
                <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="POST" action="{{ route('tugas.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-2">
                        <label for="judul" class="form-label">Judul</label>
                        <input type="text" id="judul" name="judul" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control"></textarea>
                    </div>
                    <div class="mb-2">
                        <label for="mahasiswa" class="form-label">Nama Mahasiswa</label>
                        <select id="mahasiswa" name="mahasiswa" class="form-select" required>
                            <option value="" disabled selected>Pilih Mahasiswa</option>
                            @foreach($mahasiswaBimbingan as $mhs)
                                <option value="{{ $mhs->namamhs }}">{{ $mhs->namamhs }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="deadline" class="form-label">Deadline</label>
                        <input type="date" id="deadline" name="deadline" class="form-control" required>
                    </div>
                    <div class="mb-2">
                            <!-- Status diatur otomatis dari backend, tidak perlu input di modal -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('page_script')
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('#table-tugas').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route("tugas.data") }}',
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'judul', name: 'judul' },
                { data: 'deskripsi', name: 'deskripsi' },
                { data: 'mahasiswa', name: 'mahasiswa' },
                { data: 'deadline', name: 'deadline' },
                { data: 'status', name: 'status' },
                { data: 'aksi', name: 'aksi', orderable: true, searchable: true }
            ]
        });
    });
</script>
@endsection