<div>
    <h1 class="mb-3">Selamat Datang, {{ auth()->user()->name }}</h1>

    {{-- MAP --}}
    <div class="d-flex justify-content-center mb-4">
        <div class="embed-map-fixed">
            <div class="embed-map-container">
                <iframe class="embed-map-frame" frameborder="0" scrolling="no"
                    src="https://maps.google.com/maps?width=500&height=250&hl=en&q=politeknik%20idn%20bogor&t=h&z=18&ie=UTF8&iwloc=B&output=embed">
                </iframe>
            </div>
        </div>
        <style>
            .embed-map-fixed {
                width: 800px;
                height: 300px;
            }

            .embed-map-container {
                width: 100%;
                height: 100%;
            }

            .embed-map-frame {
                width: 100%;
                height: 100%;
            }
        </style>
    </div>

    {{-- TABEL PENGAJUAN IZIN --}}
    <div class="card">
        <div class="card-header fw-bold">Riwayat Pengajuan Izin</div>

        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">#</th>
                        <th>Jenis Izin</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($permission as $izin)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $izin->jenis_izin }}</td>
                        <td>{{ $izin->created_at->format('d-m-Y') }}</td>

                        <td>
                            @if($izin->status == 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                            @elseif ($izin->status == 'success')
                            <span class="badge bg-success text-dark">Diterima</span>
                            @elseif ($izin->status == 'reject')
                            <span class="badge bg-danger text-dark">ditolak</span>
                            @else
                            <span class="badge bg-secondary text-dark">{{ $izin->status }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-3">
                            Belum ada pengajuan izin
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
