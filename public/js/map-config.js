// public/js/map-config.js
document.addEventListener("DOMContentLoaded", () => {
    // jika sudah inisialisasi, jangan ulang
    if (window.mapInitialized) return;
    window.mapInitialized = true;

    window.initLeafletMap = function (lat, lng, radius) {
        // jika map sudah ada, only update view & marker
        if (window.map) {
            try {
                window.map.setView([lat, lng], 16);
                if (window.marker) window.marker.setLatLng([lat, lng]);
                if (window.circle) window.circle.setLatLng([lat, lng]).setRadius(radius);
                return;
            } catch (e) { /* continue to init */ }
        }

        // init map
        window.map = L.map("map").setView([lat, lng], 16);

        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(window.map);

        // marker draggable
        window.marker = L.marker([lat, lng], { draggable: true }).addTo(window.map);

        // circle (radius)
        window.circle = L.circle([lat, lng], {
            radius: radius,
            color: "blue",
            fillOpacity: 0.08
        }).addTo(window.map);

        // saat marker selesai digeser
        window.marker.on("moveend", function (e) {
            const pos = e.target.getLatLng();

            // kirim ke Livewire (event name: locationMoved)
            if (window.Livewire) {
                Livewire.dispatch("locationMoved", {
                    latitude: pos.lat,
                    longitude: pos.lng
                });
            }
            // update circle
            window.circle.setLatLng(pos);
        });

        // klik map -> pindahkan marker
        window.map.on("click", function (e) {
            window.marker.setLatLng(e.latlng);
            window.circle.setLatLng(e.latlng);

            if (window.Livewire) {
                Livewire.dispatch("locationMoved", {
                    latitude: e.latlng.lat,
                    longitude: e.latlng.lng
                });
            }
        });
    };

    // Tombol untuk ambil lokasi device
    window.getLocation = function () {
        if (!navigator.geolocation) {
            alert("Geolocation tidak didukung oleh browser ini.");
            return;
        }

        navigator.geolocation.getCurrentPosition(function (p) {
            let lat = p.coords.latitude;
            let lng = p.coords.longitude;

            if (window.marker) {
                window.marker.setLatLng([lat, lng]);
                window.circle.setLatLng([lat, lng]);
            }

            if (window.map) {
                window.map.setView([lat, lng], 16);
            }

            if (window.Livewire) {
                Livewire.dispatch("locationMoved", { latitude: lat, longitude: lng });
            }
        }, function (err) {
            alert("Gagal ambil lokasi: " + err.message);
        }, { enableHighAccuracy: true, timeout: 10000 });
    };
});
