<?php
namespace App\Livewire\Admin\Location;

use App\Models\Config_location;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

class LocationIndex extends Component
{
    use WithPagination;

    #[Layout('components.layouts.base')]
    #[Title('Konfigurasi Lokasi')]
    public $confirmDeleteId;
    public $search = '';
    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    // Reset halaman ketika search / filter berubah
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $this->confirmDeleteId = $id;

        // trigger SweetAlert
        $this->dispatch('show-delete-alert');
    }

    #[On('deleteConfirmed')]
    public function delete()
    {
        $locations = Config_location::find($this->confirmDeleteId);

        if ($locations) {
            $locations->delete();
        }

        session()->flash('destroy', 'Data berhasil dihapus.');

        $this->confirmDeleteId = null;

        return redirect()->route('LocationIndex');
    }

    public function render()
    {
        $locations = Config_location::query()
            ->when($this->search, function ($query) {
                $query->where('nama_lokasi', 'LIKE', '%' . $this->search . '%');
            })
            ->paginate(3);
        $totalLocations    = Config_location::count();
        $activeLocations   = Config_location::where('is_active', true)->count();
        $inactiveLocations = Config_location::where('is_active', false)->count();

        return view('livewire.admin.location.location-index', [
            'locations'         => $locations,
            'totalLocations'    => $totalLocations,
            'activeLocations'   => $activeLocations,
            'inactiveLocations' => $inactiveLocations,
        ]);
    }
}
