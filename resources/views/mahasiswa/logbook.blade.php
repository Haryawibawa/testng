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
        margin-left: 270px; /* atau sesuai lebar sidebar kamu */
        padding: 20px;
        margin-right: 20px;
    }

    /* Make Add Activity match theme */
    .btn-theme-blue {
        background-color: #0d6efd !important;
        color: #fff !important;
        border-color: #0d6efd !important;
    }

    /* Small spacing for export buttons */
    .dt-export-btn {
        margin-right: 6px;
    }

    /* Adjust DataTables dom layout containers used below */
    .dt-controls {
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:12px;
        margin-bottom:10px;
        flex-wrap:wrap;
    }
    .dt-controls .left, .dt-controls .right {
        display:flex;
        align-items:center;
        gap:8px;
    }

    /* Make the export buttons small and tight */
    .dt-export-area .btn {
        margin-right: 6px;
        padding: 6px 10px;
    }

    /* Modal adjustments */
    .modal-header {
        position: relative;
    }
    .modal-header .btn-close {
        margin: 0;
    }
</style>
@endsection

@section('content')
<div class="card-header">
    <div class="row main-content">
        <div class="col-md-8 col-12">
            <h4 class="fw-bold text-sm"><span class="text-muted fw-light text-xs"></span>
                Logbook
            </h4>
        </div>
        <div class="col-xl-12 ">
            <div class="d-flex justify-content-between align-items-center">
                <!-- Tabs -->
                <div class="nav-align-top">
                    <ul class="nav nav-pills mb-3" role="tablist">
                        <li class="nav-item" style="font-size: small;">
                            <button type="button" class="nav-link active showSingle" target="1" role="tab"
                                data-bs-toggle="tab" data-bs-target="#navs-pills-justified-total"
                                aria-controls="navs-pills-justified-total" aria-selected="true" style="padding: 8px 9px;">
                                <i class="tf-icons ti ti-briefcase ti-xs me-1"></i>
                                Total
                            </button>
                        </li>
                        <li class="nav-item" style="font-size: small;">
                            <button type="button" class="nav-link showSingle" target="2" role="tab"
                                data-bs-toggle="tab" data-bs-target="#navs-pills-justified-pending"
                                aria-controls="navs-pills-justified-pending" aria-selected="false" style="padding: 8px 9px;">
                                <i class="tf-icons ti ti-clock ti-xs me-1"></i>
                                Pending
                            </button>
                        </li>
                        <li class="nav-item" style="font-size: small;">
                            <button type="button" class="nav-link showSingle" target="3" role="tab"
                                data-bs-toggle="tab" data-bs-target="#navs-pills-justified-diterima"
                                aria-controls="navs-pills-justified-diterima" aria-selected="false" style="padding: 8px 9px;">
                                <i class="tf-icons ti ti-clipboard-check ti-xs me-1"></i>
                                Diterima
                            </button>
                        </li>
                        <li class="nav-item" style="font-size: small;">
                            <button type="button" class="nav-link showSingle" target="4" role="tab"
                                data-bs-toggle="tab" data-bs-target="#navs-pills-justified-ditolak"
                                aria-controls="navs-pills-justified-ditolak" aria-selected="false" style="padding: 8px 9px;">
                                <i class="tf-icons ti ti-clipboard-x ti-xs me-1"></i>
                                Ditolak
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- Button Add Activity -->
                <div>
                    <button class="btn btn-warning waves-effect waves-light"
                        data-bs-toggle="modal"
                        data-bs-target="#modal-logbook"
                        @if($isDisabled) disabled @endif>
                        Add Activity
                    </button>
                </div>
            </div>

            <!-- Pesan jika tombol dinonaktifkan -->
            @if($isDisabled)
                <div class="alert alert-warning mt-2">
                    Anda belum memilih supervisor. Silahkan pilih supervisor pada menu profil Anda.
                </div>
            @endif
        </div>
    </div>

    <div class="card-body main-content">
        <div class="col-xl-12" style="max-width: 1650px">
            <div class="nav-align-top">
                <div class="tab-content mt-4">
                    @foreach (['total', 'pending', 'diterima', 'ditolak'] as $key => $type)
                    <div
                        class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                        id="navs-pills-justified-{{ $type }}"
                        role="tabpanel">
                        <!-- Kontrol custom untuk tabel: export buttons + length + search -->
                        <div class="dt-controls mb-2">
                            <div class="left">
                                <div class="dt-export-area"></div> <!-- Buttons akan dirender ke sini -->
                            </div>

                            <div class="right">
                                <div class="dt-length-area"></div> <!-- Show entries -->
                                <div class="dt-search-area"></div>  <!-- Search -->
                            </div>
                        </div>

                        <div class="card-datatable table-responsive">
                            <table class="table tab1c" id="{{ $type }}">
                                <thead>
                                    <tr>
                                        <th style="width: 30px;">No</th>
                                        <th style="max-width: 130px;">Judul Aktivitas</th>
                                        <th style="max-width: 200px;">Deskripsi</th>
                                        <th style="">Dibuat</th>
                                        <th style="">Diperbarui</th>
                                        <th style="">File</th>
                                        <th style="">Aksi</th>
                                        <th >Status</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- modal  --}}
