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
    
    <div class="col-xl-12 mt-3">
        <div class="card-datatable table-responsive">
            <table class="table table-bordered table-striped" id="table-tugas">
                <thead class="table-white">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Mahasiswa Ditugaskan</th>
                        <th>Status</th>
                        <th>Waktu Pengerjaan</th>
                    </tr>
                </thead>
            </table>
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
            ajax: '{{ route("tugas.data1") }}',
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'judul', name: 'judul' },
                { data: 'deskripsi', name: 'deskripsi' },
                { data: 'mahasiswa', name: 'mahasiswa' },
                { data: 'status', name: 'status', render: function(data, type, row) {
                    if (data === 'Tidak dikerjakan') {
                        return '<span style="background-color: red; color: white; padding: 2px 4px; border-radius: 3px;">' + data + '</span>';
                    }
                    return data;
                }},
                { data: 'waktu_pengerjaan', name: 'waktu_pengerjaan', render: function(data, type, row) {
                    if (row.status === 'Sudah Dikerjakan') {
                        const createdAt = new Date(row.created_at);
                        const updatedAt = new Date(row.updated_at);
                        const diffMs = updatedAt - createdAt;
                        const diffDays = Math.floor(diffMs / (1000 * 60 * 60 * 24));
                        const diffHours = Math.floor((diffMs % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                        const diffMinutes = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));
                        return `${diffDays} hari, ${diffHours} jam, ${diffMinutes} menit`;
                    }
                    return '-';
                }},
            ]
        });
    });
</script>
@endsection
