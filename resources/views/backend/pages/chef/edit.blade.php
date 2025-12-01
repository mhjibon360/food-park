@extends('backend.layouts.backend-master')
@section('title', 'update chef')
@push('admin_style')
    <link rel="stylesheet" href="{{ asset('backend/assets/css/dropify.min.css') }}">
@endpush

@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">chef</h1>
        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-primary">
                        <form method="post" action="{{ route('admin.chef.update', $chef->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="card-header d-flex items-center justify-content-between">
                                <h4 class=" text-capitalize ">update chef</h4>
                                <a href="{{ route('admin.chef.index') }}" class="btn btn-primary text-capitalize ">
                                    <i class="fas fa-arrow-left"></i> Back Now</a>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='name' value="{{ $chef->name }}" />
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='designation'
                                            value="{{ $chef->designation }}" />
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='text' name='facebook' value="{{ $chef->facebook }}" />
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='text' name='instagram' value="{{ $chef->instagram }}" />
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='text' name='twitter' value="{{ $chef->twitter }}" />
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='text' name='behance' value="{{ $chef->behance }}" />
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='text' name='behance' value="{{ $chef->behance }}" />
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='select' name='show_at_home' label='Show At Home Page'>
                                            <option value="1" @selected($chef->show_at_home === 1)>Yes</option>
                                            <option value="0" @selected($chef->show_at_home === 0)>No</option>
                                        </x-backend.input>
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <x-backend.input type='file' class="dropify" name='image' label='Image'
                                            data-default-file="{{ asset($chef->image) }}" />
                                    </div>
                                </div>
                                <x-backend.input type='checkbox' name='status' value='active' :checked="$chef->status == 'active'"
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
