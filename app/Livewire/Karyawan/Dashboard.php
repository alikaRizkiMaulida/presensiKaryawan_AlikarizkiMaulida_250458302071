<?php
namespace App\Livewire\Karyawan;

use App\Models\Permission;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class Dashboard extends Component
{

    #[Layout('components.layouts.base')]
    #[Title('Dashboard')]
    public function render()
    {
        $permission = Permission::where('user_id', Auth::id())->latest()->get();
        return view('livewire.karyawan.dashboard', [
            'permission' => $permission,
        ]);
    }
}
