<!--=============================
        FOOTER START
    ==============================-->
<footer>
    <div class="footer_overlay pt_100 xs_pt_70 pb_100 xs_pb_70">
        <div class="container wow fadeInUp" data-wow-duration="1s">
            <div class="row justify-content-between">
                <div class="col-lg-4 col-sm-8 col-md-6">
                    <div class="fp__footer_content">
                        <a class="footer_logo" href="{{ route('home.index') }}">
                            <img src="{{ config('settings.site_logo') }}" alt="{{ config('settings.site_name') }}"
                                class="img-fluid w-100">
                        </a>
                        <span>{{ config('settings.site_title') }}
                        </span>
                        <p class="info"><i class="far fa-map-marker-alt"></i> {{ config('settings.site_address') }}
                        </p>
                        <a class="info" href="callto:{{ config('settings.site_phone') }}"><i
                                class="fas fa-phone-alt"></i>
                            {{ config('settings.site_phone') }}
                        </a>
                        <a class="info" href="mailto:{{ config('settings.site_email') }}"><i
                                class="fas fa-envelope"></i>
                            {{ config('settings.site_email') }}</a>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-4 col-md-6">
                    <div class="fp__footer_content">
                        <h3>{{ __('Short Link') }}</h3>
                        <ul>
                            <li><a href="{{ route('home.index') }}">Home</a></li>
                            <li><a href="{{ route('about') }}">About Us</a></li>
                            <li><a href="{{ route('contact') }}">Contact Us</a></li>
                            <li><a href="{{ route('chef') }}">Chef</a></li>
                            <li><a href="{{ route('blog') }}">blog</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-4 col-md-6 order-sm-4 order-lg-3">
                    <div class="fp__footer_content">
                        <h3>Help Link</h3>
                        <ul>
                            @if (Auth::check())
                                <li><a href="#">Dashboard</a></li>
                            @else
                                <li><a href="{{ route('login') }}">Login</a></li>
                                <li><a href="{{ route('register') }}">Register</a></li>
                            @endif
                            <li><a href="{{ route('my.cart') }}">Cart</a></li>
                            <li><a href="{{ route('add.wishlist') }}">Wishlist</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-8 col-md-6 order-lg-4">
                    <div class="fp__footer_content">
                        <div class="fp__footer_social_link">
                            <h5>follow us:</h5>
                            <ul class="d-flex flex-wrap">
                                <li><a href="{{ config('settings.site_facebook') }}"><i
                                            class="fab fa-facebook-f"></i></a></li>
                                <li><a href="{{ config('settings.site_linkedin') }}"><i
                                            class="fab fa-linkedin-in"></i></a></li>
                                <li><a href="{{ config('settings.site_twitter') }}"><i class="fab fa-twitter"></i></a>
                                </li>
                                <li><a href="{{ config('settings.site_behance') }}"><i class="fab fa-behance"></i></a>
                                </li>
                                <li><a href="{{ config('settings.site_instagram') }}"><i
                                            class="fab fa-instagram"></i></a></li>
                                <li><a href="{{ config('settings.site_google') }}"><i
                                            class="fab fa-google-plus-g"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="fp__footer_bottom d-flex flex-wrap">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="fp__footer_bottom_text d-flex flex-wrap justify-content-between">
                        <p>{!! config('settings.site_copyright') !!}</p>
                        <ul class="d-flex flex-wrap">
                            <li><a href="{{ route('home.index') }}">FAQs</a></li>
                            <li><a href="{{ route('checkout') }}">payment</a></li>
                            <li><a href="{{ route('dashboard') }}">settings</a></li>
                            </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!--=============================
        FOOTER END
    ==============================-->


<!--=============================
        SCROLL BUTTON START
    ==============================-->
<div class="fp__scroll_btn">
    go to top
</div>
<!--=============================
        SCROLL BUTTON END
    ==============================-->
