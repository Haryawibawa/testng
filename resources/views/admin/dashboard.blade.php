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
    <div class="col-md-6 col-12 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Mahasiswa Magang</h5>
            </div>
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
    @can('only.mahasiswa')
    <div class="col-md-6 col-12 mb-4">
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
                      
                  </div>
                </div>
        </div>
    </div>
    @endcan
    
    <!-- Chart -->
    <div class="col-md-6 col-12 mb-4">
        <div class="card h-100">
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
            url: "/pie",
            method: "GET",
            dataType: "json",
            success: function (response) {
                const labels = [];
                const data = [];

                const statusMapping = { 1: "Aktif", 0: "Non-Aktif" };
                const colors = { "Aktif": "#33a100", "Non-Aktif": "#FF9F43" };

                // Urutkan: Aktif dulu, lalu Non-Aktif
                response.sort((a, b) => b.status - a.status);

                const total = response.reduce((sum, item) => sum + item.total, 0);

                response.forEach(item => {
                    const statusLabel = statusMapping[item.status] || "Tidak Diketahui";
                    const pct = ((item.total / total) * 100).toFixed(2);
                    labels.push(`${statusLabel} (${pct}%)`);
                    data.push(item.total);
                });

                // Ambil total "Aktif"
                const aktif = response.find(i => i.status === 1);
                const aktifTotal = aktif ? aktif.total : 0;

                // Hitung sudut tengah "Aktif"
                const aktifAngle = (aktifTotal / total) * 2 * Math.PI;

                // Putar grafik agar tengah irisan "Aktif" ada di kiri (jam 9)
                const rotation = Math.PI - (aktifAngle / 2);

                const ctx = document.getElementById("rekapChart").getContext("2d");
                new Chart(ctx, {
                    type: "pie",
                    data: {
                        labels: labels,
                        datasets: [{
                            data: data,
                            backgroundColor: labels.map(label => {
                                const key = label.split(" (")[0];
                                return colors[key] || "#CCCCCC";
                            })
                        }]
                    },
                    options: {
                        responsive: true,
                        rotation: rotation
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
            url: "/chart",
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

</script>

@endsection