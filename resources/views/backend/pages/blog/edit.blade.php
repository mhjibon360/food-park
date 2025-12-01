@extends('backend.layouts.backend-master')
@section('title', 'add new blog')
@push('admin_style')
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/summernote/summernote-bs4.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/dropify.min.css') }}">
@endpush

@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">blog</h1>
        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-primary">
                        <form method="post" action="{{ route('admin.blog.update', $blog->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="card-header d-flex items-center justify-content-between">
                                <h4 class=" text-capitalize ">create new blog</h4>
                                <a href="{{ route('admin.blog.index') }}" class="btn btn-primary text-capitalize ">
                                    <i class="fas fa-list-alt"></i> all blog</a>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='text' name='title' label='blog post title'
                                            value="{{ $blog->title }}" />
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='select' class="select2" name='category_id'
                                            label='Food Category Type'>
                                            <option value="" selected disabled>--select food
                                                category--</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}" @selected($category->id == $blog->category_id)>
                                                    {{ $category->name }}</option>
                                            @endforeach
                                        </x-backend.input>
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='textarea' name='details' class="summernote"
                                            value="{!! $blog->details !!}" label='blog post details' />
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='select' class="select2" name='tags[]' multiple
                                            label='Blog Tags(you can choose multiple one)'>
                                            {{-- <option value="" selected disabled>--select tag --</option> --}}
                                            @foreach ($tags as $tag)
                                                <option value="{{ $tag->id }}" @selected(in_array($tag->id, $blog->tags->pluck('id')->toArray()))>
                                                    {{ $tag->name }}</option>
                                            @endforeach
                                        </x-backend.input>
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='file' class="dropify" name='thumbnail'
                                            label='Food Thumbnail Image(Default preview Photo)'
                                            data-default-file="{{ asset($blog->thumbnail) }}" />
                                    </div>
                                </div>
                                <x-backend.input type='checkbox' name='status' value='active' :checked="$blog->status == 'active'"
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
    <script src="{{ asset('backend/assets/modules/select2/dist/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('backend/assets/modules/summernote/summernote-bs4.js') }}"></script>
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
