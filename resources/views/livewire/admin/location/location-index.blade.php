<div class="container-fluid">

    <!-- SYSTEM BAR -->
    <div class="rounded-4 shadow-lg p-4 mb-4 text-white"
        style="background: radial-gradient(circle at top right, #00b4d8, #1d3557);">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h2 class="fw-bold mb-1">📍 Location Command Center</h2>
                <small class="opacity-75">
                    Kontrol lokasi presensi & geofence karyawan
                </small>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success px-3 py-2 rounded-pill">
                    🟢 Online
                </span>

                <a href="{{ route('LocationForm') }}" wire:navigate class="btn btn-light fw-semibold rounded-pill px-4">
                    ➕ Tambah Lokasi
                </a>
            </div>

        </div>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Total Lokasi</small>
                        <h3 class="fw-bold mb-0">{{ $totalLocations }}</h3>
                    </div>
                    <div class="fs-1 text-primary">📍</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Lokasi Aktif</small>
                        <h3 class="fw-bold mb-0">
                            {{ $activeLocations}}
                        </h3>
                    </div>
                    <div class="fs-1 text-success">🟢</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Lokasi Nonaktif</small>
                        <h3 class="fw-bold mb-0">
                            {{ $inactiveLocations}}
                        </h3>
                    </div>
                    <div class="fs-1 text-secondary">⚪</div>
                </div>
            </div>
        </div>

    </div>


    <!-- CONTROL PANEL -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">

                <div class="col-md-6">
                    <label class="form-label small text-muted">
                        🔍 Cari Lokasi
                    </label>
                    <input type="text" class="form-control rounded-pill px-4" placeholder="Nama lokasi atau kantor…"
                        wire:model.live="search">
                </div>

                <div class="col-md-6 text-end">
                    <small class="text-muted">
                        Terakhir diperbarui
                    </small>
                    <div class="fw-semibold">
                        {{ now()->format('d M Y, H:i') }}
                    </div>
                </div>

            </div>
        </div>
    </div>


    <!-- DATA TABLE -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white fw-semibold fs-5">
            📋 Daftar Lokasi Presensi
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-center">
                    <tr>
                        <th>Lokasi</th>
                        <th>Radius</th>
                        <th>Status</th>
                        <th width="200">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($locations as $loc)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $loc->nama_lokasi }}</div>
                            <small class="text-muted">
                                Geofence presensi karyawan
                            </small>
                        </td>

                        <td class="text-center">
                            <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill">
                                {{ $loc->radius }} m
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="badge rounded-pill
                            {{ $loc->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $loc->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>

                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('locationEdit', $loc->id) }}"
                                    class="btn btn-outline-warning rounded-pill" wire:navigate>
                                    ✏️ Edit
                                </a>

                                <button wire:click="confirmDelete({{ $loc->id }})"
                                    class="btn btn-outline-danger rounded-pill">
                                    🗑 Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            🚫 <br>
                            <strong>Belum ada lokasi</strong><br>
                            Silakan tambahkan lokasi presensi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-3">
                {{ $locations->links() }}
            </div>
        </div>
    </div>


</div>
