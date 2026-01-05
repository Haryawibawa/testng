@extends('template.boot')
@section('page_style')
<style>
.main-content {
    margin-left: 270px; /* atau sesuai lebar sidebar kamu */
    padding: 20px;
}
</style>
@endsection
@section('content')


<div class="row main-content">
    <!-- Pie Chart -->
    <div class="col-md-6 col-12 mb-4 mt-5">
        <div class="card h-100" >
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Mahasiswa Magang</h5>
            </div>
            <div class="card-body"> 
                <canvas id="rekapChart" style="max-height: 300px"></canvas>
                <div class="row">
                    <div class="col-12 d-flex justify-content-center mb-3 mt-4">
                        <div class="d-sm-flex d-block">
                            <div class="d-flex align-items-center lh-1 me-3 mb-3 mb-sm-0">
                                <span class="badge badge-dot me-1" style="background-color: #FF9F43"></span> Done
                            </div>
                            <div class="d-flex align-items-center lh-1 me-3 mb-3 mb-sm-0">
                                <span class="badge badge-dot me-1" style="background-color: #33a100"></span> Active
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-12 mb-4 mt-5">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Presensi</h5>
            </div>
            <div class="p-4">
                <div class="alert alert-warning alert-dismissible" role="alert">
                    Lakukan Check-In dan Check-Out pada jam 09.00 dan 18.00 WIB
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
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
                            <!-- Tanggal saat ini -->
                            <h4 class="mb-0" id="current-date"></h4>
                            <span>Tanggal</span>
                        </div>
                    </div>
                <form class="default-form" method="POST" action="{{ url('/presensi/store') }}">
                @csrf
                <div class="d-flex align-items-center justify-content-center">
                    @php
                        use Carbon\Carbon;
                        $today = Carbon::now('Asia/Jakarta')->toDateString();
                        $now = Carbon::now('Asia/Jakarta');
                        $batasCheckIn = Carbon::createFromTime(24, 0, 0, 'Asia/Jakarta'); // Batas jam check-in
                        $presensiHariIni = \App\Models\Presensi::where('nim', auth()->user()->nim)
                            ->whereDate('tgl', $today)
                            ->whereNotNull('jamkeluar')
                            ->first();
                        $presensi = \App\Models\Presensi::where('nim', auth()->user()->nim)
                            ->whereDate('tgl', $today)
                            ->whereNull('jamkeluar')
                            ->first();
                        $disableCheckIn = $now->greaterThan($batasCheckIn) && !$presensi; // Jika waktu sekarang lebih dari batas dan belum check-in
                    @endphp


                    @if ($presensiHariIni)
                        <!-- Tombol sudah disable jika check-in dan check-out sudah dilakukan hari ini -->
                        <button type="button" class="btn btn-secondary d-flex align-items-center me-3 waves-effect waves-light" disabled>
                            <span class="ti-xs me-1 ti ti-user-check me-1"></span>Sudah Check-In & Check-Out Hari Ini
                        </button>
                    @elseif ($presensi)
                        <!-- Tombol Check-out -->
                        <button type="submit" id="modal-button" class="btn btn-danger d-flex align-items-center me-3 waves-effect waves-light">
                            <span class="ti-xs me-1 ti ti-user-x me-1"></span>Check-Out
                        </button>
                    @else
                        <!-- Tombol Check-in -->
                        <button type="submit" id="modal-button" class="btn btn-primary d-flex align-items-center me-3 waves-effect waves-light" 
                            @if($disableCheckIn || $isDisabled) disabled @endif>
                            <span class="ti-xs me-1 ti ti-user-check me-1"></span>
                            @if($disableCheckIn) Check-In Ditutup @else Check-In @endif
                        </button>
                    @endif
                    
                </div>
              </form>
                </div>
            </div>

        </div>
    </div>
    <!-- Chart -->
    <div class="col-md-6 col-12 mb-4">
        <div class="card h-100" style="min-height: 420px;" >
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Mahasiswa Magang 6 bulan Terakhir </h5>
            </div>
            <div class="card-body">
                <canvas id="keluhanChart"></canvas>
            </div>
        </div>
    </div>   
