{{-- <x-layouts.base> --}}
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Konfigurasi Lokasi</h4>
                <p class="card-description">lokasi absen</p>
                <div id="map" wire:ignore></div>
                <button class="btn btn-info mt-3 mb-5" type="button" onclick="getLocation()">
                    Ambil Lokasi Saya
                </button>

                <form class="forms-sample" wire:submit.prevent="save">
                    <div class="form-group">
                        <label>Latitude</label>
                        <input type="text" class="form-control" wire:model.live="latitude" name="lat" id="lat"
                            placeholder="masukan latitude">
                    </div>
                    <div class="form-group">
                        <label>longitude</label>
                        <input type="text" class="form-control" wire:model.live="longitude" name="lng" id="lng"
                            placeholder="longitude">
                    </div>
                    <div class="form-group">
                        <label>Radius (meter)</label>
                        <input type="number" class="form-control" wire:model.live="radius" name="radius" id="radius"
                            placeholder="Radius">
                        @error('radius')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary me-2">simpan lokasi</button>
                    <button class="btn btn-light">Cancel</button>
                </form>

                {{-- panggil initLeafletMap saat Livewire siap / navigation --}}
                <script>
                    // initial call setelah component load
                document.addEventListener('livewire:load', function () {
                    if (typeof initLeafletMap === 'function') {
                        initLeafletMap(@js($latitude), @js($longitude), @js($radius));
                    } else {
                        // kalau belum ada (rare), coba tunggu sebentar
                        setTimeout(() => {
                            if (typeof initLeafletMap === 'function') {
                                initLeafletMap(@js($latitude), @js($longitude), @js($radius));
                            }
                        }, 200);
                    }
                });

                // jika menggunakan turbolinks/navigation Livewire, pastikan inisialisasi saat navigated
                document.addEventListener('livewire:navigated', function () {
                    if (typeof initLeafletMap === 'function') {
                        initLeafletMap(@js($latitude), @js($longitude), @js($radius));
                    }
                });

                // optional: tangkap event notify untuk menampilkan alert
                window.addEventListener('notify', function(e) {
                    const payload = e.detail || {};
                    alert(payload.message || 'Done');
                });
                </script>
            </div>
        </div>
    </div>
    {{--
</x-layouts.base> --}}