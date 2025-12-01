@extends('backend.layouts.backend-master')
@section('title', 'add new resturent-category')
@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">resturent-category</h1>

        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-primary">
                        <form method="post" action="{{ route('admin.resturent-category.store') }}">
                            @csrf
                            @method('POST')
                            <div class="card-header d-flex items-center justify-content-between">
                                <h4 class=" text-capitalize ">create new resturent-category</h4>
                                <a href="{{ route('admin.resturent-category.index') }}"
                                    class="btn btn-primary text-capitalize ">
                                    <i class="fas fa-list-alt"></i> all resturent-category</a>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='text' name='name' />
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='select' name='show_at_tab'
                                            label='Show At Home page (Tab Filter)'>
                                            <option value="active">Yes</option>
                                            <option value="deacative">No</option>
                                        </x-backend.input>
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
