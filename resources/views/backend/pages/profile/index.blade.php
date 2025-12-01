@extends('backend.layouts.backend-master')
@section('title', 'admin profile')
@push('admin_style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.12.4/build/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/dropify.min.css') }}">
    <style>
        .iti {
            display: block !important;
        }
    </style>
@endpush
@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">Profile</h1>
        </div>
        <div class="section-body">
            <h2 class="section-title">Hi, {{ Auth::user()->name }}
                !</h2>
            <p class="section-lead">
                Change information about yourself on this page.
            </p>

            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-5">
                    <div class="card profile-widget">
                        <div class="profile-widget-header">
                            <img alt="{{ Auth::user()->name }}"
                                src="{{ isset(Auth::user()->photo) ? asset(Auth::user()->photo) : Avatar::create(Auth::user()->name)->toBase64() }}"
                                class="rounded-circle profile-widget-picture" />
                            <div class="profile-widget-items">
                                <div class="profile-widget-item">
                                    <div class="profile-widget-item-label">Joining</div>
                                    <div class="profile-widget-item-value">{{ Auth::user()->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                <div class="profile-widget-item">
                                    <div class="profile-widget-item-label">Your Products</div>
                                    <div class="profile-widget-item-value">0K</div>
                                </div>
                            </div>
                        </div>
                        <div class="profile-widget-description">
                            <div class="profile-widget-name">
                                {{ Auth::user()->name }}

                                <div class="text-muted d-inline font-weight-normal">
                                    <div class="slash"></div>
                                    {{ Auth::user()->username }}
                                </div>
                                <p>Email: {{ Auth::user()->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-7">
                    <div class="card  card-primary">
                        <form method="post" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="id" value="{{ Auth::user()->id }}">

                            <div class="card-header">
                                <h4 class=" text-capitalize ">Edit Profile</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='name' value="{{ Auth::user()->name }}" />
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='email' name='email' value="{{ Auth::user()->email }}" />
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='username'
                                            value="{{ Auth::user()->username }}" />
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='designation'
                                            value="{{ Auth::user()->designation }}" />
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='address'
                                            value="{{ Auth::user()->address }}" />
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='phone' value="{{ Auth::user()->phone }}" />
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='file' class="dropify" name='photo'
                                            data-default-file="{{ asset(Auth::user()->photo) }}" />
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-left">
                                <button type="submit" class="btn btn-icon icon-left btn-primary">
                                    <i class="far fa-check-circle"></i> Update</button>
                                <a href="{{ route('admin.profile.edit') }}" class="btn btn-icon icon-left btn-danger">
                                    <i class="fas fa-ban"></i> Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('admin_script')
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.12.4/build/js/intlTelInput.min.js"></script>
    <script src="{{ asset('backend/assets/js/dropify.min.js') }}"></script>
    <script>
        const input = document.querySelector("#phone");
        window.intlTelInput(input, {
            loadUtils: () => import("https://cdn.jsdelivr.net/npm/intl-tel-input@25.12.4/build/js/utils.js"),
        });

        $(".dropify").dropify({
            messages: {
                default: "Drag and drop a file here or click",
                replace: "Drag and drop or click to replace",
                remove: "Remove",
                error: "Ooops, something wrong happended.",
            },
        });
    </script>
@endpush
