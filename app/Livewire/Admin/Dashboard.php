<?php
namespace App\Livewire\Admin;

use App\Models\Departmen;
use App\Models\Permission;
use App\Models\Presensi;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class Dashboard extends Component
{
    #[Layout('components.layouts.base')]
    #[Title('Dashboard')]
    public function render()
    {
        $karyawan   = User::where('role', 'karyawan')->count();
        $departemen = Departmen::count();
        $izin       = Permission::where('status', 'success')->count();
        $presensi   = Presensi::count();

        Log::info('Dashboard Stats', [
            'karyawan' => $karyawan,
        ]);

        $location = config('config_location', []);
        // Log seluruh konfigurasi supaya semua data terlihat di log
        Log::info('Location Config (full)', $location);

        Log::info('Location Config (summary)', [
            'radius'    => $location['radius'] ?? null,
            'latitude'  => $location['latitude'] ?? null,
            'longitude' => $location['longitude'] ?? null,
        ]);

        // Bagikan ke view tanpa perlu mengubah return compact()
        \Illuminate\Support\Facades\View::share('location', $location);

        return view('livewire.admin.dashboard', compact('karyawan', 'departemen', 'izin', 'presensi'));
    }
}
