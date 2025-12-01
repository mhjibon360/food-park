@extends('backend.layouts.backend-master')
@section('title', 'update advertisement')
@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">advertisement</h1>
        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-primary">
                        <form method="post" action="{{ route('admin.advertisement.update', $advertisement->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="card-header d-flex items-center justify-content-between">
                                <h4 class=" text-capitalize ">create new advertisement</h4>
                                <a href="{{ route('admin.advertisement.index') }}" class="btn btn-primary text-capitalize ">
                                    <i class="fas fa-list-alt"></i> all advertisement</a>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='text' name='title'
                                            value='{{ $advertisement->title }}' />
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='text' name='details'
                                            value='{{ $advertisement->details }}' />
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='file' class="dropify" name='image'
                                            label='Advertisement Image'
                                            data-default-file="{{ asset($advertisement->image) }}" />
                                    </div>
                                </div>
                                <x-backend.input type='checkbox' name='status' value='active' :checked="$advertisement->status == 'active'"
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
