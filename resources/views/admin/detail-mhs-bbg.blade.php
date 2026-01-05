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
    <div class="col-md-8 col-12">
        <h4 class="fw-bold text-sm"><span class="text-muted fw-light text-xs"></span>
            List Mahasiswa Bimbingan
        </h4>
        <div class="btn btn-warning" onclick="history.back()" style="cursor: pointer;">
            <span>Kembali</span>
        </div>
    </div>

    <div class="col-xl-12">
        <div class="nav-align-top">
            <div class="tab-content mt-4">
                <div class="tab-pane fade show active" id="navs-pills-justified-users" role="tabpanel">
                    <div class="card-datatable table-responsive">
                        <table class="table" id="table-detail-mhs-bbg">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>Email</th>
                                    <th>Jurusan</th>
                                    <th>Fakultas</th>
                                    {{-- <th>aksi</th> --}}
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="edit-spv-mhs" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header text-center d-block">
                <h5 class="modal-title" id="modal-title">Pilih Supervisor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="default-form" method="POST" enctype="multipart/form-data" action="{{ url('profile/update') }}">
                @csrf
                <div class="modal-body">
                    <div class="col mb-2 form-input">
                        <label for="supervisor" class="form-label">Supervisor</label>
                        <select class="form-select select2" id="id_spv" name="id_spv" data-placeholder="Pilih Supervisor">
                            <option disabled selected>Pilih Supervisor</option>
                            {{-- @foreach ($spv as $p)
                                <option value="{{ $p->id_spv }}">{{ $p->nama }}</option>
                            @endforeach --}}
                        </select>

                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" data-bs-toggle="first" id="modal-button" class="btn btn-primary">Simpan</button>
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

    var spv = '{{ $spv->id_spv }}'; // Ambil id_spv dari view
    var table = $('#table-detail-mhs-bbg').DataTable({
        ajax: `/pegawai/detail-show/${spv}`,
        serverSide: false,
        processing: true,
        deferRender: true,
        type: 'GET',
        destroy: true,
        columns: [
            {
                data: 'DT_RowIndex'
            },
            {
                data: "namamhs",
                name: "namamhs"
            },
            {
                data: "emailmhs",
                name: "emailmhs"
            },
            {
                data: "jurusan.jurusan",
                name: "jurusan"
            },
            {
                data: "fakultas.fakultas",
                name: "fakultas"
            },
            // {
            //     data: "action",
            //     name: "action"
            // }

        ]
    });




    jQuery(function() {
        jQuery('.showSingle').click(function() {
            jQuery('.targetDiv').hide('.cnt');
            jQuery('#div' + $(this).attr('target')).slideToggle();
        });
    });

    function validatePassword() {
        const passwordInput = document.getElementById('password');
        const feedback = passwordInput.nextElementSibling;

        if (passwordInput.value.length >= 8) {
            passwordInput.classList.remove('is-invalid');
            feedback.style.display = 'none';
        } else {
            passwordInput.classList.add('is-invalid');
            feedback.style.display = 'block';
        }
    }
</script>

<script src="{{url('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
<script src="{{url('assets/js/extended-ui-sweetalert2.js')}}"></script>
@endsection
