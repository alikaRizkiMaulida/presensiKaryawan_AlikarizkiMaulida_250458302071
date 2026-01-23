<?php

namespace App\Livewire\Presensi;

use Livewire\Component;
use App\Models\Presensi;
use App\Models\Config_location;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PresensiMasuk extends Component
{
    public $latitude;
    public $longitude;
    public $locationId;
    public $message;

    public function mount()
    {
        $karyawan = Auth::user()->karyawan;

        // lokasi default karyawan
        $this->locationId = $karyawan->location_id;
    }

    public function presensi()
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        // 1️⃣ lokasi
        $location = Config_location::where('id', $this->locationId)
            ->where('is_active', true)
            ->first();

        if (!$location) {
            $this->message = '❌ Lokasi tidak aktif';
            return;
        }

        // 2️⃣ validasi izin lokasi
        if ($karyawan->location_id != $location->id) {
            $this->message = '❌ Anda tidak diizinkan presensi di lokasi ini';
            return;
        }

        // 3️⃣ validasi jarak
        $jarak = $this->hitungJarak(
            $this->latitude,
            $this->longitude,
            $location->latitude,
            $location->longitude
        );

        if ($jarak > $location->radius_m) {
            $this->message = '❌ Anda di luar radius lokasi';
            return;
        }

        // 4️⃣ cek sudah presensi hari ini
        $sudahAbsen = Presensi::where('user_id', $user->id)
            ->whereDate('jam_masuk', today())
            ->exists();

        if ($sudahAbsen) {
            $this->message = '⚠️ Anda sudah presensi hari ini';
            return;
        }

        // 5️⃣ simpan presensi
        Presensi::create([
            'user_id' => $user->id,
            'location_id' => $location->id,
            'jam_masuk' => Carbon::now(),
            'latitude_masuk' => $this->latitude,
            'longitude_masuk' => $this->longitude,
        ]);

        $this->message = '✅ Presensi berhasil';
    }

    private function hitungJarak($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) ** 2 +
            cos(deg2rad($lat1)) *
            cos(deg2rad($lat2)) *
            sin($dLon/2) ** 2;

        return $earthRadius * (2 * atan2(sqrt($a), sqrt(1 - $a)));
    }

    public function render()
    {
        return view('livewire.karyawan.menu-presensi.presensi-masuk');
    }
}