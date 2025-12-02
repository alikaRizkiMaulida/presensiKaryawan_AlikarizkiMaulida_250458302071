<?php
namespace App\Livewire\Admin\MenuDepartemen;

use App\Models\Departmen;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

class EditDepartemen extends Component
{
    #[Layout('components.layouts.base')]

    #[Title('Departemen Edit')]

    public $departmentId;
    public $kd_department;
    public $name_department;
    /**
     * mount or construct function
     */
    public function mount($id)
    {
        $departemen = Departmen::find($id);

        if ($departemen) {
            $this->departmentId    = $departemen->id;
            $this->kd_department   = $departemen->kd_department;
            $this->name_department = $departemen->name_department;
        }
    }

    /**
     * update function
     */
    public function update()
    {
        $this->validate([
            'kd_department'   => 'required',
            'name_department' => 'required|string',
        ]);

        if ($this->departmentId) {

            $departemen = Departmen::find($this->departmentId);

            if ($departemen) {
                $departemen->update([

                    'kd_department'   => $this->kd_department,
                    'name_department' => $this->name_department,
                ]);
            }
        }
        //flash message
        session()->flash('update', 'Data Berhasil Diupdate.');
        //redirect
        return $this->redirectRoute('departemenShow', navigate: true);

    }

    public function render()
    {
        return view('livewire.admin.menu-departemen.edit-departemen');
    }
}
