<?php
namespace App\Livewire\Karyawan\MenuPengajuanIzin;

use App\Models\Permission;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class Index extends Component
{
    use WithFileUploads;
    #[Layout('components.layouts.base')]
    #[Title('Pengajuan Izin')]

    public $user_id;
    #[Validate('required')]
    public $tanggal_izin;

    #[Validate('required')]
    public $tanggal_masuk;

    #[Validate('required|file|mimes:pdf,doc,docx|max:2048')]
    public $lampiran;

    #[Validate('required|string')]
    public $jenis_izin;

    #[Validate('required|string')]
    public $alasan;

    public $status = 'pending';

    public function create()
    {
        $this->validate();
        $fileName = time() . '_' . $this->lampiran->getClientOriginalName();
        $path     = $this->lampiran->storeAs('lampiran', $fileName, 'public');
        Permission::create([
            'user_id'       => Auth::id(),
            'tanggal_izin'  => $this->tanggal_izin,
            'tanggal_masuk' => $this->tanggal_masuk,
            'lampiran'      => $path,
            'jenis_izin'    => $this->jenis_izin,
            'alasan'        => $this->alasan,
            'status'        => $this->status,
        ]);

        session()->flash('success', 'Pengajuan Izin berhasil Dikirim!');
        return $this->redirect('pengajuan-izin', navigate: true);
    }

    public $now;
    public function mount()
    {
        $this->user_id = Auth::id();
        $this->now     = now('Asia/Jakarta');
    }

    public function updateTime()
    {
        $this->now = now();
    }

    public function render()
    {
        return view('livewire.karyawan.menu-pengajuan-izin.index');
    }
}
