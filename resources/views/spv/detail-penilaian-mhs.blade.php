@extends('template.boot')
@section('meta_header')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('page_style')
<link rel="stylesheet" href="{{url('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
<style>
    .tooltip-inner {
        max-width: 210px;
        /* If max-width does not work, try using width instead */
        width: 900px;
    }
    .main-content {
        margin-left: 270px; /* atau sesuai lebar sidebar kamu */
        padding: 20px;
    }
</style>
@endsection

@section('content')
<div class="row main-content">
    <div class="col-md-8 col-12 g-4">
        <h4 class="fw-bold text-sm"><span class="text-muted fw-light text-xs"></span>
        Nilai {{ $mahasiswa->namamhs ?? '' }}
        </h4>
        <div class="btn btn-primary" onclick="history.back()" style="cursor: pointer;">
            <span>Kembali</span>
        </div>
         
    </div>
    <div class="col-md-2 col-12 mb-3 ps-5 d-flex justify-content-between">
        </div>
        <div class="col-md-2 col-12 text-end">
            <button class="btn btn-warning waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#modal-nilai">Tambah</button>
        </div>
    <div class="col-xl-12">
        <div class="nav-align-top">
            <div class="tab-content mt-4">
                <div class="tab-pane fade show active" id="navs-pills-justified-users" role="tabpanel">
                    <div class="card-datatable table-responsive">
                        <table class="table" id="table-detail-penilaian">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Mahasiswa</th>
                                    <th>Komponen Penilaian</th>
                                    <th>Nilai</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- Modal Tambah Nilai Mahasiswa --}}
<div class="modal fade" id="modal-nilai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header justify-content-center position-relative">
                <h5 class="modal-title">Input Penilaian Mahasiswa</h5>
                <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form class="default-form" method="POST" action="{{ route('spv.nilai.store') }}">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="nim" id="input-nim" value="{{ $mahasiswa->nim ?? '' }}">

                    <div class="mb-3">
                        <label for="id_komponen" class="form-label">Komponen Penilaian</label>
                        <select name="komponen" id="id_komponen" class="form-select" required>
                            <option value="">-- Pilih Komponen --</option>
                            @foreach($komponen as $item)
                                <option value="{{ $item->id_komponen }}">{{ $item->komponen }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback">Pilih komponen penilaian.</div>
                    </div>

                    <div class="mb-3">
                        <label for="nilai" class="form-label">Nilai</label>
                        <select name="nilai" id="nilai" class="form-select" required>
                            <option value="">-- Pilih Nilai --</option>
                            <option value="A">A</option>
                            <option value="AB">AB</option>
                            <option value="B">B</option>
                            <option value="BC">BC</option>
                            <option value="C">C</option>
                            <option value="CD">CD</option>
                            <option value="E">E</option>
                        </select>
                        <div class="invalid-feedback">Pilih nilai mahasiswa.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan Nilai</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('page_script')
<script src="{{url('assets/vendor/libs/jquery-repeater/jquery-repeater.js')}}"></script>
<script src="{{url('assets/js/forms-extras.js')}}"></script>
<script>

    var nim = '{{ $mahasiswa->nim }}'; // Ambil nim dari view

    var table = $('#table-detail-penilaian').DataTable({
        ajax: `/spv-nilai/detail/${nim}`, // Endpoint dengan nim dinamis
        serverSide: false,
        processing: true,
        deferRender: true,
        type: 'GET',
        destroy: true,
        columns: [{
                data: "DT_RowIndex"
            },
            {
                data: "nim.namamhs",
                name: "namamhs"
            },
            {
                data: "komponen",
                name: "komponen"
            },
            {
                data: "nilai",
                name: "nilai"
            },
            {
                data: "action",
            },
        ]
    });
    jQuery(function() {
        jQuery('.showSingle').click(function() {
            jQuery('.targetDiv').hide('.cnt');
            jQuery('#div' + $(this).attr('target')).slideToggle();
        });
    });
</script>

<script src="{{url('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
<script src="{{url('assets/js/extended-ui-sweetalert2.js')}}"></script>
@endsection
