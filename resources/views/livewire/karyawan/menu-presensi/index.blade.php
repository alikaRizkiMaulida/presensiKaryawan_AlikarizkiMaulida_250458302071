<div>
    <div class="container py-4">
        <div class="card mb-4 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h5 class="mb-1">Halo, {{ Auth::user()->name }} 👋</h5>
                    <small class="text-muted">
                        Selamat bekerja, semoga harimu produktif
                    </small>
                </div>
                <div class="text-end" wire:poll.1000ms="updateTime">
                    <h4 class="mb-0" id="clock">{{ $now->setTimezone('Asia/Jakarta')->format('H:i:s') }} WIB</h4>
                    <small class="text-muted">{{ $now->setTimezone('Asia/Jakarta')->format('d M Y') }}</small>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="mb-3">Presensi Hari Ini</h5>

                {{-- PILIH HADIR --}}
                <div class="row g-3 mt-2">
                    <div class="col-6">
                        <label class="card p-3 text-center cursor-pointer
            {{ $permission === 'hadir' ? 'border-primary' : '' }}">
                            <input type="radio" class="form-check-input d-none" wire:model.live="permission"
                                value="hadir">
                            <div class="fw-semibold">✅ Hadir</div>
                        </label>
                    </div>

                    <div class="col-6">
                        <label class="card p-3 text-center cursor-pointer
            {{ $permission === 'tidak_hadir' ? 'border-danger' : '' }}">
                            <input type="radio" class="form-check-input d-none" wire:model.live="permission"
                                value="tidak_hadir">
                            <div class="fw-semibold">❌ Tidak Hadir</div>
                        </label>
                    </div>
                </div>



                @if($permission === 'tidak_hadir')
                <div class="alert alert-info">
                    Kamu memilih tidak hadir hari ini.
                </div>

                <a href="{{ route('pengajuanIzin') }}" wire:navigate class="btn btn-primary w-100">
                    Ajukan Izin
                </a>
                @endif



                @if($permission === 'hadir')
                <button class="btn btn-outline-primary w-100 mb-2" onclick="getLocation()">
                    📍 Aktifkan Lokasi
                </button>

                <small class="text-muted d-block text-center mb-3">
                    Lokasi digunakan untuk memastikan kamu berada di area kantor
                </small>

                @if($distance !== null)
                <div class="alert alert-light border d-flex justify-content-between align-items-center">
                    <span>📏 Jarak ke kantor</span>
                    <strong>{{ round($distance) }} m</strong>
                </div>
                @endif


                @if($allowed)

                {{-- ABSEN MASUK --}}
                @if(!$absen_masuk)
                <div class="card border mb-3">
                    <div class="card-body">
                        <label class="form-label fw-semibold">📸 Foto Masuk</label>
                        <input type="file" wire:model="photo_masuk" class="form-control">
                    </div>
                </div>

                <button wire:click="absenMasuk" class="btn btn-success w-100">
                    Absen Masuk
                </button>
                @endif

                {{-- ABSEN KELUAR --}}
                @if($absen_masuk && !$absen_keluar)
                <div class="card border mb-3">
                    <div class="card-body">
                        <label class="form-label fw-semibold">📸 Foto Keluar</label>
                        <input type="file" wire:model="photo_keluar" class="form-control">
                    </div>
                </div>

                <button wire:click="absenKeluar" class="btn btn-warning w-100">
                    Absen Pulang
                </button>
                @endif

                {{-- SELESAI --}}
                @if($absen_keluar)
                <div class="alert alert-success mt-3 text-center">
                    Presensi hari ini sudah selesai ✅
                </div>
                @endif

                @elseif($distance !== null)
                <div class="alert alert-danger text-center">
                    Kamu berada di luar area presensi
                </div>
                @endif
                @endif

            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Riwayat Presensi Terakhir</h5>
                <hr class="my-4">

                @forelse($riwayat as $item)
                <div class="d-flex justify-content-between py-2">
                    <div>
                        <div class="fw-semibold py-2">{{
                            $item->created_at->timezone('Asia/Jakarta')->translatedFormat('d F
                            Y') }}</div>
                        <small class="text-muted py-2">
                            Masuk: {{ $item->jam_masuk }}
                            |
                            Pulang: {{ $item->jam_keluar }}
                        </small>

                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-success rounded-pill">Hadir</span>
                    </div>

                </div>
                @empty
                <div class="text-center text-muted py-4">
                    📭 Belum ada riwayat presensi
                </div>
                <hr class="my-4">

                @endforelse
            </div>
        </div>

    </div>


</div>



{{-- script getlocation --}}
<script>
    function getLocation() {
    if (!navigator.geolocation) {
        alert('Browser tidak mendukung GPS');
        return;
    }

    navigator.geolocation.getCurrentPosition(
        (pos) => {
            @this.set('userLat', pos.coords.latitude);
            @this.set('userLng', pos.coords.longitude);
        },
        () => {
            alert('Aktifkan GPS terlebih dahulu');
        }
    );
}
</script>