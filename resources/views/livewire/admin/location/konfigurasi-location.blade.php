{{-- <x-layouts.base> --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <div>
        <h4 class="mb-3">Konfigurasi Lokasi Presensi</h4>

        <form wire:submit.prevent="save">

            {{-- FORM --}}
            <div class="mb-3">
                <label>Radius (meter)</label>
                <input type="number" class="form-control" wire:model="radius">
            </div>

            <div class="row">
                <div class="col-md-6">
                    <label>Latitude</label>
                    <input type="text" class="form-control" wire:model="latitude" id="latitude">
                </div>

                <div class="col-md-6">
                    <label>Longitude</label>
                    <input type="text" class="form-control" wire:model="longitude" id="longitude">
                </div>
            </div>

            {{-- MAP --}}
            <div id="map" style="height: 300px;" class="mt-3"></div>

            <button class="btn btn-success mt-3" type="submit">Simpan Lokasi</button>
        </form>
        {{-- @if (session()->has('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
        @endif --}}

        {{-- SCRIPT --}}
        <script>
            document.addEventListener('livewire:initialized', () => {

            let lat = @this.latitude ?? -6.525355763916188;
            let lng = @this.longitude ?? 107.03824758644737;

            // Inisialisasi peta
            let map = L.map('map').setView([lat, lng], 16);

            // Tile dari OpenStreetMap
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
            }).addTo(map);

            // Marker
            let marker = L.marker([lat, lng], { draggable: true }).addTo(map);

            // Event saat marker digeser
            // Fungsi untuk update input + Livewire
    function updatePosition(position) {
        @this.set('latitude', position.lat);
        @this.set('longitude', position.lng);

        // Update input HTML
        document.getElementById('latitude').value = position.lat;
        document.getElementById('longitude').value = position.lng;
    }

            // Event saat marker digeser
    marker.on('dragend', function (e) {
        let pos = marker.getLatLng();
        updatePosition(pos);
    });

    // Event klik map
    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        updatePosition(e.latlng);
    });
        });
        </script>
        <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    </div>


    {{--
</x-layouts.base> --}}