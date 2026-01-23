<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presensi Karyawan</title>
    <link rel="shortcut icon" href="{{ asset('assets/assets/images/logo-presensi.png') }}" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    {{-- header --}}
    <header>
        {{-- navbar --}}
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #3E5F44;">
            <div class="container">
                <a class="navbar-brand" href="#">
                    <img src="{{ asset('assets/assets/images/logo-presensi.png') }}" width="65%" height="25%">
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false"
                    aria-label="Toggle navigation">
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
    {{-- end --}}


    {{-- section about --}}
    <section class="py-5 px-2" id="about" style="background-color: #E8FFD7">
        <div class="container">
            <h1 class="fw-bold mb-3 text-center" style="text-decoration:underline #5E936C; letter-spacing:5px;">About
            </h1>
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0 text-center">
                    <img class="img-fluid rounded" src="{{ asset('assets/assets/images/about.png') }}" style="
                        max-width: 90%;
                        height: 600px;
                        object-fit:cover;">
                </div>
                <div class="col-lg-6">
                    <p class="lh-lg">
                        Aplikasi Presensi Karyawan ini dibuat untuk mempermudah proses absensi
                        menggunakan teknologi digital. Tidak perlu lagi tanda tangan manual
                        atau mengisi form kehadiran, cukup melakukan presensi secara online
                        melalui perangkat masing-masing.
                    </p>
                    <p class="lh-lg">
                        Selain itu, admin dapat melihat laporan kehadiran, mengelola data karyawan,
                        dan memantau aktivitas presensi secara real-time. Sistem ini membantu
                        perusahaan bekerja lebih cepat, efektif, dan profesional.
                    </p>

                </div>
            </div>
        </div>
    </section>
    {{-- end --}}

    {{-- section features --}}
    <section class="py-5" style="background-color:#5E936C;" id="features">
        <div class="container">
            <h1 class="fw-bold mb-5 text-center" style="text-decoration:underline #E8FFD7; letter-spacing:5px;">
                Features</h1>

            <div class="row g-4">

                <!-- Card 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card shadow-sm h-100 border-0">
                        <div class="card-body text-center">
                            <span class="d-inline-block mb-3" style="font-size: 40px;">📱</span>
                            <h4 class="fw-bold mb-3">Mudah Digunakan</h4>
                            <p class="card-text">
                                Aplikasi dapat digunakan di berbagai perangkat — HP, laptop, atau tablet, tanpa
                                instalasi tambahan.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card shadow-sm h-100 border-0">
                        <div class="card-body text-center">
                            <span class="d-inline-block mb-3" style="font-size: 40px;">⚡️</span>
                            <h4 class="fw-bold mb-3">Presensi Lebih Cepat</h4>
                            <p class="card-text">
                                Karyawan dapat melakukan absensi hanya dalam beberapa detik,
                                cukup login dan klik tombol presensi.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card shadow-sm h-100 border-0">
                        <div class="card-body text-center">
                            <span class="d-inline-block mb-3" style="font-size: 40px;">⏱</span>
                            <h4 class=" fw-bold mb-3">Laporan Real-Time</h4>
                            <p class="card-text">
                                Admin dapat melihat data kehadiran secara langsung,
                                lengkap dengan detail waktu dan status presensi.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>
    {{-- end--}}

    {{-- footer --}}
    <footer class="text-center text-lg-start" style="background-color: #3E5F44;">
        <div class="container">
            <div class="row">
                <div class="col-6 py-3">
                    <div class="container py-5">
                        <img src="{{ asset('assets/assets/images/logo-presensi.png') }}" alt="" width="20%"
                            height="15%">
                        <p class="text-light text-lg"><strong>Email :</strong> officelink2025@gmail.com</p>
                        <p class="text-light"><strong>No :</strong>+627892347</p>
                        <p class="text-light"><strong>Alamat :</strong> Jl. Raya Dayeuh, Sukanegara, Kec. Jonggol,
                            Kabupaten Bogor, Jawa Barat 16830</p>
                    </div>
                </div>
                <div class="col-6 px-5 py-5">
                    <div class="embed-map-fixed">
                        <div class="embed-map-container"><iframe class="embed-map-frame" frameborder="0" scrolling="no"
                                marginheight="0" marginwidth="0"
                                src="https://maps.google.com/maps?width=500&height=250&hl=en&q=politeknik%20idn%20bogor&t=h&z=18&ie=UTF8&iwloc=B&output=embed"></iframe><a
                                href="https://sprunkiretake.net"
                                style="font-size:2px!important;color:gray!important;position:absolute;bottom:0;left:0;z-index:1;max-height:1px;overflow:hidden">sprunki
                                retake</a></div>
                        <style>
                            .embed-map-fixed {
                                position: relative;
                                text-align: right;
                                width: 500px;
                                height: 250px;
                            }

                            .embed-map-container {
                                overflow: hidden;
                                background: none !important;
                                width: 500px;
                                height: 250px;
                            }

                            .embed-map-frame {
                                width: 500px !important;
                                height: 250px !important;
                            }
                        </style>
                    </div>
                </div>
            </div>
        </div>
        <!-- Copyright -->
        <div class="text-center text-white p-3" style="background-color: rgba(0, 0, 0, 0.2);">
            <p>&copy; 2025 Office Link - Made by watashi</p>
        </div>
        <!-- Copyright -->
    </footer>
    {{-- end --}}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
