<?php
namespace App\Livewire\Karyawan\MenuPresensi;

use App\Models\Config_location;
use App\Models\Presensi;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class Index extends Component
{

    public $kantorLat;
    public $kantorLng;
    public $radius;

    public $userLat;
    public $userLng;

    public $jarak        = null;
    public $insideRadius = false;

    #[Layout('components.layouts.base')]
    #[Title('Presensi Karyawan')]
    public function mount()
    {
        $config          = Config_location::first();
        $this->kantorLat = $config->latitude;
        $this->kantorLng = $config->longitude;
        $this->radius    = $config->radius;
    }

    public function updateLocation($lat, $lng)
    {
        $this->userLat = $lat;
        $this->userLng = $lng;

        $this->jarak = $this->calculateDistance($lat, $lng, $this->kantorLat, $this->kantorLng);

        $this->insideRadius = $this->jarak <= $this->radius;
    }

    public function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $R        = 6371000;
        $lat1     = deg2rad($lat1);
        $lat2     = deg2rad($lat2);
        $deltaLat = deg2rad($lat2 - $lat1);
        $deltaLon = deg2rad($lon2 - $lon1);

        $a = sin($deltaLat / 2) ** 2 +
        cos($lat1) * cos($lat2) *
        sin($deltaLon / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $R * $c;
    }

    public function absen()
    {
        if (! $this->insideRadius) {
            $this->dispatch('alert', message: 'Anda berada di luar radius presensi!');
            return;
        }

        Presensi::create([
            'user_id'     => Auth::id(),
            'location_id' => 1,
            'jam_masuk'   => now(),
        ]);

        $this->dispatch('alert', message: 'Presensi berhasil!');
    }

    public function render()
    {
        return view('livewire.karyawan.menu-presensi.index');
    }
}
