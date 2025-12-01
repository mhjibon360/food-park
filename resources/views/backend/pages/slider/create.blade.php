@extends('backend.layouts.backend-master')
@section('title', 'add new slider')
@push('admin_style')
    <link rel="stylesheet" href="{{ asset('backend/assets/css/dropify.min.css') }}">
@endpush
@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">slider</h1>
        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-primary">
                        <form method="post" action="{{ route('admin.slider.store') }}" enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <div class="card-header d-flex items-center justify-content-between">
                                <h4 class=" text-capitalize ">create new slider</h4>
                                <a href="{{ route('admin.slider.index') }}" class="btn btn-primary text-capitalize ">
                                    <i class="fas fa-list-alt"></i> all slider</a>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='text' name='heading' />
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='text' name='title' />
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='textarea' name='details' />
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='offer' />
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='url' />
                                    </div>

                                    <div class="col-md-8 col-12">
                                        <x-backend.input type='file' class="dropify" name='bg_image'
                                            label='Background Image' data-default-file="" />
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <x-backend.input type='file' class="dropify" name='image' label='Image'
                                            data-default-file="" />
                                    </div>
                                </div>
                                <x-backend.input type='checkbox' name='status' value='active'
                                    label='Active (Uncheck to deactivate)' />
                            </div>
                            <div class="card-footer text-left">
                                <button type="submit" class="btn btn-icon icon-left btn-primary">
                                    <i class="far fa-check-circle"></i> submit</button>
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
    <script src="{{ asset('backend/assets/js/dropify.min.js') }}"></script>
    <script>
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
