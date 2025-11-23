<!DOCTYPE html>
<html lang="en">

<head>
    @livewireStyles

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Page Title' }}</title>

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/assets/vendors/simple-line-icons/css/simple-line-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/assets/vendors/flag-icon-css/css/flag-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/assets/vendors/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('assets/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/assets/vendors/jvectormap/jquery-jvectormap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/assets/vendors/daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/assets/vendors/chartist/chartist.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/assets/css/vertical-light-layout/style.css') }}">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map {
            height: 350px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    {{-- @include('livewire.template.header') --}}

    <div class="container-scroller">

        {{-- NAVBAR (ATAS) --}}
        @include('livewire.template.navbar')

        <div class="container-fluid page-body-wrapper">

            {{-- SIDEBAR --}}
            @include('livewire.template.sidebar')

            {{-- KONTEN --}}
            <div class="main-panel">
                <div class="content-wrapper">

                    {{-- FLASH MESSAGE / SESSION --}}
                    @include('livewire.template.session')

                    {{-- ISI HALAMAN LIVEWIRE --}}
                    {{ $slot }}

                </div>

                {{-- FOOTER --}}
                @include('livewire.template.footer')

            </div>
        </div>
    </div>

    @livewireScripts

    {{-- JS --}}
    <script src="{{ asset('assets/assets/vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('assets/assets/vendors/chart.js/chart.umd.js') }}"></script>
    <script src="{{ asset('assets/assets/vendors/jvectormap/jquery-jvectormap.min.js') }}"></script>
    <script src="{{ asset('assets/assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js') }}"></script>
    <script src="{{ asset('assets/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('assets/assets/vendors/moment/moment.min.js') }}"></script>
    <script src="{{ asset('assets/assets/vendors/daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ asset('assets/assets/vendors/chartist/chartist.min.js') }}"></script>
    <script src="{{ asset('assets/assets/vendors/progressbar.js/progressbar.min.js') }}"></script>
    <script src="{{ asset('assets/assets/js/jquery.cookie.js') }}"></script>

    <script src="{{ asset('assets/assets/js/off-canvas.js') }}"></script>
    <script src="{{ asset('assets/assets/js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('assets/assets/js/misc.js') }}"></script>
    <script src="{{ asset('assets/assets/js/settings.js') }}"></script>
    <script src="{{ asset('assets/assets/js/todolist.js') }}"></script>
    <script src="{{ asset('assets/assets/js/dashboard.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



    <!-- Leaflet JS -->
    <script src="/public/js/map-config.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @stack('scripts')

</body>

</html>