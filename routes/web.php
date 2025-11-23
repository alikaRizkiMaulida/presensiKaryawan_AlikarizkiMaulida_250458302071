<?php

use App\Livewire\Admin\Location\KonfigurasiLocation;
use App\Livewire\Admin\MenuKaryawan\Create;
use App\Livewire\Admin\MenuKaryawan\Edit;
use App\Livewire\Admin\MenuKaryawan\Show;
use App\Livewire\Auth\Login;
use App\Livewire\Karyawan\MenuPengajuanIzin\Index;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', Login::class)->name('login');

// punya nya admin
Route::prefix('admin')->middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('dashboard', function () {
        return view('livewire.admin.dashboard');
    })->name('admin.dashboard');

    Route::get('menu-karyawan', Show::class)->name('showTable');
    Route::get('create-karyawan', Create::class)->name('createKaryawan');
    Route::get('update-karyawan/{id}', Edit::class)->name('updateKaryawan');
    Route::get('config-location', KonfigurasiLocation::class)->name('configLocation');

});

//punya nya karyawan
Route::prefix('karyawan')->middleware(['auth', 'isKaryawan'])->group(function () {
    Route::get('dashboard', function () {
        return view('livewire.karyawan.dashboard');
    })->name('karyawan.dashboard');
    Route::get('pengajuan-izin', Index::class)->name('pengajuanIzin');

});

//logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');
