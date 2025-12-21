<?php
namespace App\Livewire\Karyawan\MenuPresensi;

use App\Models\Config_location;
use App\Models\Presensi;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

class Index extends Component
{
    use WithFileUploads;

    public $photo_masuk;
    public $photo_keluar;
    public $absen_masuk  = false;
    public $absen_keluar = false;
    public $permission   = '';
    public $userLat;
    public $userLng;
    public $distance = null;
    public $allowed  = false;
    #[Layout('components.layouts.base')]
    #[Title('Presensi Karyawan')]

    public function updatedUserLat()
    {
        $this->checkLocation();
    }

    public function updatedUserLng()
    {
        $this->checkLocation();
    }

    public function checkLocation()
    {
        $config = Config_location::first();

        if (! $config || ! $this->userLat || ! $this->userLng) {
            return;
        }

        $this->distance = $this->haversine(
            $this->userLat,
            $this->userLng,
            $config->latitude,
            $config->longitude
        );

        $this->allowed = $this->distance <= $config->radius;
    }

    // rumus jarak (meter)
    private function haversine($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) ** 2 +
        cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
        sin($dLon / 2) ** 2;

        return $earthRadius * (2 * atan2(sqrt($a), sqrt(1 - $a)));
    }

    public function absenMasuk()
    {
        if (! $this->allowed) {
            session()->flash('error', 'Lokasi tidak valid');
            return;
        }

        if ($this->permission !== 'hadir') {
            session()->flash('error', 'Status kehadiran tidak valid');
            return;
        }

        if (! $this->photo_masuk) {
            session()->flash('error', 'Foto wajib diambil');
            return;
        }

        $this->validate([
            'photo_masuk' => 'image|max:2048', // 2MB
        ]);

        $sudahAbsen = Presensi::where('user_id', Auth::id())
            ->whereDate('created_at', Carbon::today('Asia/Jakarta'))
            ->exists();

        if ($sudahAbsen) {
            session()->flash('error', 'Kamu sudah absen hari ini');
            return;
        }

        $path = $this->photo_masuk->store('presensi/masuk', 'public');

        Presensi::create([
            'user_id'         => Auth::id(),
            'location_id'     => 1,
            'permission'      => $this->permission,
            'jam_masuk'       => Carbon::now('Asia/Jakarta')->format('H:i:s'),
            'latitude_masuk'  => $this->userLat,
            'longitude_masuk' => $this->userLng,
            'photo_masuk'     => $path,
        ]);

        $this->absen_masuk = true;
        session()->flash('success', 'Absen masuk berhasil');
    }

    public function absenKeluar()
    {
        if (! $this->allowed) {
            session()->flash('error', 'Lokasi tidak valid');
            return;
        }

        if (! $this->photo_keluar) {
            session()->flash('error', 'Foto wajib diambil');
            return;
        }

        $presensi = Presensi::where('user_id', Auth::id())
            ->whereDate('created_at', Carbon::today('Asia/Jakarta'))
            ->first();

        if (! $presensi || $presensi->jam_keluar) {
            session()->flash('error', 'Absen keluar tidak valid');
            return;
        }

        $path = $this->photo_keluar->store('presensi/keluar', 'public');

        $presensi->update([
            'jam_keluar'       => Carbon::now('Asia/Jakarta')->format('H:i:s'),
            'latitude_keluar'  => $this->userLat,
            'longitude_keluar' => $this->userLng,
            'photo_keluar'     => $path,
        ]);
        $this->absen_keluar = true;
        session()->flash('success', 'Absen keluar berhasil');
    }

    public $now;
    public $riwayat;

    public function mount()
    {
        $this->now = Carbon::now('Asia/Jakarta');
        $this->loadRiwayat();
        $presensi = Presensi::where('user_id', Auth::id())
            ->whereDate('created_at', Carbon::today('Asia/Jakarta'))
            ->first();

        if ($presensi) {
            $this->absen_masuk  = true;
            $this->absen_keluar = $presensi->jam_keluar !== null;
        }
    }

    public function updateTime()
    {
        $this->now = now();
    }
    public function loadRiwayat()
    {
        $this->riwayat = Presensi::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    }

    public function render()
    {
        return view('livewire.karyawan.menu-presensi.index');
    }
}
