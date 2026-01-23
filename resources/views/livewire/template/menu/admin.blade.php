<li class="nav-item nav-category">
    <span class="nav-link">Dashboard</span>
</li>
<li class="nav-item">
    <a class="nav-link" href="{{ route('admin.dashboard') }}" wire:navigate>
        <span class="menu-title">Dashboard</span>
        <i class="icon-speedometer menu-icon"></i>

    </a>
</li>
<li class="nav-item nav-category"><span class="nav-link">Menu</span></li>
<li class="nav-item">
    <a class="nav-link" href="{{ route('showTable') }}" wire:navigate aria-expanded="false" aria-controls="ui-basic">
        <span class="menu-title">User</span>
        <i class="icon-people menu-icon"></i>
    </a>
</li>
<li class="nav-item">
    <a class="nav-link" href="{{ route('departemenShow') }}" wire:navigate aria-expanded="false" aria-controls="icons">
        <span class="menu-title">Departemen</span>
        <i class="icon-organization menu-icon"></i>
    </a>
</li>
<li class="nav-item">
    <a class="nav-link" href="{{route('LocationIndex')}}" wire:navigate aria-expanded="false" aria-controls="icons">
        <span class="menu-title">Radius Lokasi</span>
        <i class="icon-location-pin menu-icon"></i>
    </a>
</li>
<li class="nav-item">
    <a class="nav-link" href="{{ route('presensiShow') }}" wire:navigate aria-expanded="false" aria-controls="forms">
        <span class="menu-title">Presensi Karyawan</span>
        <i class="icon-clock menu-icon"></i>
    </a>
</li>
<li class="nav-item">
    <a class="nav-link" href="{{route('pengajuanIzinShow')}}" wire:navigate aria-expanded="false" aria-controls="forms">
        <span class="menu-title">Izin Karyawan</span>
        <i class="icon-doc menu-icon"></i>
    </a>
</li>