<div class="card-body">
    <div class="modal fade main-content" id="modal-logbook" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title mx-auto" id="modal-title">Tambah Aktifitas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form class="default-form" method="POST" enctype="multipart/form-data" action="{{ url('logbook/store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col mb-2 form-input">
                                <label for="nama" class="form-label">Judul Tugas (Belum Dikerjakan)</label>
                                <select id="nama" name="nama" class="form-select" required>
                                    <option value="" disabled selected>Pilih Tugas</option>
                                    @foreach($tugasBelumDikerjakan as $tugas)
                                        <option value="{{ $tugas->judul }}">{{ $tugas->judul }}</option>
                                    @endforeach
                                    <option value="Other">Other</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col mb-2 form-input">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" placeholder="Analisis"></textarea>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col mb-2 form-input">
                                <label for="file" class="form-label">Masukan File (bisa lebih dari satu)</label>
                                <input class="form-control" name="picture[]" type="file" id="picture" multiple>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col mb-2 form-input">
                                <label for="timestamp" class="form-label" id="timestamp-label">Waktu Sekarang (...)</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" data-bs-toggle="first" id="modal-button" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page_script')
<script src="{{url('assets/vendor/libs/jquery-repeater/jquery-repeater.js')}}"></script>
<script src="{{url('assets/js/forms-extras.js')}}"></script>
<!-- DataTables Buttons -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css" />
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<script>
    // Set timestamp label in modal to current date and time (browser time, 24 jam)
    function setTimestampNow() {
        const now = new Date();
        const pad = n => n.toString().padStart(2, '0');
        const formatted = `${pad(now.getDate())}-${pad(now.getMonth()+1)}-${now.getFullYear()} ${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
        $('#timestamp-label').text('Waktu Sekarang (' + formatted + ')');
    }

    $('#modal-logbook').on('show.bs.modal', function() {
        setTimestampNow();
    });

    // Helper: ambil text dari status (row.status bisa plain text atau HTML)
    function extractStatusText(statusField) {
        if (!statusField) return '';
        var s = statusField.toString();
        if (s.indexOf('<') !== -1 && s.indexOf('>') !== -1) {
            try {
                return $('<div>').html(s).text().trim().toLowerCase();
            } catch (err) {
                return s.replace(/<\/?[^>]+(>|$)/g, "").trim().toLowerCase();
            }
        }
        return s.trim().toLowerCase();
    }

    /**
     * Validasi: pastikan semua baris (pada dataset yang sedang dipakai/search applied)
     * memiliki kolom status === 'disetujui' (case-insensitive).
     * dt = DataTable instance
     */
    function allStatusesApproved(dt) {
        var data = dt.rows({ search: 'applied' }).data();
        if (!data || data.length === 0) return false;
        for (var i = 0; i < data.length; i++) {
            var row = data[i];
            var statusText = extractStatusText(row.status || '');
            if (statusText !== 'disetujui') {
                return false;
            }
        }
        return true;
    }

    /**
     * Tampilkan toast sederhana menggunakan SweetAlert2
     */
    function showToastWarning(message) {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'warning',
            title: message,
            showConfirmButton: false,
            timer: 2500
        });
    }

    $('.table').each(function() {
        let idElement = $(this).attr('id');
        let url = "{{ url('logbook/show/')}}?type=" + idElement;

        var dt = $(this).DataTable({
            ajax: url,
            serverSide: false,
            processing: true,
            deferRender: true,
            type: 'GET',
            destroy: true,
            dom: "B<'clear'>lfrtip",
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: 'Excel',
                    className: 'btn btn-sm dt-export-btn dt-btn-excel btn-theme-blue',
                    titleAttr: 'Export Excel',
                    exportOptions: {
                        columns: [0,1,2,3,4] // hanya NO, Judul, Deskripsi, Dibuat, Diperbarui
                    },
                    action: function (e, dtInstance, node, config) {
                        if (allStatusesApproved(dtInstance)) {
                            $.fn.dataTable.ext.buttons.excelHtml5.action.call(this, e, dtInstance, node, config);
                        } else {
                            showToastWarning('Semua status harus "Disetujui" sebelum mengekspor Excel.');
                        }
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: 'PDF',
                    className: 'btn btn-sm dt-export-btn dt-btn-pdf btn-theme-blue',
                    titleAttr: 'Export PDF',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    exportOptions: {
                        columns: [0,1,2,3,4] // hanya kolom tsb
                    },
                    action: function (e, dtInstance, node, config) {
                        if (allStatusesApproved(dtInstance)) {
                            $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dtInstance, node, config);
                        } else {
                            showToastWarning('Semua status harus "Disetujui" sebelum mengekspor PDF.');
                        }
                    }
                },
                {
                    extend: 'print',
                    text: 'Print',
                    className: 'btn btn-sm dt-export-btn dt-btn-print btn-theme-blue',
                    titleAttr: 'Print',
                    exportOptions: {
                        columns: [0,1,2,3,4] // hanya kolom tsb
                    },
                    action: function (e, dtInstance, node, config) {
                        if (allStatusesApproved(dtInstance)) {
                            $.fn.dataTable.ext.buttons.print.action.call(this, e, dtInstance, node, config);
                        } else {
                            showToastWarning('Semua status harus "Disetujui" sebelum mencetak.');
                        }
                    }
                }
            ],
            columns: [
                { data: "DT_RowIndex" },
                { data: "nama", name: "nama" },
                { data: "deskripsi", name: "deskripsi" },
                { data: "created_at", name: "created_at" },
                { data: "updated_at", name: "updated_at" },
                { data: "picture", name: "picture" },
                { data: "action", name: "action" },
                { data: "status", name: "status" }
            ],
            initComplete: function(settings, json) {
                var api = this.api();

                // Pindahkan tombol export ke container .dt-export-area (yang kita buat di HTML)
                var btns = $(api.buttons().container());
                var containerParent = $("#" + idElement).closest('.tab-pane').find('.dt-controls .left .dt-export-area');
                if (containerParent.length) {
                    containerParent.html('');
                    containerParent.append(btns);
                } else {
                    $(btns).prependTo($("#" + idElement).closest('.tab-pane'));
                }

                // Pindahkan length select ke area dt-length-area
                var lengthElem = $("#" + idElement + "_length");
                var lengthArea = $("#" + idElement).closest('.tab-pane').find('.dt-controls .right .dt-length-area');
                if (lengthArea.length && lengthElem.length) {
                    lengthArea.html('');
                    lengthArea.append(lengthElem);
                }

                // Pindahkan filter (search) ke area dt-search-area
                var filterElem = $("#" + idElement + "_filter");
                var searchArea = $("#" + idElement).closest('.tab-pane').find('.dt-controls .right .dt-search-area');
                if (searchArea.length && filterElem.length) {
                    searchArea.html('');
                    searchArea.append(filterElem);
                }

                // Styling kecil agar tombol rapi
                containerParent.find('button').addClass('btn-theme-blue');
            }
        });

        // reload data saat tab di-switch
        $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
            var targetId = $(e.target).data('bs-target');
            if (!targetId) return;
            targetId = targetId.replace('#navs-pills-justified-', '');
            if (targetId === idElement) {
                dt.ajax.reload(null, false);
            }
        });
    });

    // Edit function for action column (tetap kode lama)
    function edit(e) {
        let id = e.attr('data-id');
        let action = `{{ url('logbook/update') }}/${id}`;
        var url = `{{ url('logbook/edit') }}/${id}`;

        $.ajax({
            type: 'GET',
            url: url,
            success: function(response) {
                $("#modal-title").html("Edit Aktifitas");
                $("#modal-button").html("Update Data");
                $('#modal-logbook form').attr('action', action);
                $('#nama').val(response.nama);
                $('#deskripsi').val(response.deskripsi);
                $('#modal-logbook').modal('show');
            }
        });
    }

    $("#modal-logbook").on("hide.bs.modal", function() {
        $("#modal-title").html("Tambah Akifitas");
        $("#modal-button").html("Simpan")
        $('#modal-logbook form')[0].reset();
        $('#modal-logbook form #role').val('').trigger('change');
        $('#modal-logbook form').attr('action', "{{ url('logbook/store') }}");
        $('.invalid-feedback').removeClass('d-block');
        $('.form-control').removeClass('is-invalid');
    });
</script>

<script src="{{url('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
<script src="{{url('assets/js/extended-ui-sweetalert2.js')}}"></script>
@endsection
