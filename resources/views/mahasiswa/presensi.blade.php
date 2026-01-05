@extends('template.boot')

@section('page_style')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{url('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
<style>
    .tooltip-inner {
        max-width: 210px;
        width: 900px;
    }
    .main-content {
        margin-left: 270px; 
        padding: 20px;
    }
</style>
@endsection

@section('content')
<div class="row main-content">
    <div class="col-md-8 col-12">
        <h4 class="fw-bold text-sm">Presensi</h4>
    </div>

    <div class="col-md-6">
        <div class="alert alert-warning alert-dismissible" role="alert">
            Lakukan Check-In dan Check-Out pada jam 09.00 dan 18.00 WIB
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>

        @if($isDisabled)
        <div class="alert alert-warning mt-2">
            Anda belum memilih supervisor. Silahkan pilih supervisor pada menu profil Anda.
        </div>
        @endif

        <div class="card">
            <div class="card-body text-center">
                <h1 class="mb-1 card-title attendance-timer text-primary m-0" id="work-time"></h1>
                <div class="d-flex align-items-center justify-content-around my-3 py-1">
                    <div>
                        <h4 class="mb-0">09.00</h4>
                        <span>Check-In</span>
                    </div>
                    <div>
                        <h4 class="mb-0">18.00</h4>
                        <span>Check-Out</span>
                    </div>
                    <div>
                        <h4 class="mb-0" id="current-date"></h4>
                        <span>Tanggal</span>
                    </div>
                </div>

                @php
                    use Carbon\Carbon;
                    $today = Carbon::now('Asia/Jakarta')->toDateString();
                    $now = Carbon::now('Asia/Jakarta');

                    $batasCheckIn = Carbon::createFromTime(24, 0, 0, 'Asia/Jakarta');
                    $presensiHariIni = \App\Models\Presensi::where('nim', auth()->user()->nim)
                        ->whereDate('tgl', $today)
                        ->whereNotNull('jamkeluar')
                        ->first();
                    $presensi = \App\Models\Presensi::where('nim', auth()->user()->nim)
                        ->whereDate('tgl', $today)
                        ->whereNull('jamkeluar')
                        ->first();
                    $disableCheckIn = $now->greaterThan($batasCheckIn) && !$presensi;
                @endphp

                <div class="d-flex align-items-center justify-content-center">
                    @if ($presensiHariIni)
                        <button type="button" class="btn btn-secondary d-flex align-items-center me-3" disabled>
                            <span class="ti-xs me-1 ti ti-user-check me-1"></span>Sudah Check-In & Check-Out Hari Ini
                        </button>
                    @elseif ($presensi)
                        <button type="button" id="modal-button-checkout"
                            class="btn btn-danger d-flex align-items-center me-3"
                            data-presensi-id="{{ $presensi->id_presensi }}">
                            <span class="ti-xs me-1 ti ti-user-x me-1"></span>Check-Out
                        </button>
                    @else
                        <button type="button" id="modal-button-checkin"
                            class="btn btn-primary d-flex align-items-center me-3"
                            @if($disableCheckIn || $isDisabled) disabled @endif>
                            <span class="ti-xs me-1 ti ti-user-check me-1"></span>
                            @if($disableCheckIn) Check-in Ditutup @else Check-In @endif
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Presensi -->
    <div class="col-md-8 col-12 g-4">
        <h4 class="fw-bold text-sm">Daftar Presensi</h4>
    </div>
    <div class="col-xl-12">
        <div class="card-datatable table-responsive">
            <table class="table" id="table-presensi-mahasiswa">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th style="min-width: 125px;">Check-In</th>
                        <th>Check-Out</th>
                        <th>Status</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal Check-in -->
<div class="modal fade" id="modalCheckinConfirm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Check-In</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4 pb-3 border-bottom">
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-2">
                                <span class="fs-4 fw-bold">Timestamp: </span>
                                <span class="fs-4 fw-bold text-primary" id="timestamp"></span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div>
                                <span class="fs-4 fw-bold">Tanggal: </span>
                                <span class="fs-4 fw-bold text-success" id="tanggal"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Pilih Tugas:</label>
                    <p class="text-muted mb-2 fst-italic small">Silakan pilih tugas yang ingin dikerjakan hari ini</p>
                    <div id="tugasList" class="border rounded p-3">
                        <p class="text-center text-muted">Memuat daftar tugas...</p>
                    </div>
                        <div class="mt-3">
                            <label for="catatanCheckin" class="form-label fw-bold">Catatan (Opsional)</label>
                            <textarea id="catatanCheckin" class="form-control" placeholder="Tulis catatan singkat..."></textarea>
                        </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btnSimpanCheckin" class="btn btn-primary">Simpan & Check-In</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Check-out -->
<div class="modal fade" id="modalCheckoutConfirm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header justify-content-center position-relative">
                <h5 class="modal-title">Check-Out & Catatan Tugas</h5>
                <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                    <div class="text-center mb-4 pb-3 border-bottom">
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-2">
                                    <span class="fs-4 fw-bold">Timestamp: </span>
                                    <span class="fs-4 fw-bold text-primary" id="timestamp-checkout"></span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div>
                                    <span class="fs-4 fw-bold">Tanggal: </span>
                                    <span class="fs-4 fw-bold text-success" id="tanggal-checkout"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <p class="text-muted small">Centang tugas yang sudah selesai dan tulis catatan singkat.</p>
                <div id="tugasCheckoutList" class="border rounded p-3">
                    <p class="text-center text-muted">Memuat daftar tugas...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btnSimpanCheckout" class="btn btn-success">Simpan & Check-Out</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('page_script')
<script src="{{url('assets/vendor/libs/jquery-repeater/jquery-repeater.js')}}"></script>
<script src="{{url('assets/js/forms-extras.js')}}"></script>
<script src="{{url('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
<script src="{{url('assets/js/extended-ui-sweetalert2.js')}}"></script>

<script>
    // Clock & Date
    function updateClock() {
        var now = new Date();
        var h = String(now.getHours()).padStart(2,'0');
        var m = String(now.getMinutes()).padStart(2,'0');
        var s = String(now.getSeconds()).padStart(2,'0');
        document.getElementById('work-time').textContent = h + ':' + m + ':' + s;
    }
    
    function updateDate() {
        var now = new Date();
        var day = String(now.getDate()).padStart(2,'0');
        var month = String(now.getMonth()+1).padStart(2,'0');
        var year = now.getFullYear();
        document.getElementById('current-date').textContent = day + '-' + month + '-' + year;
    }
    
    setInterval(updateClock, 1000);
    updateDate();

        // Client-side check-in validation
        function validateCheckinTime() {
            var now = new Date();
            var hour = now.getHours();
            var btn = document.getElementById('modal-button-checkin');
            if (btn) {
                if (hour < 8 || hour >= 18) {
                    btn.disabled = true;
                    btn.innerHTML = 'Check-In Ditutup';
                } else {
                    btn.disabled = false;
                    btn.innerHTML = '<span class="ti-xs me-1 ti ti-user-check me-1"></span>Check-In';
                }
            }
        }
        setInterval(validateCheckinTime, 1000);
        validateCheckinTime();

    // DataTable
    var table = $('#table-presensi-mahasiswa').DataTable({
        ajax: '{{ url("presensi/show/{id}") }}',
        serverSide: false,
        processing: true,
        deferRender: true,
        type: 'GET',
        destroy: true,
        columns: [
            {data: "DT_RowIndex"},
            {data: "tgl", name: "tgl"},
            {data: "jammasuk", name: "jammasuk"},
            {data: "jamkeluar", name: "jamkeluar"},
            {data: "status", name: "status"}
        ]
    });

    // ===== CHECK-IN =====
    $('#modal-button-checkin').on('click', function(e){
        e.preventDefault();
        var now = new Date();
        $('#tanggal').text(now.toLocaleDateString('id-ID'));
        $('#timestamp').text(now.toLocaleTimeString('id-ID'));

        $.get('{{ route("tugas.list") }}', function(data){
            var html = '';
            for(var i = 0; i < data.length; i++) {
                var t = data[i];
                html += '<div class="form-check">';
                html += '<input class="form-check-input tugas-checkbox" type="checkbox" value="' + t.id + '" id="tugas' + t.id + '">';
                html += '<label class="form-check-label" for="tugas' + t.id + '">' + t.judul + '</label>';
                html += '</div>';
            }
            $('#tugasList').html(html);
        });

        $('#modalCheckinConfirm').modal('show');
    });

    $('#btnSimpanCheckin').on('click', function(){
            var selectedTugas = [];
            $('.tugas-checkbox:checked').each(function(){
                selectedTugas.push($(this).val());
            });
            var catatan = $('#catatanCheckin').val();
        
            $.ajax({
                url: '{{ route("mhs.presensi.store") }}',
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'), 
                    tugas: selectedTugas,
                    catatan: catatan
                },
                success: function(res){
                    $('#modalCheckinConfirm').modal('hide');
                    Swal.fire('Berhasil!', res.message, 'success');
                    table.ajax.reload();
                    setTimeout(function(){ location.reload(); }, 1500);
                },
                error: function(xhr){
                    var errorMsg = 'Gagal menyimpan presensi';
                    if(xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    Swal.fire('Error', errorMsg, 'error');
                }
            });
    });

   // ===== CHECK-OUT =====
$('#modal-button-checkout').on('click', function(e){
    e.preventDefault();

    // Set timestamp dan tanggal checkout
    var now = new Date();
    $('#tanggal-checkout').text(now.toLocaleDateString('id-ID'));
    $('#timestamp-checkout').text(now.toLocaleTimeString('id-ID'));

    // Ambil tugas dari presensi terbaru yang belum checkout
    $.get('{{ route("tugas.latest") }}', function(data){
        var dataHtml = '';
        if(data.length === 0){
            dataHtml = '<p class="text-muted">Tidak ada tugas yang dipilih saat check-in.</p>';
        } else {
            for(var i=0; i<data.length; i++){
                var t = data[i];
                var isDisabled = t.status === 'Sudah Dikerjakan' ? 'checked disabled' : '';
                var catatan = t.pivot && t.pivot.catatan ? t.pivot.catatan : '';

                dataHtml += '<div class="form-check mb-2">';
                dataHtml += '<input class="form-check-input tugas-checkbox" type="checkbox" value="'+t.id+'" id="checkout'+t.id+'" '+isDisabled+'>';
                dataHtml += '<label class="form-check-label fw-bold" for="checkout'+t.id+'">'+t.judul+'</label>';
                dataHtml += '<input type="text" class="form-control tugas-catatan mt-1" placeholder="Catatan..." value="'+catatan+'" data-tugas-id="'+t.id+'">';
                dataHtml += '</div>';
            }
        }

        $('#tugasCheckoutList').html(dataHtml);
        $('#modalCheckoutConfirm').modal('show');
    });
});

// Simpan & Check-out
$('#btnSimpanCheckout').on('click', function(){
    var tugasData = [];
    $('#tugasCheckoutList .form-check').each(function(){
        var checkbox = $(this).find('.tugas-checkbox');
        var tugasId = checkbox.val();
        var catatan = $(this).find('.tugas-catatan').val();
        var done = checkbox.is(':checked') ? 1 : 0;

        tugasData.push({
            tugas_id: tugasId,
            catatan: catatan,
            done: done
        });
    });

    $.ajax({
        url: '{{ route("presensi.checkout") }}',
        method: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            tugas: tugasData
        },
        success: function(res){
            $('#modalCheckoutConfirm').modal('hide');
            Swal.fire('Berhasil!', res.message, 'success').then(function(){
                location.reload();
            });
        },
        error: function(xhr){
            var errorMsg = 'Gagal menyimpan check-out';
            if(xhr.responseJSON && xhr.responseJSON.message){
                errorMsg = xhr.responseJSON.message;
            }
            Swal.fire('Error', errorMsg, 'error');
        }
    });

    $.get('{{ route("tugas.latest") }}', function(data){
    var html = '';
    if(data.length === 0){
        html = '<p class="text-center text-muted">Tidak ada tugas yang dipilih.</p>';
    } else {
        for(var i = 0; i < data.length; i++) {
            var t = data[i];
            html += '<div class="form-check">';
            html += '<input class="form-check-input tugas-checkbox" type="checkbox" value="' + t.id + '" id="tugas' + t.id + '">';
            html += '<label class="form-check-label" for="tugas' + t.id + '">' + t.judul + '</label>';
            html += '</div>';
        }
    }
    $('#tugasList').html(html);
});

});

</script>
@endsection