<div>
    <div class="container py-4">

        <div class="card shadow-sm mb-4">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h5 class="mb-1">Dashboard Presensi Admin</h5>
                    <small class="text-muted">
                        Monitoring presensi karyawan per hari
                    </small>
                </div>
                <div class="text-end">
                    <strong>{{ now()->timezone('Asia/Jakarta')->translatedFormat('d F Y') }}</strong>
                </div>
            </div>
        </div>

        {{-- RINGKASAN --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="card shadow-sm text-center">
                    <div class="card-body">
                        <h6>Total Karyawan</h6>
                        <h3>{{ $totalKaryawan }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="card shadow-sm text-center border-success">
                    <div class="card-body">
                        <h6>Hadir</h6>
                        <h3 class="text-success">{{ $hadir }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="card shadow-sm text-center border-danger">
                    <div class="card-body">
                        <h6>Tidak Hadir</h6>
                        <h3 class="text-danger">{{ $tidakHadir }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="card shadow-sm text-center border-warning">
                    <div class="card-body">
                        <h6>Belum Absen</h6>
                        <h3 class="text-warning">{{ $belumAbsen }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body d-flex gap-2 flex-wrap">

                <select wire:model="modeCetak" class="form-select w-auto">
                    <option value="harian">Cetak Harian</option>
                    <option value="mingguan">Cetak Mingguan</option>
                    <option value="bulanan">Cetak Bulanan</option>
                </select>

                <a href="{{ route('presensi-cetak', [
                'mode' => $modeCetak,
                'tanggal' => $tanggal
            ]) }}" target="_blank" class="btn btn-primary">
                    🖨️ Cetak
                </a>

            </div>
        </div>


        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <label class="form-label fw-semibold">Filter Tanggal</label>
                <input type="date" wire:model.live="tanggal" class="form-control">
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Daftar Presensi</h5>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr style="text-align: center">
                                <th width:5px>No</th>
                                <th>Nama</th>
                                <th>Status</th>
                                <th>Masuk</th>
                                <th>Pulang</th>
                                <th colspan="2">Foto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($presensis as $item)
                            <tr style="text-align: center">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->user->name }}</td>

                                <td>
                                    @if($item->permission === 'hadir')
                                    <span class="badge bg-success">Hadir</span>
                                    @else
                                    <span class="badge bg-danger">Tidak Hadir</span>
                                    @endif
                                </td>

                                <td>{{ $item->jam_masuk ?? '-' }}</td>
                                <td>{{ $item->jam_keluar ?? '-' }}</td>



                                <td colspan="2">
                                    @if($item->photo_masuk && $item->photo_keluar)
                                    <a href="{{ asset('storage/'.$item->photo_masuk) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        Lihat foto masuk
                                    </a>
                                    <a href="{{ asset('storage/'.$item->photo_keluar) }}" target="_blank"
                                        class="btn btn-sm btn-outline-success">
                                        Lihat Foto pulang
                                    </a>
                                    @else
                                    -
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