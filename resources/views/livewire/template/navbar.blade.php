<nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo" href="index.html">
            <img src="{{ asset('assets/assets/images/logo-presensi.png') }}" alt="logo" class="logo-dark"
                style="height: 40px; width: auto;" />
            <img src="assets/images/logo-light.svg" alt="logo-light" class="logo-light">
        </a>
        <a class="navbar-brand brand-logo-mini" tyle="height: 40px; width: auto;" href="#"><img
                src="{{ asset('assets/assets/images/logo_kecil.png') }}" alt="logo" /></a>
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="icon-menu"></span>
        </button>
    </div>
    <div class="navbar-menu-wrapper d-flex align-items-center">
        <ul class="navbar-nav navbar-nav-right">
            <li class="nav-item  d-none d-xl-inline-flex user-dropdown">
                <a class="nav-link" id="UserDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                    <img class="img-md img-xs rounded-circle"
                        src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=random"
                        alt="Profile image" style="margin-right: 10px;">
                    <span class="font-weight-normal">{{ auth()->user()->name }}</span>
                </a>
            </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
            data-toggle="offcanvas">
            <span class="icon-menu"></span>
        </button>
    </div>
</nav>
