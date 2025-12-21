<div>
    <h1 class="mb-3">Selamat Datang, {{ auth()->user()->name }}</h1>
    <div class="d-flex justify-content-center">
        <div class="embed-map-fixed">
            <div class="embed-map-container"><iframe class="embed-map-frame" frameborder="0" scrolling="no"
                    marginheight="0" marginwidth="0"
                    src="https://maps.google.com/maps?width=500&height=250&hl=en&q=politeknik%20idn%20bogor&t=h&z=18&ie=UTF8&iwloc=B&output=embed"></iframe><a
                    href="https://sprunkiretake.net"
                    style="font-size:2px!important;color:gray!important;position:absolute;bottom:0;left:0;z-index:1;max-height:1px;overflow:hidden">sprunki
                    retake</a></div>
            <style>
                .embed-map-fixed {
                    position: relative;
                    text-align: right;
                    width: 800px;
                    height: 300px;
                }

                .embed-map-container {
                    overflow: hidden;
                    background: none !important;
                    width: 800px;
                    height: 300px;
                }

                .embed-map-frame {
                    width: 800px !important;
                    height: 300px !important;
                }
            </style>
        </div>
    </div>
    <div class="row quick-action-toolbar mt-5">
        <div class="col-md-12 grid-margin">
            <div class="card">
                <div class="card-header d-block d-md-flex">
                    <h5 class="mb-0">Radius Absen Saat ini</h5>
                </div>
                <div class="d-md-flex row m-0 quick-action-btns" role="group" aria-label="Quick action buttons">
                    <div class="col-sm-6 col-md-3 col-lg-4 p-3 text-center btn-wrapper">
                        <p><strong>Radius:</strong> {{ $location->radius ?? 'N/A' }} m</p>
                    </div>
                    <div class="col-sm-6 col-md-3 col-lg-4 p-3 text-center btn-wrapper">
                        <p><strong>Latitude:</strong> {{ $location->latitude ?? 'N/A' }}</p>
                    </div>
                    <div class="col-sm-6 col-md-3 col-lg-4 p-3 text-center btn-wrapper">
                        <p><strong>Longitude:</strong> {{ $location->longitude ?? 'N/A' }}</p>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-sm-flex align-items-baseline report-summary-header">
                                <h5 class="font-weight-semibold">Report Summary</h5>
                            </div>
                        </div>
                    </div>
                    <div class="row report-inner-cards-wrapper">
                        <div class=" col-md -6 col-xl report-inner-card">
                            <div class="inner-card-text">
                                <span class="report-title">Karyawan</span>
                                <h4>{{ $karyawan }}</h4>
                            </div>
                            <div class="inner-card-icon bg-success">
                                <i class="icon-user"></i>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl report-inner-card">
                            <div class="inner-card-text">
                                <span class="report-title">departmen</span>
                                <h4>{{$departemen}}</h4>
                            </div>
                            <div class="inner-card-icon bg-danger">
                                <i class="icon-briefcase"></i>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl report-inner-card">
                            <div class="inner-card-text">
                                <span class="report-title">presensi karyawan</span>
                                <h4>{{$presensi}}</h4>
                            </div>
                            <div class="inner-card-icon bg-warning">
                                <i class="icon-globe-alt"></i>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl report-inner-card">
                            <div class="inner-card-text">
                                <span class="report-title">izin karyawan</span>
                                <h4>{{ $izin }}</h4>
                            </div>
                            <div class="inner-card-icon bg-primary">
                                <i class="icon-diamond"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Bar chart</h4>
                <canvas id="barChart" style="height:230px"></canvas>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
    const canvas = document.getElementById('barChart');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');

    const stats = [
        {{ $karyawan ?? 0 }},
    ];

    console.log('Chart Data:', stats);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['karyawan', 'Laporan Selesai', 'Laporan Tertolak', 'Jumlah User'],
            datasets: [{
                label: 'Statistik Pengaduan',
                data: stats,
                backgroundColor: [
                    'rgba(23, 162, 184, 0.7)',
                    'rgba(40, 167, 69, 0.7)',
                    'rgba(220, 53, 69, 0.7)',
                    'rgba(255, 193, 7, 0.7)'
                ],
                borderColor: [
                    'rgba(23, 162, 184, 1)',
                    'rgba(40, 167, 69, 1)',
                    'rgba(220, 53, 69, 1)',
                    'rgba(255, 193, 7, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
    </script>
    @endpush

</div>