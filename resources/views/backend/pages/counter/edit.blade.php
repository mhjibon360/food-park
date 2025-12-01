@extends('backend.layouts.backend-master')
@section('title', 'update counter')
@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">counter</h1>

        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-primary">
                        <form method="post" action="{{ route('admin.counter.update', $counter->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="card-header d-flex items-center justify-content-between">
                                <h4 class=" text-capitalize ">update counter</h4>
                                <a href="{{ route('admin.counter.index') }}" class="btn btn-primary text-capitalize ">
                                    <i class="fas fa-list-alt"></i> all counter</a>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='text' name='icon' value="{{ $counter->icon }}" />
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='number' value="{{ $counter->number }}" />
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='title' value="{{ $counter->title }}" />
                                    </div>
                                </div>
                                <x-backend.input type='checkbox' name='status' value='active' :checked="$counter->status == 'active'"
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
