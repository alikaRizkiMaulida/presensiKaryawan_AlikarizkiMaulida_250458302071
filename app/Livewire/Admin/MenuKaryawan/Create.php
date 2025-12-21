<?php
namespace App\Livewire\Admin\MenuKaryawan;

use App\Models\Departmen;
use App\Models\Employee;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{
    #[Layout('components.layouts.base')]
    #[Title('User Create')]

    #[Validate('required|string|min:3')]
    public $name;

    #[Validate('required|string|min:3')]
    public $alamat;

    #[Validate('required|in:male,female')]
    public $jenis_kelamin;

    #[Validate('required|string|min:2')]
    public $jabatan;

    #[Validate('required|email|unique:users,email')]
    public $email;

    #[Validate('required|min:4')]
    public $password;

    #[Validate('required|in:admin,karyawan')]
    public $role;

    #[Validate('required')]
    public $departmen_id;
    public $departmens;

    public function render()
    {
        return view('livewire.admin.menu-karyawan.create');
    }

    public function mount()
    {
        $this->departmens = Departmen::all();
    }

    public function create()
    {
        $this->validate();
        $user = User::create([
            'name'          => $this->name,
            'alamat'        => $this->alamat,
            'jenis_kelamin' => $this->jenis_kelamin,
            'jabatan'       => $this->jabatan,
            'email'         => $this->email,
            'password'      => bcrypt($this->password),
            'role'          => $this->role,
        ]);

        Employee::create([
            'user_id'      => $user->id,
            'departmen_id' => $this->departmen_id,
        ]);

        session()->flash('success', 'User berhasil ditambahkan!');
        return $this->redirect('menu-karyawan', navigate: true);
    }

}
