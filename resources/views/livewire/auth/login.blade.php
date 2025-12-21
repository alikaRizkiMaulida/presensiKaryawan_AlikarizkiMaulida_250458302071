<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login Page</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('assets/assets/vendors/simple-line-icons/css/simple-line-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/assets/vendors/flag-icon-css/css/flag-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/assets/vendors/css/vendor.bundle.base.css') }}">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="{{ asset('assets/assets/css/vertical-light-layout/style.css') }}">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="{{ asset('assets/assets/images/favicon.png') }}" />
</head>

<body>
    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper d-flex align-items-center auth bg-dark-subtle" style="
        background-image:linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.6)),
        url('https://png.pngtree.com/background/20230427/original/pngtree-tall-buildings-against-the-sky-over-miami-picture-image_2497608.jpg');

        background-repeat:no-repeat;
        background-size:cover;

    ">
                <div class="row flex-grow">
                    <div class="col-lg-4 mx-auto">
                        <div class="auth-form-dark text-left p-5 rounded">
                            <div class="brand-logo d-sm-flex">
                                <img src="{{ asset('assets/assets/images/logo-presensi.png') }}">
                            </div>
                            <h3>Login Presensi</h3>
                            <h6 class="font-dark">Silahkan masukan data email dan password anda</h6>
                            <form class="pt-3" wire:submit.prevent="login">
                                <div class="form-group input-group flex-nowrap">
                                    <span class="input-group-text bg-success" id="addon-wrapping">📧</span>
                                    <input type="email" wire:model="email"
                                        class="form-control form-control-lg @error('email') is-invalid @enderror"
                                        id="exampleInputEmail1" placeholder="enter email" aria-label="Username"
                                        aria-describedby="addon-wrapping" @error('email') is-invalid @enderror>
                                    @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                                </div>
                                <div class="form-group input-group flex-nowrap">
                                    <span class="input-group-text bg-success" id="addon-wrapping">🔐</span>
                                    <input type="password" wire:model="password"
                                        class="form-control form-control-lg @error('password') is-invalid @enderror"
                                        id="exampleInputPassword1" placeholder="Password" aria-label="Username"
                                        aria-describedby="addon-wrapping">
                                    @error('password') <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mt-3">
                                    <button type="submit"
                                        class="btn d-grid btn-success btn-lg font-weight-medium auth-form-btn">Login</button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- content-wrapper ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="{{ asset('assets/assets/vendors/js/vendor.bundle.base.js') }}"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="{{ asset('assets/assets/js/off-canvas.js') }}"></script>
    <script src="{{ asset('assets/assets/js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('assets/assets/js/misc.js') }}"></script>
    <script src="{{ asset('assets/assets/js/settings.js') }}"></script>
    <script src="{{ asset('assets/assets/js/todolist.js') }}"></script>
    <!-- endinject -->
</body>

</html>