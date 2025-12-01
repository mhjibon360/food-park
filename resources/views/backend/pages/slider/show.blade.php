@extends('backend.layouts.backend-master')
@section('title', 'show slider details')
@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">slider</h1>
        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-danger">
                        <div class="card-header d-flex items-center justify-content-between">
                            <h4 class=" text-capitalize ">Detils of slider</h4>
                            <a href="{{ route('admin.slider.index') }}" class="btn btn-dark text-capitalize ">
                                <i class="fas fa-arrow-left"></i> Go Back</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped w-full">
                                    <tbody>
                                        <tr>
                                            <td>Title</td>
                                            <td>{{ $slider->title }}</td>
                                        </tr>
                                        <tr>
                                            <td>Heading</td>
                                            <td>{{ $slider->heading }}</td>
                                        </tr>
                                        <tr>
                                            <td>Offer</td>
                                            <td>{{ $slider->offer }}</td>
                                        </tr>
                                        <tr>
                                            <td>Details</td>
                                            <td>{{ $slider->details }}</td>
                                        </tr>
                                        <tr>
                                            <td>Link(url)</td>
                                            <td>{{ $slider->url }}</td>
                                        </tr>
                                        <tr>
                                            <td>Status</td>
                                            <td>
                                                @if ($slider->status === 'active')
                                                    <div class="badge badge-success">Active</div>
                                                @else
                                                    <div class="badge badge-danger">Deactive</div>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Created Time</td>
                                            <td>{{ $slider->created_at->format('d M Y') }} |
                                                {{ $slider->created_at->diffForHumans() }}</td>
                                        </tr>
                                        <tr>
                                            <td>Last Updated Time</td>
                                            <td>{{ $slider->updated_at->format('d M Y') }} |
                                                {{ $slider->updated_at->diffForHumans() }}</td>
                                        </tr>
                                        <tr>
                                            <td>Background Image</td>
                                            <td>
                                                <img alt="image" src="{{ asset($slider->bg_image) }}" class=""
                                                    style="height: 400px;width:400px;object-fit:cover;"
                                                    class=" img-fluid img-thumbnail" data-toggle="tooltip" title="bg image">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Image</td>
                                            <td>
                                                <img alt="image" src="{{ asset($slider->image) }}"
                                                    class=" img-fluid img-thumbnail"
                                                    style="height: 400px;width:400px;object-fit:cover;"
                                                    data-toggle="tooltip" title="bg image">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
