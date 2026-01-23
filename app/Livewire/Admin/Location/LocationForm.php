<?php
namespace App\Livewire\Admin\Location;

use App\Models\Config_location;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class LocationForm extends Component
{
    #[Layout('components.layouts.location')]
    #[Title('konfigurasi Lokasi')]
    public $locationId;
    public $nama_lokasi, $radius, $latitude, $longitude, $is_active = true;

    public function mount($id = null)
    {
        if ($id) {
            $location = Config_location::findOrFail($id);

            $this->locationId  = $location->id;
            $this->nama_lokasi = $location->nama_lokasi;
            $this->radius      = $location->radius;
            $this->latitude    = $location->latitude;
            $this->longitude   = $location->longitude;
            $this->is_active   = (bool) $location->is_active;
        } else {
            // MODE TAMBAH
            $this->radius    = 50;
            $this->latitude  = -6.525355763916188;
            $this->longitude = 107.03824758644737;
        }
    }

    public function save()
    {
        $this->validate([
            'nama_lokasi' => 'required',
            'radius'      => 'required|numeric|min:1',
            'latitude'    => 'required|numeric',
            'longitude'   => 'required|numeric',
        ]);

        if ($this->locationId) {
            // MODE EDIT
            Config_location::findOrFail($this->locationId)->update([
                'nama_lokasi' => $this->nama_lokasi,
                'radius'      => $this->radius,
                'latitude'    => $this->latitude,
                'longitude'   => $this->longitude,
                'is_active'   => (bool) $this->is_active,
            ]);
            session()->flash('update', 'Lokasi berhasil diupdate');

        } else {
            // MODE TAMBAH
            Config_location::create([
                'nama_lokasi' => $this->nama_lokasi,
                'radius'      => $this->radius,
                'latitude'    => $this->latitude,
                'longitude'   => $this->longitude,
                'is_active'   => (bool) $this->is_active,
            ]);
            session()->flash('success', 'Lokasi berhasil disimpan');

        }

        // session()->flash('success', 'Lokasi berhasil disimpan');
        return redirect()->route('LocationIndex');
    }

    public function render()
    {
        return view('livewire.admin.location.location-form');
    }
}
