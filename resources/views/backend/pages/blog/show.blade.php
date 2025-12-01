@extends('backend.layouts.backend-master')
@section('title', 'show blog details')
@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">blog</h1>
        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-danger">
                        <div class="card-header d-flex items-center justify-content-between">
                            <h4 class=" text-capitalize ">Detils of blog</h4>
                            <a href="{{ route('admin.blog.index') }}" class="btn btn-dark text-capitalize ">
                                <i class="fas fa-arrow-left"></i> Go Back</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped w-full">
                                    <tbody>
                                        <tr>
                                            <td>Thumbnail</td>
                                            <td>
                                                <img alt="image" src="{{ asset($blog->thumbnail) }}"
                                                    class=" img-fluid img-thumbnail"
                                                    style="height: 100px;width:100px;object-fit:cover;"
                                                    data-toggle="tooltip" title="bg image">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Title</td>
                                            <td>{{ $blog->title }}</td>
                                        </tr>
                                        <tr>
                                            <td>Slug</td>
                                            <td>{{ $blog->slug }}</td>
                                        </tr>
                                        <tr>
                                            <td>Category</td>
                                            <td><span class="badge badge-primary">{{ $blog->category->name }}</span></td>
                                        </tr>
                                        <tr>
                                            <td>Tags</td>
                                            <td>
                                                @foreach ($blog->tags as $tag)
                                                    <span class="badge badge-dark">{{ $tag->name }}</span>
                                                @endforeach
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Author</td>
                                            <td>
                                                {{ $blog->user->name }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Status</td>
                                            <td>
                                                @if ($blog->status === 'active')
                                                    <div class="badge badge-success">Active</div>
                                                @else
                                                    <div class="badge badge-danger">Deactive</div>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Created Time</td>
                                            <td>
                                                @if ($blog->created_at)
                                                    {{ $blog->created_at->format('d M Y') }} |
                                                    {{ $blog->created_at->diffForHumans() }}
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Last Updated Time</td>
                                            <td>
                                                @if ($blog->updated_at)
                                                    {{ $blog->updated_at->format('d M Y') }} |
                                                    {{ $blog->updated_at->diffForHumans() }}
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
        </div>
    </section>
@endsection
