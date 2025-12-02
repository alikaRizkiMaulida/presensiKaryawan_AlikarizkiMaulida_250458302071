<?php
namespace App\Livewire\Admin\MenuDepartemen;

use App\Models\Departmen;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CreateDepartemen extends Component
{
    #[Layout('components.layouts.base')]
    #[Title('Create Departmen')]

    #[Validate('required')]
    public $kd_department;

    #[Validate('required')]
    public $name_department;

    public function render()
    {
        return view('livewire.admin.menu-departemen.create-departemen');
    }

    public function create()
    {
        $this->validate();
        Departmen::create([
            'kd_department'   => $this->kd_department,
            'name_department' => $this->name_department,
        ]);
        session()->flash('success', 'Departmen berhasil ditambahkan!');
        return $this->redirect('departemen', navigate: true);
    }
}
