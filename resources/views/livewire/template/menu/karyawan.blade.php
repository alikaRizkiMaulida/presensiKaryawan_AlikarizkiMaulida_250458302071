<li class="nav-item nav-category"><span class="nav-link">Menu</span></li>
<li class="nav-item">
    <a class="nav-link" data-bs-toggle="collapse" href="{{ route('karyawan.dashboard') }}" wire:navigate
        aria-expanded="false" aria-controls="ui-basic">
        <span class="menu-title">Dashboard</span>
        <i class="icon-screen-desktop menu-icon"></i>
    </a>
</li>
<li class="nav-item">
    <a class="nav-link" data-bs-toggle="collapse" href="{{ route('presensiKaryawan') }}" wire:navigate
        aria-expanded="false" aria-controls="ui-basic">
        <span class="menu-title">Presensi</span>
        <i class="icon-user menu-icon"></i>
    </a>
</li>
<li class="nav-item">
    <a class="nav-link" data-bs-toggle="collapse" href="{{route('pengajuanIzin')}}" wire:navigate aria-expanded="false"
        aria-controls="icons">
        <span class="menu-title">Pengajuan Izin</span>
        <i class="icon-globe menu-icon"></i>
    </a>
</li>