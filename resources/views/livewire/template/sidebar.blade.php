<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        {{-- <div class="brand-logo">
            <img src="#">
        </div> --}}
        <li class="nav-item nav-profile">
            <a href="#" class="nav-link">
                <div class="profile-image">
                    <img class="img-xs rounded-circle" src="{{ asset('assets/assets/images/faces/face8.jpg') }}"
                        alt="profile image">
                    <div class="dot-indicator bg-success"></div>
                </div>
                <div class="text-wrapper">
                    <p class="profile-name">{{ Auth()->user()->name }}</p>
                    <p class="designation">{{ Auth()->user()->role }}</p>
                </div>

            </a>
        </li>

        @if (Auth::user()->role === 'admin')
        @include('livewire.template.menu.admin')
        @elseif (Auth::user()->role === 'karyawan')
        @include('livewire.template.menu.karyawan')
        @endif

        <br><br><br>
        <li class="nav-item">
            <form method="POST" class="nav-link" action="{{ route('logout') }}">
                {{-- <a class="nav-link" href="{{ route('logout') }}"> --}}
                    @csrf
                    <button type="submit" class="menu-title bg-transparent border-0 p-0 m-0">Logout</button>
                    <i class="icon-logout menu-icon"></i>
                    {{-- </a> --}}
            </form>
        </li>

    </ul>
</nav>