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
        Detail Presensi {{ $mahasiswa->namamhs ?? '' }}
        </h4>
        <div class="btn btn-primary" onclick="history.back()" style="cursor: pointer;">
            <span>Kembali</span>
        </div>
    </div>
    <div class="col-xl-12">
        <div class="nav-align-top">
            <div class="tab-content mt-4">
                <div class="tab-pane fade show active" id="navs-pills-justified-users" role="tabpanel">
                    <div class="card-datatable table-responsive">
                        <table class="table" id="table-detail-presensimhs">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Date</th>
                                    <th>Check-In</th>
                                    <th>Check-Out</th>
                                    <th>NIM</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page_script')
<script src="{{url('assets/vendor/libs/jquery-repeater/jquery-repeater.js')}}"></script>
<script src="{{url('assets/js/forms-extras.js')}}"></script>
<script>

    var nim = '{{ $mahasiswa->nim }}'; // Ambil nim dari view

    var table = $('#table-detail-presensimhs').DataTable({
        ajax: `/spv-presensi-mhs/show2/${nim}`, // Endpoint dengan nim dinamis
        serverSide: false,
        processing: true,
        deferRender: true,
        type: 'GET',
        destroy: true,
        columns: [{
                data: "DT_RowIndex"
            },
            {
                data: "tgl",
                name: "tgl"
            },
            {
                data: "jammasuk",
                name: "jammasuk"
            },
            {
                data: "jamkeluar",
                name: "jamkeluar"
            },
            {
                data: "mahasiswa.nim",
                name: "nim"
            },
            {
                data: "status",
                name: "status"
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
