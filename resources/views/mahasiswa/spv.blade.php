@extends('template.boot')

@section('page_style')
<meta name="csrf-token" content="{{ csrf_token() }}">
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
            Profile
        </h4>
    </div>
</div>

<div class="row main-content">
    <div class="col-md-12">
        <div class="card mb-4">
        
        <div class="d-flex justify-content-between pt-3 ps-4 pe-3">
            <h5 class="text-secondary">Profile</h5>
            <div class="text-end">
            <i class="menu-icon tf-icons ti ti-edit text-warning mt-2" data-id="{{$mahasiswa?->nim??''}}" onclick="edit($(this))"></i>
            <br>
            </div>
        </div>
        <hr class="my-0" />
        <div class="card-body">
            <div class="row">
                <div class="mb-3 col-md-6">
                <label for="name" class="form-label">Nama Mahasiswa</label>
                <input class="form-control" type="text" name="#" disabled value="{{$mahasiswa?->namamhs?? ''}}" autofocus/>
                </div>
                <div class="mb-3 col-md-6">
                <label for="nim" class="form-label">NIM</label>
                <input class="form-control" type="text" name="#" disabled value="{{$mahasiswa?->nim?? ''}}" />
                </div>
                <div class="mb-3 col-md-6">
                <label for="email" class="form-label">Email</label>
                <input class="form-control" type="text" name="#" disabled value="{{$mahasiswa?->emailmhs?? ''}}"/>
                </div>
                <div class="mb-3 col-md-6">
                <label for="nphp" class="form-label">No Handphone</label>
                <input class="form-control" type="text" name="#" disabled value="{{$mahasiswa?->nohpmhs??''}}" placeholder="-" />
                </div>
                <div class="mb-3 col-md-6">
                <label for="posisi" class="form-label">Posisi</label>
                <input class="form-control" type="text" name="#" disabled value="{{$mahasiswa?->posisi??''}}" placeholder="-" />
                </div>
                <div class="mb-3 col-md-6">
                <label for="fakultas" class="form-label">Fakultas</label>
                <input class="form-control" type="text" name="#" disabled value="{{$mahasiswa->fakultas?->fakultas??''}}" placeholder="-" />
                </div>
                <div class="mb-3 col-md-6">
                <label for="jurusan" class="form-label">Jurusan</label>
                <input class="form-control" type="text" name="#" disabled value="{{$mahasiswa->jurusan?->jurusan??''}}" placeholder="-" />
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card mb-4">
        
        <div class="d-flex justify-content-between pt-3 ps-4 pe-3">
            <h5 class="text-secondary">Pembimbing</h5>
            <div class="text-end">
            <i class="menu-icon tf-icons ti ti-edit text-warning mt-2" data-id="{{$mahasiswa?->nim??''}}" onclick="spv($(this))"></i>
            <br>
            </div>
        </div>
        <hr class="my-0" />
        <div class="card-body">
            <div class="row">
                <div class="mb-3 col-md-6">
                <label for="spv" class="form-label">Pembimbing</label>
                <input class="form-control" type="text" name="#" disabled value="{{$mahasiswa->spv?->nama??''}}" placeholder="-" />
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-pegawai-pilih" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header justify-content-center position-relative">
                <h5 class="modal-title" id="modal-title">Pilih Supervisor</h5>
                <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form class="default-form" method="POST" enctype="multipart/form-data" action="">
                @csrf
                <div class="modal-body">
                    <div class="col mb-2 form-input">
                        <label for="supervisor" class="form-label">Supervisor</label>
                        <select class="form-select select2" id="id_spv" name="id_spv" data-placeholder="Pilih Supervisor">
                            <option disabled selected>Pilih Supervisor</option>
                            @foreach ($pegawai as $p)
                                <option value="{{ $p->id_spv }}">{{ $p->nama }}</option>
                            @endforeach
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

