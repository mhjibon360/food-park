@extends('frontend.layouts.frontend-master')
@section('title', 'reset password')
@section('main')
    <!--BREADCRUMB START-->
    <section class="fp__breadcrumb" style="background: url({{ asset('frontend') }}/images/counter_bg.jpg);">
        <div class="fp__breadcrumb_overlay">
            <div class="container">
                <div class="fp__breadcrumb_text">
                    <h1>reset password</h1>
                    <ul>
                        <li><a href="{{ route('home.index') }}">home</a></li>
                        <li><a href="{{ route('register') }}">sign up</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!--BREADCRUMB END-->

    <!--SIGN UP START-->
    <section class="fp__signup" style="background: url({{ asset('frontend') }}/images/login_bg.jpg);">
        <div class="fp__signup_overlay pt_125 xs_pt_95 pb_100 xs_pb_70">
            <div class=" container">
                <div class="row wow fadeInUp" data-wow-duration="1s">
                    <div class="col-xxl-5 col-xl-6 col-md-9 col-lg-7 m-auto">
                        <div class="fp__login_area">
                            <h2 style="font-size: 18px; text-transform:lowercase;">Welcome back <h2
                                    style="font-size: 18px; text-transform:lowercase;color:color:tomato">
                                    {{ $request->email }}!</h2>
                            </h2>
                            <form method="POST" action="{{ route('password.store') }}">
                                @csrf
                                <!-- Password Reset Token -->
                                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                                <div class="row">
                                    <div class="col-xl-12">
                                        <x-frontend.input type='email' name='email' value='{{ $request->email }}' />
                                    </div>
                                    <div class="col-xl-12">
                                        <x-frontend.input type='password' name='password' />
                                    </div>
                                    <div class="col-xl-12">
                                        <x-frontend.input type='password' name='password_confirmation'
                                            label='confirm password' />
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="fp__login_imput">
                                            <button type="submit" class="common_btn">Reset Password</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--SIGN UP END-->
@endsection
