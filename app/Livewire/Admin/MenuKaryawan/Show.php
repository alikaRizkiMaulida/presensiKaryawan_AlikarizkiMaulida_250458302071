<?php
namespace App\Livewire\Admin\MenuKaryawan;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

class Show extends Component
{
    use WithPagination;

    #[Layout('components.layouts.base')]
    #[Title('halaman User')]

    public $search = '';
    public $filterRole = '';

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search'     => ['except' => ''],
        'filterRole' => ['except' => ''],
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
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'LIKE', '%' . $this->search . '%');
            })
            ->when($this->filterRole, function ($query) {
                $query->where('role', $this->filterRole);
            })
            ->paginate(5);

        return view('livewire.admin.menu-karyawan.show', [
            'users' => $users,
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
        $user = User::find($this->confirmDeleteId);

        if ($user) {
            $user->delete();
        }

        session()->flash('destroy', 'Data berhasil dihapus.');

        $this->confirmDeleteId = null;

        return redirect()->route('showTable');
    }

    //modal detail
    public $selectedUser;

    public function showDetail($id)
    {
        $this->selectedUser = User::find($id);

    }

}
