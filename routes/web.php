<?php

use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Location\KonfigurasiLocation;
use App\Livewire\Admin\MenuDepartemen\CreateDepartemen;
use App\Livewire\Admin\MenuDepartemen\EditDepartemen;
use App\Livewire\Admin\MenuDepartemen\ShowDepartemen;
use App\Livewire\Admin\MenuKaryawan\Create;
use App\Livewire\Admin\MenuKaryawan\Edit;
use App\Livewire\Admin\MenuKaryawan\Show;
use App\Livewire\Admin\MenuPengajuanIzin\ShowIzin;
use App\Livewire\Auth\Login;
use App\Livewire\Karyawan\MenuPengajuanIzin\Index;
use App\Livewire\Karyawan\MenuPresensi\Index as PresensiIndex;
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
    Route::get('config-location', KonfigurasiLocation::class)->name('configLocation');

    //departemen
    Route::get('departemen', ShowDepartemen::class)->name('departemenShow');
    Route::get('create-departemen', CreateDepartemen::class)->name('departemenCreate');
    Route::get('edit-departemen/{id}', EditDepartemen::class)->name('departemenEdit');

    //pengajuan izin
    Route::get('Pengajuan-Izin', ShowIzin::class)->name('pengajuanIzinShow');
});

//punya nya karyawan
Route::prefix('karyawan')->middleware(['auth', 'isKaryawan'])->group(function () {
    Route::get('dashboard', function () {
        return view('livewire.karyawan.dashboard');
    })->name('karyawan.dashboard');
    Route::get('pengajuan-izin', Index::class)->name('pengajuanIzin');
    Route::get('presensi-karyawan', PresensiIndex::class)->name('presensiKaryawan');

});

//logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');
