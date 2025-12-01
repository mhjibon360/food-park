@extends('backend.layouts.backend-master')
@section('title', 'add new blog-tag')
@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">blog-tag</h1>

        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-primary">
                        <form method="post" action="{{ route('admin.blog-tag.update', $blog_tag->id) }}">
                            @csrf
                            @method('PUT')
                            <div class="card-header d-flex items-center justify-content-between">
                                <h4 class=" text-capitalize ">create new blog-tag</h4>
                                <a href="{{ route('admin.blog-tag.index') }}" class="btn btn-primary text-capitalize ">
                                    <i class="fas fa-list-alt"></i> all blog-tag</a>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='text' name='name' value='{{ $blog_tag->name }}' />
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='text' name='slug' value='{{ $blog_tag->slug }}' />
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='select' name='popular_tag'>
                                            <option value="1" @selected($blog_tag->popular_tag == '1')>Yes</option>
                                            <option value="0" @selected($blog_tag->popular_tag == '0')>No</option>
                                        </x-backend.input>
                                    </div>
                                </div>
                                <x-backend.input type='checkbox' name='status' value='active' :checked="$blog_tag->status == 'active'"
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
