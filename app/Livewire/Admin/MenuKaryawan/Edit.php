<?php
namespace App\Livewire\Admin\MenuKaryawan;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Edit extends Component
{
    /**
     * define public variable
     */
    #[Layout('components.layouts.base')]

    #[Title('User Edit')]

    public $Userid;
    public $name;
    public $alamat;
    public $jenis_kelamin;
    public $jabatan;
    public $email;
    public $password;
    public $role;
    /**
     * mount or construct function
     */
    public function mount($id)
    {
        $user = User::find($id);

        if ($user) {
            $this->Userid        = $user->id;
            $this->name          = $user->name;
            $this->alamat        = $user->alamat;
            $this->jenis_kelamin = $user->jenis_kelamin;
            $this->jabatan       = $user->jabatan;
            $this->email         = $user->email;
            $this->role          = $user->role;
        }
    }

    /**
     * update function
     */
    public function update()
    {
        $this->validate([
            'name'          => 'required|string|min:3',
            'alamat'        => 'required|string|min:3',
            'jenis_kelamin' => 'required|in:male,female',
            'jabatan'       => 'required|string|min:2',
            'email'         => 'required|email|unique:users,email',
            'role'          => 'required|in:admin,karyawan',
        ]);

        if ($this->Userid) {

            $user = User::find($this->Userid);

            if ($user) {
                $user->update([

                    'name'          => $this->name,
                    'alamat'        => $this->alamat,
                    'jenis_kelamin' => $this->jenis_kelamin,
                    'jabatan'       => $this->jabatan,
                    'email'         => $this->email,
                    'role'          => $this->role,
                ]);
            }
        }

        //flash message
        session()->flash('update', 'Data Berhasil Diupdate.');

        //redirect
        return $this->redirect('menu-karyawan', navigate: true);
    }
    public function render()
    {
        return view('livewire.admin.menu-karyawan.edit');
    }
}
