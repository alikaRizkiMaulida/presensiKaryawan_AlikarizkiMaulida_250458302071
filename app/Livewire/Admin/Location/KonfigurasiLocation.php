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
    public $radius, $latitude, $longitude;

    public function mount()
    {
        $data = Config_location::first();

        if ($data) {
            $this->radius    = $data->radius;
            $this->latitude  = $data->latitude;
            $this->longitude = $data->longitude;
        } else {

            $this->latitude  = -6.525355763916188;
            $this->longitude = 107.03824758644737;
            $this->radius    = 50;

        }
    }

    public function save()
    {
        // VALIDASI
        $this->validate([
            'radius'    => 'required|numeric|min:1',
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ], [
            'radius.required'    => 'Radius wajib diisi',
            'radius.min'         => 'Radius minimal 1 meter',
            'latitude.required'  => 'Latitude wajib diisi',
            'longitude.required' => 'Longitude wajib diisi',
        ]);

        // SIMPAN / UPDATE
        Config_location::updateOrCreate(
            ['id' => 1], // diasumsikan hanya 1 data
            [
                'radius'    => $this->radius,
                'latitude'  => $this->latitude,
                'longitude' => $this->longitude,
            ]
        );

        session()->flash('success', 'Lokasi berhasil disimpan!');
        return $this->redirect('config-location', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.location.konfigurasi-location');
    }
}
