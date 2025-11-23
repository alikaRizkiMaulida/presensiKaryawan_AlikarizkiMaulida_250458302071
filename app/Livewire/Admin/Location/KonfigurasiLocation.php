<?php
namespace App\Livewire\Admin\Location;

use App\Models\Config_location;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class KonfigurasiLocation extends Component
{
    #[Layout('components.layouts.base')]
    #[Title('Configurasi Lokasi')]
    public $latitude;
    public $longitude;
    public $radius;

    protected $listeners = [
        'locationMoved' => 'getLocation', // event dari JS
    ];

    public function mount()
    {
        $lokasi          = Config_location::first();
        $this->latitude  = $lokasi->latitude ?? -6.2000000;
        $this->longitude = $lokasi->longitude ?? 106.8166667;
        $this->radius    = $lokasi->radius ?? 50;
    }

    public function getLocation($payload)
    {
        // $payload contains latitude & longitude
        if (isset($payload['latitude'])) {
            $this->latitude = $payload['latitude'];
        }

        if (isset($payload['longitude'])) {
            $this->longitude = $payload['longitude'];
        }

    }

    public function save()
    {
        $this->validate([
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius'    => 'required|integer|min:1',
        ]);

        Config_location::updateOrCreate(
            ['id' => 1],
            [
                'latitude'  => $this->latitude,
                'longitude' => $this->longitude,
                'radius'    => $this->radius,
            ]
        );

        // Kirim notifikasi ke browser
        $this->dispatchBrowserEvent('notify', [
            'type'    => 'success',
            'message' => 'Konfigurasi lokasi berhasil disimpan!',
        ]);
    }

    public function render()
    {
        return view('livewire.admin.location.konfigurasi-location');
    }
}
