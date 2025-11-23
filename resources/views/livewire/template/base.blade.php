{{-- header --}}
@include('livewire.template.header')
{{-- end header --}}

<div class="container-scroller">
    <!-- navbar.html -->
    @include('livewire.template.navbar')
    <!-- end navbar -->

    <div class="container-fluid page-body-wrapper">
        <!-- sidebar.html -->
        @include('livewire.template.sidebar')
        <!-- end -->

        <div class="main-panel">
            <div class="content-wrapper">
                @if(Session::get('destroy'))
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    {{ Session::get('destroy') }}
                </div>
                @endif
                {{ $slot }}
            </div>
            <!-- content-wrapper ends -->

            <!-- partial:partials/_footer.html -->
            @include('livewire.template.footer')