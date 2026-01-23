<header>
    {{-- navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #3E5F44;">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('assets/assets/images/logo-presensi.png') }}" width="65%" height="25%">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02"
                aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link text-light" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light" href="#features">features</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Background image -->
    <div class="p-5 text-center bg-image" style="
        background-image:linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.6)),
        url('https://png.pngtree.com/background/20230427/original/pngtree-tall-buildings-against-the-sky-over-miami-picture-image_2497608.jpg');
        height: 450px;
        margin-top: 58px;
        background-repeat:no-repeat;
        background-size:cover;" id="home">
        <div class="d-flex justify-content-center align-items-center h-100">
            <div class="d-flex justify-content-center align-items-center h-100">
                <div class="text-white">
                    <h1 class="mb-3">Selamat Datang!</h1>
                    <h4 class="mb-3">Silahkan absen terlebih dahulu sebelum masuk kantor</h4>
                    <a data-mdb-ripple-init class="btn btn-outline-light btn-lg" href="{{ route('login') }}"
                        role="button">login untuk
                        absen</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Background image -->
</header>
