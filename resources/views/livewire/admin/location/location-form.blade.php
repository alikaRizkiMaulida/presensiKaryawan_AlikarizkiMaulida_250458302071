<div>
    <div class="rounded-4 shadow-lg p-4 mb-4 text-white"
        style="background: radial-gradient(circle at top right, #00b4d8, #1d3557);">
        <h3 class="fw-bold mb-1">
            {{ $locationId ? '✏️ Edit Lokasi Presensi' : '➕ Tambah Lokasi Presensi' }}
        </h3>
        <small class="opacity-75">
            Tentukan titik pusat & radius geofence absensi karyawan
        </small>
    </div>

    <form wire:submit.prevent="save">
        <div class="row g-4">

            <!-- FORM PANEL -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body">

                        <h5 class="fw-semibold mb-3">📋 Informasi Lokasi</h5>

                        <div class="mb-3">
                            <label class="form-label small text-muted">
                                Nama Lokasi
                            </label>
                            <input type="text" class="form-control rounded-pill px-3" wire:model="nama_lokasi"
                                placeholder="Contoh: Kantor Pusat">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-muted">
                                Radius Geofence
                            </label>

                            <input type="range" class="form-range" min="20" max="500" step="10"
                                wire:model.live="radius">

                            <div class="d-flex justify-content-between">
                                <small class="text-muted">20 m</small>
                                <strong class="text-success">
                                    {{ $radius }} m
                                </strong>
                                <small class="text-muted">500 m</small>
                            </div>
                        </div>


                        <hr>

                        <div class="mb-3">
                            <label class="form-label small text-muted">
                                Status Lokasi
                            </label>

                            <div class="d-flex align-items-center justify-content-between bg-light rounded-3 px-3 py-2">

                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-semibold">
                                        {{ $is_active ? '🟢 Aktif' : '⚪ Nonaktif' }}
                                    </span>
                                    <small class="text-muted">
                                        {{ $is_active ? 'Digunakan untuk presensi' : 'Tidak digunakan' }}
                                    </small>
                                </div>

                                <div class="form-check form-switch m-0">
                                    <input type="hidden" wire:model="is_active" value="0">

                                    <input class="form-check-input" type="checkbox" role="switch"
                                        wire:model.defer="is_active" value="1">
                                </div>

                            </div>
                        </div>


                        <hr>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small text-muted">
                                    Latitude
                                </label>
                                <input type="text" class="form-control form-control-sm bg-light" wire:model="latitude">
                            </div>

                            <div class="col-6">
                                <label class="form-label small text-muted">
                                    Longitude
                                </label>
                                <input type="text" class="form-control form-control-sm bg-light" wire:model="longitude">
                            </div>
                        </div>

                        <small class="text-muted d-block mt-3">
                            📌 Geser marker atau klik peta untuk menentukan lokasi
                        </small>

                        <button class="btn btn-success w-100 mt-4 rounded-pill fw-semibold">
                            💾 Simpan Lokasi
                        </button>

                    </div>
                </div>
            </div>

            <!-- MAP PANEL -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white fw-semibold">
                        🗺️ Peta Lokasi Presensi
                    </div>

                    <div class="card-body p-0">
                        <div wire:ignore>
                            <div id="map" style="height: 420px; border-radius: 0 0 1rem 1rem;"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>


    <script>
        document.addEventListener('livewire:initialized', () => {

        let lat = @this.latitude;
        let lng = @this.longitude;
        let radius = @this.radius ?? 100;

        const map = L.map('map').setView([lat, lng], 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
        }).addTo(map);

        const marker = L.marker([lat, lng], {
            draggable: true
        }).addTo(map);

        const circle = L.circle([lat, lng], {
            radius: radius,
            color: '#198754',
            fillColor: '#198754',
            fillOpacity: 0.15
        }).addTo(map);

        function updatePosition(pos) {
            lat = pos.lat;
            lng = pos.lng;

            marker.setLatLng(pos);
            circle.setLatLng(pos);

            @this.set('latitude', lat);
            @this.set('longitude', lng);
        }

        marker.on('dragend', () => {
            updatePosition(marker.getLatLng());
        });

        map.on('click', (e) => {
            updatePosition(e.latlng);
        });

        // 🔥 update radius realtime
        Livewire.hook('message.processed', () => {
            circle.setRadius(@this.radius || 0);
        });

    });
    </script>

</div>