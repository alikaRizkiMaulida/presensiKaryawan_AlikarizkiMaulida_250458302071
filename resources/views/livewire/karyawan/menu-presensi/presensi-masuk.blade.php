<div>
    <button class="btn btn-primary" onclick="getLocation()">
        Presensi Masuk
    </button>

    @if($message)
    <div class="alert alert-info mt-3">
        {{ $message }}
    </div>
    @endif

    <script>
        function getLocation() {
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    @this.set('latitude', pos.coords.latitude);
                    @this.set('longitude', pos.coords.longitude);
                    @this.call('presensi');
                },
                () => alert('GPS tidak aktif')
            );
        }
    </script>
</div>