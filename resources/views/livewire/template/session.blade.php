@session('success')
<script>
    Swal.fire({
            title: "Berhasil",
            text: "{{ session('success') }}",
            icon: "success"
        });
</script>
@endsession

@session('update')
<script>
    Swal.fire({
            title: "Berhasil",
            text: "{{ session('update') }}",
            icon: "success"
        });
</script>
@endsession

{{-- modal delete --}}
<script>
    document.addEventListener('livewire:init', () => {

        Livewire.on('show-delete-alert', () => {
            Swal.fire({
                title: "Apakah kamu yakin?",
                text: "Data ini tidak bisa dikembalikan!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, Hapus!"
            }).then((result) => {
                if (result.isConfirmed) {
                    // Beri tahu Livewire untuk menghapus
                    Livewire.dispatch('deleteConfirmed');
                    Swal.fire({
                    title: "Dihapus!",
                    text: "data berhasil dihapus",
                    icon: "success"
                    });
                }
            });
        });

    });
</script> 

{{-- @push('scripts')
<script>
    document.addEventListener('livewire:load', function () {

    if (!window.mapInitialized) {
        window.mapInitialized = true;

        window.map = L.map('map').setView(
            [{{ $lat ?? -6.2 }}, {{ $lng ?? 106.8 }}],
            17
        );

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
        }).addTo(window.map);

        window.marker = L.marker(
            [{{ $lat ?? -6.2 }}, {{ $lng ?? 106.8 }}],
            { draggable: true }
        ).addTo(window.map);

        window.circle = L.circle(
            [{{ $lat ?? -6.2 }}, {{ $lng ?? 106.8 }}],
            {
                radius: {{ $radius ?? 50 }},
                color: "blue",
                fillOpacity: 0.1
            }
        ).addTo(window.map);

        // ketika marker digeser
        window.marker.on('moveend', function(e) {
            let lat = e.target.getLatLng().lat;
            let lng = e.target.getLatLng().lng;

            Livewire.dispatch('locationMoved', {
                lat: lat,
                lng: lng
            });

            window.circle.setLatLng([lat, lng]);
        });

        // fungsi mengambil lokasi
        window.getLocation = function () {
            navigator.geolocation.getCurrentPosition((pos) => {
                let lat = pos.coords.lat;
                let lng = pos.coords.lng;

                window.marker.setLatLng([lat, lng]);
                window.circle.setLatLng([lat, lng]);

                Livewire.dispatch('locationMoved', {
                    lat: lat,
                    lng: lng
                });

            }, () => {
                alert("Tidak bisa mendapatkan GPS");
            });
        }
    }
});
</script>
@endpush --}}