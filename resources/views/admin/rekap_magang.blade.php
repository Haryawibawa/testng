@extends('template.boot')

@section('page_style')
<style>
    .main-content {
        margin-left: 270px;
        padding: 20px;
    }
</style>
@endsection

@section('content')
<div class="row main-content">
    <div class="col-md-12 col-12 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Rekap Jumlah Magang per Fakultas/Prodi</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped" id="rekap-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Fakultas/Prodi</th>
                            <th>Jumlah Mahasiswa Magang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rekapData as $index => $data)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $data->jurusan }}</td>
                            <td>{{ $data->total }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page_script')
<script>
    $(document).ready(function () {
        $('#rekap-table').DataTable();
    });
</script>
@endsection