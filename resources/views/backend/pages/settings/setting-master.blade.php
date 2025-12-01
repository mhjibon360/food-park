@extends('backend.layouts.backend-master')
@section('title', 'admin dashboard')
@section('content')
    <section class="section">
        <div class="section-header">
            <div class="section-header-back">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
            </div>
            <h1>Settings</h1>
        </div>

        <div class="section-body">
            <h2 class="section-title">All About Settings</h2>
            <p class="section-lead">
                You can adjust all settings here
            </p>

            <div id="output-status"></div>
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h4>Manage To</h4>
                        </div>
                        <div class="card-body">
                            <ul class="nav nav-pills flex-column">

                                <li class="nav-item"><a href="{{ route('admin.general.setting') }}"
                                        class="nav-link {{ Route::currentRouteName() == 'admin.general.setting' ? 'active' : '' }}">General
                                        Site
                                        Settings</a></li>
                                <li class="nav-item"><a href="{{ route('admin.seo.setting') }}"
                                        class="nav-link {{ Route::currentRouteName() == 'admin.seo.setting' ? 'active' : '' }}"">SEO
                                        Settings</a></li>
                                <li class="nav-item"><a href="{{ route('admin.smtp.setting') }}"
                                        class="nav-link {{ Route::currentRouteName() == 'admin.smtp.setting' ? 'active' : '' }}"">SMTP
                                        Settings</a></li>

                                <li class="nav-item">
                                    <a href="{{ route('admin.paypal.setting') }}"
                                        class="nav-link {{ Route::currentRouteName() == 'admin.paypal.setting' ? 'active' : '' }}">Paypal
                                        Settings</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.stripe.setting') }}"
                                        class="nav-link {{ Route::currentRouteName() == 'admin.stripe.setting' ? 'active' : '' }}">stripe
                                        Settings</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.pusher.setting') }}"
                                        class="nav-link {{ Route::currentRouteName() == 'admin.pusher.setting' ? 'active' : '' }}">pusher
                                        Settings</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    @yield('setting_content')
                </div>
            </div>
        </div>
    </section>
@endsection
