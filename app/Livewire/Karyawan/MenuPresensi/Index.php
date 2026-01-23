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
    public $locationName;
    public $distance    = null;
    public $lokasiValid = null;
    public $allowed     = false;
    #[Layout('components.layouts.location-presensi')]
    #[Title('Presensi Karyawan')]

    protected $listeners = [
        'setLocation' => 'setLocationFromJs',
    ];

    protected $rules = [
        'photo_masuk'  => 'nullable|image|max:2048',
        'photo_keluar' => 'nullable|image|max:2048',
    ];

    public function setLocationFromJs($lat, $lng)
    {
        $this->userLat = $lat;
        $this->userLng = $lng;

        $this->checkLocation();
    }

    public function checkLocation()
    {
        $this->allowed      = false;
        $this->distance     = null;
        $this->lokasiValid  = null;
        $this->locationName = null;

        if (! $this->userLat || ! $this->userLng) {
            return;
        }

        $lokasiAktif = Config_location::where('is_active', true)->get();

        if ($lokasiAktif->isEmpty()) {
            return;
        }

        $jarakTerdekat  = null;
        $lokasiTerdekat = null;

        foreach ($lokasiAktif as $lokasi) {
            $jarak = $this->haversine(
                $this->userLat,
                $this->userLng,
                $lokasi->latitude,
                $lokasi->longitude
            );

            // cari lokasi TERDEKAT (selalu)
            if ($jarakTerdekat === null || $jarak < $jarakTerdekat) {
                $jarakTerdekat  = $jarak;
                $lokasiTerdekat = $lokasi;
            }

            // cek valid radius
            if ($jarak <= $lokasi->radius) {
                $this->allowed     = true;
                $this->lokasiValid = $lokasi;
            }
        }

        // SET INFORMASI
        $this->distance     = round($jarakTerdekat);
        $this->locationName = $lokasiTerdekat?->nama_lokasi;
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
        if (! $this->userLat || ! $this->userLng) {
            session()->flash('error', 'Lokasi belum tersedia');
            return;
        }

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

        $this->validateOnly('photo_masuk');

        $sudahAbsen = Presensi::where('user_id', Auth::id())
            ->whereDate('jam_masuk', Carbon::today('Asia/Jakarta'))
            ->exists();

        if ($sudahAbsen) {
            session()->flash('error', 'Kamu sudah absen hari ini');
            return;
        }

        $path = $this->photo_masuk->store('presensi/masuk', 'public');

        if (! $this->lokasiValid) {
            session()->flash('error', 'Lokasi belum valid, tidak bisa absen.');
            return;
        }

        Presensi::create([
            'user_id'         => Auth::id(),
            'location_id'     => $this->lokasiValid->id,
            'permission'      => $this->permission,
            'jam_masuk'       => Carbon::now('Asia/Jakarta'),
            'latitude_masuk'  => $this->userLat,
            'longitude_masuk' => $this->userLng,
            'photo_masuk'     => $path,
        ]);

        $this->absen_masuk = true;
        session()->flash('success', 'Absen masuk berhasil');
    }

    public function absenKeluar()
    {
        if (! $this->userLat || ! $this->userLng) {
            session()->flash('error', 'Lokasi belum tersedia');
            return;
        }

        $presensi = Presensi::where('user_id', Auth::id())
            ->whereDate('jam_masuk', Carbon::today('Asia/Jakarta'))
            ->whereNull('jam_keluar')
            ->first();

        if (! $presensi) {
            session()->flash('error', 'Tidak ada presensi masuk aktif');
            return;
        }

        $location = $presensi->location;

        if (! $location || ! isset($location->latitude) || ! isset($location->longitude) || ! isset($location->radius)) {
            session()->flash('error', 'Data lokasi tidak lengkap');
            return;
        }

        // cek jarak ke lokasi masuk
        $jarak = $this->haversine(
            $this->userLat,
            $this->userLng,
            $location->latitude,
            $location->longitude
        );

        if ($jarak > $location->radius) {
            session()->flash('error', 'Anda di luar radius lokasi');
            return;
        }

        if (! $this->photo_keluar) {
            session()->flash('error', 'Foto keluar wajib diambil');
            return;
        }

        $this->validateOnly('photo_keluar');

        $path = $this->photo_keluar->store('presensi/keluar', 'public');

        $presensi->update([
            'jam_keluar'       => Carbon::now('Asia/Jakarta'),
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
        // set current time with Jakarta timezone
        $this->now = Carbon::now('Asia/Jakarta');

        // load recent presensi history for the authenticated user
        $this->riwayat = Presensi::where('user_id', Auth::id())
            ->orderBy('jam_masuk', 'desc')
            ->take(10)
            ->get();

        // update location status and today's attendance flags
        $this->checkLocation();

        $this->absen_masuk = Presensi::where('user_id', Auth::id())
            ->whereDate('jam_masuk', Carbon::today('Asia/Jakarta'))
            ->exists();

        $this->absen_keluar = Presensi::where('user_id', Auth::id())
            ->whereDate('jam_masuk', Carbon::today('Asia/Jakarta'))
            ->whereNotNull('jam_keluar')
            ->exists();
    }
    public function updateTime()
    {
        $this->now = now('Asia/Jakarta');
    }

    public function render()
    {
        return view('livewire.karyawan.menu-presensi.index');
    }
}
