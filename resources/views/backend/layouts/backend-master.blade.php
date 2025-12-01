<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>food park | @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/fontawesome/css/all.min.css') }}">
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('backend/assets/css/nprogress.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/izitoast/css/iziToast.min.css') }}">

    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('backend') }}/assets/css/style.css">
    <link rel="stylesheet" href="{{ asset('backend') }}/assets/css/components.css">
    @routes
    @stack('admin_style')
    @vite(['resources/js/app.js'])
</head>

<body>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            @include('backend.layouts.inc.top-nav')
            @include('backend.layouts.inc.side-nav')

            <!-- Main Content -->
            <div class="main-content">
                @yield('content')
            </div>
            @include('backend.layouts.inc.footer')
        </div>
    </div>

    <!-- General JS Scripts -->
    <script src="{{ asset('backend') }}/assets/modules/jquery.min.js"></script>
    <script src="{{ asset('backend') }}/assets/modules/popper.js"></script>
    <script src="{{ asset('backend') }}/assets/modules/tooltip.js"></script>
    <script src="{{ asset('backend') }}/assets/modules/bootstrap/js/bootstrap.min.js"></script>
    <script src="{{ asset('backend') }}/assets/modules/nicescroll/jquery.nicescroll.min.js"></script>
    <script src="{{ asset('backend') }}/assets/js/stisla.js"></script>

    <!-- JS Libraies -->
    <script src="{{ asset('backend/assets/js/nprogress.min.js') }}"></script>
    <script src="{{ asset('backend/assets/modules/izitoast/js/iziToast.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/page/modules-toastr.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>

    <!-- Template JS File -->
    <script src="{{ asset('backend') }}/assets/js/scripts.js"></script>
    <script src="{{ asset('backend') }}/assets/js/custom.js"></script>

    <script>
        function showToast(type, message, title = '') {
            iziToast.show({
                title: title,
                message: message,
                position: 'topRight',
                color: type === 'success' ? 'green' : type === 'error' ? 'red' : type === 'info' ? 'blue' :
                    'orange',
                icon: type === 'success' ? 'fa fa-check-circle' : type === 'error' ? 'fa fa-times-circle' : type ===
                    'info' ? 'fa fa-info-circle' : 'fa fa-exclamation-triangle',
                timeout: 5000,
                progressBar: true,
                close: true,
            });
        }

        @if (session('toast'))
            let toast = @json(session('toast'));
            showToast(toast.type, toast.message, toast.title);
        @endif

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>

    @stack('admin_script')
</body>

</html>
