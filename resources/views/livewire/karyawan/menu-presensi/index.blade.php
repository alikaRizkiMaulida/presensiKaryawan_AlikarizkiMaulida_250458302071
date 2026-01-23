<div>
    <div class="container py-4">

        {{-- HEADER --}}
        <div class="card mb-4 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h5 class="mb-1">Halo, {{ Auth::user()->name }} 👋</h5>
                    <small class="text-muted">Selamat bekerja, semoga harimu produktif</small>

                </div>

                <div class="text-end" wire:poll.1000ms="updateTime">
                    <h4 class="mb-0">{{ $now->setTimezone('Asia/Jakarta')->format('H:i:s') }} WIB</h4>
                    <small class="text-muted">
                        {{ $now->setTimezone('Asia/Jakarta')->format('d M Y') }}
                    </small>
                    <div class="alert alert-secondary small">
                        <div>User:</div>
                        <div>Lat: {{ $userLat }}</div>
                        <div>Lng: {{ $userLng }}</div>

                        @if ($lokasiValid)
                        <hr>
                        <div>Lokasi Valid:</div>
                        <div>{{ $lokasiValid->nama_lokasi }}</div>
                        <div>Lat: {{ $lokasiValid->latitude }}</div>
                        <div>Lng: {{ $lokasiValid->longitude }}</div>
                        <div>Radius: {{ $lokasiValid->radius }} m</div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
        {{-- END HEADER --}}


        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="mb-3">Presensi Hari Ini</h5>

                {{-- PILIH HADIR --}}
                <div class="d-grid gap-3 mt-3">

                    {{-- HADIR --}}
                    <button wire:click="$set('permission','hadir')" wire:loading.attr="disabled"
                        wire:target="$set('permission','hadir')" class="btn btn-lg d-flex align-items-center justify-content-center gap-2
        {{ $permission === 'hadir' ? 'btn-success' : 'btn-outline-success' }}">

                        <span wire:loading.remove wire:target="$set('permission','hadir')">
                            <i class="fa fa-check-circle"></i> Saya Hadir Hari Ini
                        </span>

                        <span wire:loading wire:target="$set('permission','hadir')">
                            <span class="spinner-border spinner-border-sm me-2"></span>
                            Memproses...
                        </span>
                    </button>

                    {{-- TIDAK HADIR --}}
                    <button wire:click="$set('permission','tidak_hadir')" wire:loading.attr="disabled"
                        wire:target="$set('permission','tidak_hadir')" class="btn btn-lg d-flex align-items-center justify-content-center gap-2
        {{ $permission === 'tidak_hadir' ? 'btn-danger' : 'btn-outline-danger' }}">

                        <span wire:loading.remove wire:target="$set('permission','tidak_hadir')">
                            <i class="fa fa-times-circle"></i> Saya Tidak Hadir
                        </span>

                        <span wire:loading wire:target="$set('permission','tidak_hadir')">
                            <span class="spinner-border spinner-border-sm me-2"></span>
                            Memproses...
                        </span>
                    </button>

                </div>


                @if($permission === 'tidak_hadir')
                <div class="alert alert-info mt-3">
                    Kamu memilih tidak hadir hari ini.
                </div>

                <a href="{{ route('pengajuanIzin') }}" wire:navigate class="btn btn-primary w-100">
                    Ajukan Izin
                </a>
                @endif



                @if ($permission === 'hadir')

                {{-- AKTIFKAN LOKASI --}}
                <button class="btn btn-outline-primary w-100 mt-3" onclick="getLocation()">
                    📍 Aktifkan Lokasi
                </button>

                <small class="text-muted d-block text-center my-2">
                    Lokasi digunakan untuk memastikan kamu berada di area kantor
                </small>

                @if ($locationName)
                <div class="alert alert-info text-center mt-2">
                    🏢 Lokasi terdekat:
                    <strong>{{ $locationName }}</strong>
                </div>
                @endif


                {{-- INFO JARAK --}}
                @if ($distance !== null)
                <div class="alert {{ $allowed ? 'alert-success' : 'alert-danger' }} text-center">
                    📏 Jarak ke lokasi: <strong>{{ $distance }} m</strong><br>
                    {{ $allowed ? '✅ Dalam radius presensi' : '❌ Di luar radius presensi' }}
                </div>
                @endif


                @if ($allowed && $userLat && $userLng)

                {{-- ABSEN MASUK --}}
                @if (!$absen_masuk)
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
                @if ($absen_masuk && !$absen_keluar)

                <button class="btn btn-outline-primary w-100 my-2" onclick="getLocation()">
                    📍 Update Lokasi Pulang
                </button>

                <div class="card border mb-3">
                    <div class="card-body">
                        <label class="form-label fw-semibold">📸 Foto Keluar</label>
                        <input type="file" wire:model="photo_keluar" class="form-control">
                    </div>
                </div>

                <button wire:click="absenKeluar" class="btn btn-warning w-100" @disabled(!$photo_keluar || !$userLat)>
                    Absen Pulang
                </button>
                @endif



                {{-- SELESAI --}}
                @if ($absen_keluar)
                <div class="alert alert-success mt-3 text-center">
                    Presensi hari ini sudah selesai ✅
                </div>
                @endif

                @elseif ($distance !== null)
                <div class="alert alert-danger text-center mt-3">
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
        function(pos) {
            const payload = {
                lat: pos.coords.latitude,
                lng: pos.coords.longitude
            };

            // Preferred: Livewire.emit if available, fallback to window.livewire.emit, otherwise dispatch DOM event
            if (typeof Livewire !== 'undefined' && typeof Livewire.emit === 'function') {
                Livewire.emit('setLocation', payload);
            } else if (window.livewire && typeof window.livewire.emit === 'function') {
                window.livewire.emit('setLocation', payload);
            } else {
                window.dispatchEvent(new CustomEvent('setLocation', { detail: payload }));
            }
        },
        function() {
            alert('Aktifkan GPS terlebih dahulu');
        },
        { enableHighAccuracy: true }
    );
}
</script>