</div>
@endsection
@section('page_script')
<script src="{{url('assets/vendor/libs/jquery-repeater/jquery-repeater.js')}}"></script>
<script src="{{url('assets/js/forms-extras.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script type="text/javascript" src="https://cdn.fusioncharts.com/fusioncharts/latest/fusioncharts.js"></script>
<script type="text/javascript" src="https://cdn.fusioncharts.com/fusioncharts/latest/themes/fusioncharts.theme.fusion.js"></script>
<script>

    $(document).ready(function () { 
        $.ajax({
            url: "/dashboard/pie", 
            method: "GET",
            dataType: "json",
            success: function (response) {
                let labels = [];
                let data = [];

                let statusMapping = {
                    0: "Non-Aktif",
                    1: "Aktif",
                };

                let colors = {
                    "Aktif": "#33a100",       // Hijau
                    "Non-Aktif": "#FF9F43",   // Oranye
                };

                let totalMahasiswa = response.reduce((sum, item) => sum + item.total, 0);

                response.forEach(item => {
                    let statusLabel = statusMapping[item.status] || "Tidak Diketahui";
                    let percentage = ((item.total / totalMahasiswa) * 100).toFixed(2); 
                    labels.push(`${statusLabel} (${percentage}%)`); 
                    data.push(item.total);
                });

                let ctx = document.getElementById("rekapChart").getContext("2d");
                new Chart(ctx, {
                    type: "pie",
                    data: {
                        labels: labels,
                        datasets: [{
                            data: data,
                            backgroundColor: labels.map(label => {
                                let key = label.split(" (")[0];
                                return colors[key] || "#CCCCCC";
                            })
                        }]
                    },
                    options: {
                        responsive: true
                    }
                });
            },
            error: function (xhr, status, error) {
                console.error("Error fetching data:", error);
            }
        });
    });

    $(document).ready(function () {
        $.ajax({
            url: "/dashboard/chart",
            method: "GET",
            dataType: "json",
            success: function (response) {
                let labels = [];
                let datasetAktif = [];
                let datasetNonAktif = [];

                let colors = {
                    "Aktif": "#33a100",       // Hijau
                    "Non-Aktif": "#FF9F43",   // Oranye
                };

                let statusMapping = {
                    0: "Non-Aktif",
                    1: "Aktif",
                };

                // Ambil bulan unik
                let uniqueMonths = [...new Set(response.map(item => item.bulan))];

                uniqueMonths.forEach(month => {
                    let aktif = response.find(item => item.bulan === month && item.status == 1);
                    let nonAktif = response.find(item => item.bulan === month && item.status == 0);

                    labels.push(month);
                    datasetAktif.push(aktif ? aktif.total : 0);
                    datasetNonAktif.push(nonAktif ? nonAktif.total : 0);
                });

                let ctx = document.getElementById("keluhanChart").getContext("2d");
                new Chart(ctx, {
                    type: "bar",
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: "Aktif",
                                data: datasetAktif,
                                backgroundColor: colors["Aktif"]
                            },
                            {
                                label: "Non-Aktif",
                                data: datasetNonAktif,
                                backgroundColor: colors["Non-Aktif"]
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            },
            error: function (xhr, status, error) {
                console.error("Error fetching data:", error);
            }
        });
    });

    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        const currentTime = `${hours}:${minutes}:${seconds}`;
        document.getElementById('work-time').textContent = currentTime;
    }

    function updateDate() {
        const now = new Date();
        const day = String(now.getDate()).padStart(2, '0');
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const year = now.getFullYear();
        const currentDate = `${day}-${month}-${year}`;
        document.getElementById('current-date').textContent = currentDate;
    }
    setInterval(updateClock, 1000);
    updateDate();
    
</script>

@endsection