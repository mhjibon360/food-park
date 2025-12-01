@extends('backend.layouts.backend-master')
@section('title', 'admin change password')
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
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-danger">
                        <form method="post" action="{{ route('admin.password.update') }}">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="id" value="{{ Auth::user()->id }}">

                            <div class="card-header">
                                <h4 class=" text-capitalize ">change password</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='password' name='password' value="" />
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='password' name='new_password' value="" />
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='password' name='confirm_password' value="" />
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
