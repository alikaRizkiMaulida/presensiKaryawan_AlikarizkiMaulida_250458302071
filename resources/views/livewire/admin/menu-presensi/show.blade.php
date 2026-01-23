<div>
    <div class="container py-4">

        <div class="card border-0 shadow-sm mb-4"
            style="background: linear-gradient(135deg, #1e3c72, #2a5298); color: white;">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h3 class="fw-bold mb-1">Dashboard Presensi Admin</h3>
                    <small class="opacity-75">
                        Monitoring kehadiran karyawan secara real-time
                    </small>
                </div>
                <div class="text-end">
                    <div class="fw-semibold">
                        {{ now()->timezone('Asia/Jakarta')->translatedFormat('l') }}
                    </div>
                    <div class="small opacity-75">
                        {{ now()->timezone('Asia/Jakarta')->translatedFormat('d F Y') }}
                    </div>
                </div>
            </div>
        </div>



        {{-- RINGKASAN --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center">
                        <small class="text-muted">Total Karyawan</small>
                        <h2 class="fw-bold mt-2">{{ $totalKaryawan }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="card shadow-sm h-100 border-start border-4 border-success">
                    <div class="card-body text-center">
                        <small class="text-success">Hadir</small>
                        <h2 class="fw-bold text-success mt-2">{{ $hadir }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="card shadow-sm h-100 border-start border-4 border-warning">
                    <div class="card-body text-center">
                        <small class="text-warning">Belum Absen</small>
                        <h2 class="fw-bold text-warning mt-2">{{ $belumAbsen }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="card shadow-sm h-100 border-start border-4 border-danger">
                    <div class="card-body text-center">
                        <small class="text-danger">Tidak Hadir</small>
                        <h2 class="fw-bold text-danger mt-2">{{ $tidakHadir }}</h2>
                    </div>
                </div>
            </div>
        </div>
        {{-- AKHIR RINGKASAN --}}


        <div class="card shadow-sm mb-4 border-start border-4 border-primary">
            <div class="card-body">
                <h6 class="fw-bold mb-3">🖨️ Cetak Laporan Presensi</h6>

                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small">Mode</label>
                        <select wire:model.live="modeCetak" class="form-select">
                            <option value="harian">Harian</option>
                            <option value="mingguan">Mingguan</option>
                            <option value="bulanan">Bulanan</option>
                            <option value="custom">Custom</option>
                        </select>
                    </div>

                    @if($modeCetak !== 'custom')
                    <div class="col-md-3">
                        <label class="form-label small">Tanggal</label>
                        <input type="date" wire:model.live="tanggal" class="form-control">
                    </div>
                    @endif

                    @if($modeCetak === 'custom')
                    <div class="col-md-3">
                        <label class="form-label small">Dari</label>
                        <input type="date" wire:model.live="tanggalMulai" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Sampai</label>
                        <input type="date" wire:model.live="tanggalSelesai" class="form-control">
                    </div>
                    @endif

                    <div class="col-md-3 text-end">
                        <a href="{{ route('presensi-cetak', [
                    'mode' => $modeCetak,
                    'tanggal' => $tanggal,
                    'tanggal_mulai' => $tanggalMulai,
                    'tanggal_selesai' => $tanggalSelesai,
                ]) }}" target="_blank" class="btn btn-primary px-4 py-2">
                            🖨️ Cetak Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>



        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0 fw-bold">Daftar Presensi</h5>
                    <span class="badge bg-light text-dark">
                        {{ $presensis->count() }} data
                    </span>
                </div>


                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-light text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama</th>

                                <th>Status</th>
                                <th>Masuk</th>
                                <th>Pulang</th>
                                <th>Foto</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($presensis as $item)
                            <tr style="text-align: center">
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $item->user->name }}</td>

                                <td>
                                    <span
                                        class="badge px-3 py-2 {{ $item->permission === 'hadir' ? 'bg-success' : 'bg-danger' }}">
                                        {{ ucfirst(str_replace('_',' ',$item->permission)) }}
                                    </span>

                                </td>

                                <td>{{ $item->jam_masuk
                                    ? \Carbon\Carbon::parse($item->jam_masuk)->format('H:i')
                                    : '-'
                                    }}</td>
                                <td>{{ $item->jam_keluar
                                    ? \Carbon\Carbon::parse($item->jam_keluar)->format('H:i')
                                    : '-'
                                    }}</td>



                                <td>
                                    @if($item->photo_masuk || $item->photo_keluar)
                                    <div class="d-flex gap-1 justify-content-center">
                                        @if($item->photo_masuk)
                                        <a href="{{ asset('storage/'.$item->photo_masuk) }}" target="_blank"
                                            class="btn btn-sm btn-outline-primary">
                                            Masuk
                                        </a>
                                        @endif

                                        @if($item->photo_keluar)
                                        <a href="{{ asset('storage/'.$item->photo_keluar) }}" target="_blank"
                                            class="btn btn-sm btn-outline-success">
                                            Pulang
                                        </a>
                                        @endif
                                    </div>
                                    @else
                                    <span class="text-muted">-</span>
                                    @endif
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Tidak ada data presensi
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>