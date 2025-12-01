{{-- <x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout> --}}

@extends('frontend.layouts.frontend-master')
@section('title', 'verify email')
@section('main')
    <!--====BREADCRUMB START====-->
    <section class="fp__breadcrumb" style="background: url({{ asset('frontend') }}/images/counter_bg.jpg);">
        <div class="fp__breadcrumb_overlay">
            <div class="container">
                <div class="fp__breadcrumb_text">
                    <h1>verify email</h1>
                    <ul>
                        <li><a href="{{ route('home.index') }}">home</a></li>
                        <li><a href="{{ route('password.request') }}">forgot password</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!--====BREADCRUMB END====-->


    <!--FORGOT PASSWORD START-->
    <section class="fp__signin" style="background: url({{ asset('frontend') }}/images/login_bg.jpg);">
        <div class="fp__signin_overlay pt_125 xs_pt_95 pb_100 xs_pb_70">
            <div class="container">
                <div class="row wow fadeInUp" data-wow-duration="1s">
                    <div class="col-xxl-5 col-xl-6 col-md-9 col-lg-7 m-auto">
                        <div class="fp__login_area">
                            <div class=" my-2">
                                Thanks for signing up! Before getting started, could you verify your email address by
                                clicking on the link we just emailed to you? If you didn't receive the email, we will gladly
                                send you another.
                            </div>

                            @if (Session::has('status'))
                                <div class="alert alert-primary" role="alert">
                                    {{ Session::get('status') }}
                                </div>
                            @endif


                            <div class="create_account d-flex justify-content-between align-items-center">
                                <form action="{{ route('verification.send') }}" method="post"
                                    style="display: inline-block">
                                    @csrf
                                    <button class=" common_btn text-capitalize">resend verification email</button>
                                </form>

                                <form action="{{ route('logout') }}" method="post" style="display: inline-block">
                                    @csrf
                                    <a href="{{ route('logout') }}" class="  text-capitalize" style="color: #F86F03"
                                        onclick="event.preventDefault();this.closest('form').submit();">logout</a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--FORGOT PASSWORD END-->

@endsection
