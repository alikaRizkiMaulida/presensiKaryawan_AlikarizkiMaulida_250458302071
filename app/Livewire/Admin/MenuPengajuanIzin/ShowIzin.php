<?php
namespace App\Livewire\Admin\MenuPengajuanIzin;

use App\Models\Permission;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

class ShowIzin extends Component
{
    use WithPagination;

    #[Layout('components.layouts.base')]
    #[Title('halaman Pengajuan Izin')]

    public $search = '';
    public $filterStatus = '';

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search'       => ['except' => ''],
        'filterStatus' => ['except' => ''],
    ];

    // Reset halaman ketika search / filter berubah
    public function updatingSearch()
    {
        $this->resetPage();
    }
    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function render()
    {
        $permission = Permission::query()
            ->when($this->search, function ($query) {
                $query->whereHas('user', function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterStatus, function ($query) {
                $query->where('status', $this->filterStatus);
            })
            ->paginate(5);

        return view('livewire.admin.menu-pengajuan-izin.show-izin', [
            'permission' => $permission,
        ]);
    }

    public $confirmDeleteId;

    public function confirmDelete($id)
    {
        $this->confirmDeleteId = $id;

        // trigger SweetAlert
        $this->dispatch('show-delete-alert');
    }

    #[On('deleteConfirmed')]
    public function delete()
    {
        $permission = Permission::find($this->confirmDeleteId);

        if ($permission) {
            $permission->delete();
        }

        session()->flash('destroy', 'Data berhasil dihapus.');

        $this->confirmDeleteId = null;

        return redirect()->route('pengajuanIzinShow');
    }

    public $selectedIzin;
    public $status;
    public $permissionid;

    public function showDetail($id)
    {
        $izin = Permission::find($id);

        if ($izin) {
            $this->selectedIzin = $izin;
            $this->permissionid = $izin->id;
            $this->status       = $izin->status;
        }

        // Buka modal dari Livewire → JS
        $this->dispatch('open-izin-modal');
    }

    /**
     * update function
     */
    public function updateStatus()
    {
        $this->validate([
            'status' => 'required',
        ]);

        $izin = Permission::find($this->permissionid);

        if ($izin) {
            $izin->update([
                'status' => $this->status,
            ]);
        }

        session()->flash('update', 'Status berhasil diperbarui.');

        // Tutup modal
        $this->dispatch('close-izin-modal');

        // Reset selected
        $this->selectedIzin = null;
    }

}
