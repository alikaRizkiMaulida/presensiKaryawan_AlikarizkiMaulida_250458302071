<?php
namespace App\Livewire\Admin\MenuDepartemen;

use App\Models\Departmen;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

class ShowDepartemen extends Component
{
    use WithPagination;

    #[Layout('components.layouts.base')]
    #[Title('halaman Departemen')]

    public $search = '';
    public $filterDepartemen = '';

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search'           => ['except' => ''],
        'filterDepartemen' => ['except' => ''],
    ];

    // Reset halaman ketika search / filter berubah
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterRole()
    {
        $this->resetPage();
    }

    public function render()
    {
        $departemen = Departmen::query()
            ->when($this->search, function ($query) {
                $query->where('name_department', 'LIKE', '%' . $this->search . '%');
            })
            ->when($this->filterDepartemen, function ($query) {
                $query->where('role', $this->filterDepartemen);
            })
            ->paginate(5);

        return view('livewire.admin.menu-departemen.show-departemen', [
            'departmens' => $departemen,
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
        $departemen = Departmen::find($this->confirmDeleteId);

        if ($departemen) {
            $departemen->delete();
        }

        session()->flash('destroy', 'Data berhasil dihapus.');

        $this->confirmDeleteId = null;

        return redirect()->route('showTable');
    }

    //modal detail
    public $selectedUser;

    public function showDetail($id)
    {
        $this->selectedUser = Departmen::find($id);
    }

}
