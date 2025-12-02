<div>
    <div class="p-4">

        <h3 class="text-lg font-semibold mb-3">Presensi Karyawan</h3>

        <button onclick="getLocation()" class="px-4 py-2 bg-blue-600 text-white rounded btn btn-primary">
            Ambil Lokasi & Validasi
        </button>

        @if ($jarak)
        <div class="mt-3 p-3 rounded border {{ $insideRadius ? 'border-green-500' : 'border-red-500' }}">
            Jarak ke kantor: <b>{{ round($jarak) }} meter</b> <br>
            Status:
            @if ($insideRadius)
            <span class="text-green-600 font-bold">Di dalam radius</span>
            @else
            <span class="text-red-600 font-bold">Di luar radius</span>
            @endif
        </div>
        @endif

        <button wire:click="absen" class="mt-4 px-4 py-2 bg-green-600 text-white rounded btn btn-success"
            @if(!$insideRadius) disabled @endif>
            Absen Sekarang
        </button>

    </div>

    <script>
        function getLocation() {
    if (!navigator.geolocation) {
        alert("Browser kamu tidak mendukung GPS!");
        return;
    }

    navigator.geolocation.getCurrentPosition(success, error);
}

function error() {
    alert("Aktifkan GPS / Izin lokasi!");
}

function success(pos) {
    const lat = pos.coords.latitude;
    const lng = pos.coords.longitude;

    // Kirim ke Livewire
    Livewire.dispatch('updateLocation', { lat: lat, lng: lng });
}
    </script>

    <script>
        document.addEventListener('livewire:initialized', () => {
    Livewire.on('alert', data => {
        alert(data.message);
    });
});
    </script>


</div>