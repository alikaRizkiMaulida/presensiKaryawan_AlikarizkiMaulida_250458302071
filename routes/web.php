<?php

use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Location\LocationForm;
use App\Livewire\Admin\Location\LocationIndex;
use App\Livewire\Admin\MenuDepartemen\CreateDepartemen;
use App\Livewire\Admin\MenuDepartemen\EditDepartemen;
use App\Livewire\Admin\MenuDepartemen\ShowDepartemen;
use App\Livewire\Admin\MenuKaryawan\Create;
use App\Livewire\Admin\MenuKaryawan\Edit;
use App\Livewire\Admin\MenuKaryawan\Show;
use App\Livewire\Admin\MenuPengajuanIzin\ShowIzin;
use App\Livewire\Admin\MenuPresensi\Show as MenuPresensiShow;
use App\Livewire\Auth\Login;
use App\Livewire\Karyawan\Dashboard as KaryawanDashboard;
use App\Livewire\Karyawan\MenuPengajuanIzin\Index;
use App\Livewire\Karyawan\MenuPresensi\Index as PresensiIndex;
use App\Models\Presensi;
use Carbon\Carbon;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', Login::class)->name('login');

// punya nya admin
Route::prefix('admin')->middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('dashboard', Dashboard::class)->name('admin.dashboard');

    //tambah user
    Route::get('menu-karyawan', Show::class)->name('showTable');
    Route::get('create-karyawan', Create::class)->name('createKaryawan');
    Route::get('update-karyawan/{id}', Edit::class)->name('updateKaryawan');

    //config location
    Route::get('location-index', LocationIndex::class)->name('LocationIndex');
    Route::get('location-form', LocationForm::class)->name('LocationForm');
    Route::get('location-form/{id}/edit', LocationForm::class)->name('locationEdit');

    //departemen
    Route::get('departemen', ShowDepartemen::class)->name('departemenShow');
    Route::get('create-departemen', CreateDepartemen::class)->name('departemenCreate');
    Route::get('edit-departemen/{id}', EditDepartemen::class)->name('departemenEdit');

    //pengajuan izin
    Route::get('Pengajuan-Izin', ShowIzin::class)->name('pengajuanIzinShow');

    //presensi
    Route::get('Presensi-Karyawan', MenuPresensiShow::class)->name('presensiShow');
    Route::get('/admin/presensi/cetak', function (HttpRequest $request) {

        $mode    = $request->mode;
        $tanggal = Carbon::parse($request->tanggal);

        if ($mode === 'custom') {
            $start = Carbon::parse($request->tanggal_mulai)->startOfDay();
            $end   = Carbon::parse($request->tanggal_selesai)->endOfDay();
            $judul = 'Laporan Presensi (Custom)';
        } elseif ($mode === 'harian') {
            $start = $tanggal->startOfDay();
            $end   = $tanggal->endOfDay();
            $judul = 'Laporan Presensi Harian';
        } elseif ($mode === 'mingguan') {
            $start = $tanggal->startOfWeek(Carbon::MONDAY);
            $end   = $tanggal->endOfWeek(Carbon::SUNDAY);
            $judul = 'Laporan Presensi Mingguan';
        } else {
            $start = $tanggal->startOfMonth();
            $end   = $tanggal->endOfMonth();
            $judul = 'Laporan Presensi Bulanan';
        }

        if ($mode === 'harian') {
            $presensis = Presensi::with('user')
                ->whereDate('created_at', $tanggal)
                ->orderBy('created_at')
                ->get();
        } else {
            $presensis = Presensi::with('user')
                ->whereBetween('created_at', [$start, $end])
                ->orderBy('created_at')
                ->get();
        }

        return view('livewire.admin.menu-presensi.presensi-cetak', compact(
            'presensis',
            'judul',
            'start',
            'end'
        ));
    })->name('presensi-cetak');

});

//punya nya karyawan
Route::prefix('karyawan')->middleware(['auth', 'isKaryawan'])->group(function () {
    Route::get('dashboard', KaryawanDashboard::class)->name('karyawan.dashboard');
    Route::get('pengajuan-izin', Index::class)->name('pengajuanIzin');
    Route::get('presensi-karyawan', PresensiIndex::class)->name('presensiKaryawan');

});

//logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');
