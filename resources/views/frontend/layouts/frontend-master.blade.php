<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no, target-densityDpi=device-dpi" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FoodPark || @yield('title')</title>
    <link rel="icon" type="image/png" href="{{ asset('frontend') }}/images/favicon.png">
    <link rel="stylesheet" href="{{ asset('frontend') }}/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/css/spacing.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/css/slick.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/css/nice-select.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/css/venobox.min.css">
    {{-- <link rel="stylesheet" href="{{ asset('frontend') }}/css/animate.css"> --}}
    <link rel="stylesheet" href="{{ asset('frontend') }}/css/jquery.exzoom.css">

    <link rel="stylesheet" href="{{ asset('frontend') }}/css/style.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/css/responsive.css">
    @stack('front_style')
    @vite(['resources/js/app.js'])
    @routes()
    <!-- <link rel="stylesheet" href="{{ asset('frontend') }}/css/rtl.css"> -->
</head>

<body>
    <div id="premiumLoader" class="premiumLoader d-none">
        <span class="loader"></span>
    </div>

    <!--hader tiwth header top bar-->
    @include('frontend.layouts.inc.header')

    @include('frontend.layouts.inc.sidebar-minicart')
    <!--cart sidebar modal-->
    <div class="fp__reservation">
        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Book a Table</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form class="fp__reservation_form">
                            <input class="reservation_input" type="text" placeholder="Name">
                            <input class="reservation_input" type="text" placeholder="Phone">
                            <input class="reservation_input" type="date">
                            <select class="reservation_input" id="select_js">
                                <option value="">select time</option>
                                <option value="">08.00 am to 09.00 am</option>
                                <option value="">10.00 am to 11.00 am</option>
                                <option value="">12.00 pm to 01.00 pm</option>
                                <option value="">02.00 pm to 03.00 pm</option>
                                <option value="">04.00 pm to 05.00 pm</option>
                            </select>
                            <select class="reservation_input" id="select_js2">
                                <option value="">select person</option>
                                <option value="">1 person</option>
                                <option value="">2 person</option>
                                <option value="">3 person</option>
                                <option value="">4 person</option>
                                <option value="">5 person</option>
                            </select>
                            <button type="submit">book table</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--cart sidebar modal end-->

    <!-- Product quick view -->
    <div class="fp__cart_popup">
        <div class="modal fade" id="cartModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" id="modal_content">

                </div>
            </div>
        </div>
    </div>
    <!--   Product quick view end-->

    @yield('main')

    <!--footer-->
    @include('frontend.layouts.inc.footer')




    <!--jquery library js-->
    <script src="{{ asset('frontend') }}/js/jquery-3.6.0.min.js"></script>
    <!--bootstrap js-->
    <script src="{{ asset('frontend') }}/js/bootstrap.bundle.min.js"></script>
    <!--font-awesome js-->
    <script src="{{ asset('frontend') }}/js/Font-Awesome.js"></script>
    <!-- slick slider -->
    <script src="{{ asset('frontend') }}/js/slick.min.js"></script>
    <!-- isotop js -->
    <script src="{{ asset('frontend') }}/js/isotope.pkgd.min.js"></script>
    <!-- simplyCountdownjs -->
    <script src="{{ asset('frontend') }}/js/simplyCountdown.js"></script>
    <!-- counter up js -->
    <script src="{{ asset('frontend') }}/js/jquery.waypoints.min.js"></script>
    <script src="{{ asset('frontend') }}/js/jquery.countup.min.js"></script>
    <!-- nice select js -->
    <script src="{{ asset('frontend') }}/js/jquery.nice-select.min.js"></script>
    <!-- venobox js -->
    <script src="{{ asset('frontend') }}/js/venobox.min.js"></script>
    <!-- sticky sidebar js -->
    <script src="{{ asset('frontend') }}/js/sticky_sidebar.js"></script>
    <!-- wow js -->
    {{-- <script src="{{ asset('frontend') }}/js/wow.min.js"></script> --}}
    <!-- ex zoom js -->
    <script src="{{ asset('frontend') }}/js/jquery.exzoom.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>



    <!--main/custom js-->
    <script src="{{ asset('frontend') }}/js/main.js"></script>
    <script src="{{ asset('frontend') }}/js/global.js"></script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>

    @stack('front_script')

</body>

</html>
