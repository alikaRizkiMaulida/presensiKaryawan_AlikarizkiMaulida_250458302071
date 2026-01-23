<?php
namespace App\Livewire\Admin\MenuPresensi;

use App\Models\Presensi;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class Show extends Component
{
    #[Layout('components.layouts.base')]
    #[Title('halaman Presensi Karyawan')]

    public $modeCetak = 'harian';
    public $tanggal;

    public $tanggalMulai;
    public $tanggalSelesai;

    // Ringkasan
    public $totalKaryawan = 0;
    public $hadir = 0;
    public $tidakHadir = 0;
    public $belumAbsen = 0;

    public function mount()
    {
        // Default hari ini
        $this->tanggal = Carbon::now()->toDateString();

        $this->tanggalMulai   = Carbon::now()->toDateString();
        $this->tanggalSelesai = Carbon::now()->toDateString();
        $this->loadData();
    }

    private function getRangeTanggal()
    {
        $tanggal = Carbon::parse($this->tanggal);

        if ($this->modeCetak === 'harian') {
            return [$tanggal->startOfDay(), $tanggal->endOfDay()];
        }

        if ($this->modeCetak === 'mingguan') {
            return [
                $tanggal->startOfWeek(Carbon::MONDAY),
                $tanggal->endOfWeek(Carbon::SUNDAY),
            ];
        }

        // bulanan
        return [
            $tanggal->startOfMonth(),
            $tanggal->endOfMonth(),
        ];
    }

    public function updatedTanggal()
    {
        $this->loadData();
    }

    public function updatedTanggalSelesai()
    {
        if ($this->tanggalSelesai < $this->tanggalMulai) {
            $this->tanggalSelesai = $this->tanggalMulai;
        }

        $this->loadData();
    }

    public function updatedModeCetak()
    {
        $this->loadData();
    }

    private function loadData()
    {
        // Total karyawan (role karyawan)
        $this->totalKaryawan = User::where('role', 'karyawan')->count();

        // Presensi tanggal terpilih

        if ($this->modeCetak === 'harian') {
            $presensiHariIni = Presensi::whereDate('created_at', $this->tanggal);
        } elseif ($this->modeCetak === 'custom') {
            $presensiHariIni = Presensi::whereBetween('created_at', [Carbon::parse($this->tanggalMulai)->startOfDay(), Carbon::parse($this->tanggalSelesai)->endOfDay()]);
        } else {
            [$start, $end]   = $this->getRangeTanggal();
            $presensiHariIni = Presensi::whereBetween('created_at', [$start, $end]);
        }

        $this->hadir = (clone $presensiHariIni)
            ->where('permission', 'hadir')
            ->count();

        $this->tidakHadir = (clone $presensiHariIni)
            ->where('permission', 'tidak_hadir')
            ->count();

        $this->belumAbsen = $this->totalKaryawan
             - ($this->hadir + $this->tidakHadir);
    }
    public function render()
    {
        if ($this->modeCetak === 'harian') {
            $presensis = Presensi::with('user')
                ->whereDate('created_at', $this->tanggal)
                ->latest()
                ->get();
        } elseif ($this->modeCetak === 'custom') {
            $presensis = Presensi::with('user')
                ->whereBetween('created_at', [Carbon::parse($this->tanggalMulai)->startOfDay(), Carbon::parse($this->tanggalSelesai)->endOfDay()])
                ->orderBy('created_at', 'desc')
                ->get();

        } else {
            [$start, $end] = $this->getRangeTanggal();
            $presensis     = Presensi::with('user')
                ->whereBetween('created_at', [$start, $end])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('livewire.admin.menu-presensi.show', [
            'presensis' => $presensis,
        ]

        );
    }
}