{{-- modal  --}}
<div class="modal fade" id="modaleditprofile" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header justify-content-center position-relative">
                <h5 class="modal-title">Edit Profile</h5>
                <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form class="default-form" method="POST" enctype="multipart/form-data" action="">
                @csrf
                <div class="modal-body">

                    <div class="row">
                        <div class="col mb-2 form-input">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" id="namamhs" onkeyup="this.value = this.value.replace(/[^a-zA-Z\s]+/gi, '');" name="namamhs" class="form-control" />
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col mb-2 form-input">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" id="nim" name="nim" class="form-control" disabled placeholder="670888" />
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col mb-2 form-input">
                            <label for="email" class="form-label">Email</label>
                            <input type="text" id="emailmhs" disabled name="emailmhs" class="form-control" />
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col mb-2 form-input">
                            <label for="nohp" class="form-label">No Handphone</label>
                            <input type="text" id="nohpmhs" name="nohpmhs" class="form-control" placeholder="08771***" />
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col mb-2 form-input">
                            <label for="posisi" class="form-label">Posisi</label>
                            <input type="text" id="posisi" onkeyup="this.value = this.value.replace(/[^a-zA-Z\s]+/gi, '');" name="posisi" class="form-control" placeholder="Developer" />
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="col mb-2 form-input">
                        <label for="fakultas" class="form-label">Fakultas</label>
                        <select class="form-select select2" id="id_fakultas" name="id_fakultas" data-placeholder="Pilih Fakultas">
                            <option disabled selected>Pilih Fakultas</option>
                            @foreach ($fakultas as $f)
                                <option value="{{ $f->id_fakultas}}">{{ $f->fakultas }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col mb-2 form-input">
                        <label for="Jurusan" class="form-label">Jurusan</label>
                        <select class="form-select select2" id="id_jurusan" name="id_jurusan" data-placeholder="Pilih Jurusan">
                            <option disabled selected>Pilih Jurusan</option>
                            @foreach ($prodi as $p)
                                <option value="{{ $p->id_jurusan }}">{{ $p->jurusan }}</option>
                            @endforeach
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

    function edit(e) {
    let id = e.attr('data-id');
    let action = `{{ url('profile/update') }}/${id}`;
    let url = `{{ url('profile/edit') }}/${id}`;

        $.ajax({
            type: 'GET',
            url: url,
            success: function (response) {
                $("#modal-title").html("Edit Aktifitas");
                $("#modal-button").html("Update Data");
                $('#modaleditprofile form').attr('action', action);
                $('#namamhs').val(response.namamhs);
                $('#nim').val(response.nim);
                $('#emailmhs').val(response.emailmhs);
                $('#nohpmhs').val(response.nohpmhs);
                $('#posisi').val(response.posisi);
                $('#id_fakultas').val(response.id_fakultas).trigger('change');
                $('#id_jurusan').val(response.id_jurusan).trigger('change');
                // Baru tampilkan modal setelah data masuk
                $('#modaleditprofile').modal('show');
            }
        });
    }
    function spv(e) {
    let id = e.attr('data-id');
    let action = `{{ url('profile/spv') }}/${id}`;
    let url = `{{ url('profile/edit') }}/${id}`;

        $.ajax({
            type: 'GET',
            url: url,
            success: function (response) {
                $("#modal-title").html("Edit Aktifitas");
                $("#modal-button").html("Update Data");
                $('#modal-pegawai-pilih form').attr('action', action);
                $('#id_spv').val(response.id_spv).trigger('change');
                if (response.id_spv) {
                    $('#id_spv').prop('disabled', true);
                    $('#id_spv_hidden').val(response.id_spv); // tetap kirim ke server
                } else {
                    $('#id_spv').prop('disabled', false);
                    $('#id_spv_hidden').val('');
                }

                if (response.id_spv) {
                    $('#modal-button').prop('disabled', true);
                } else {
                    $('#modal-button').prop('disabled', false);
                }


                // Baru tampilkan modal setelah data masuk
                $('#modal-pegawai-pilih').modal('show');
            }
        });
    }

</script>

<script src="{{url('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
<script src="{{url('assets/js/extended-ui-sweetalert2.js')}}"></script>
@endsection
