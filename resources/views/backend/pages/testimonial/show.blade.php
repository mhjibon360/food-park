@extends('backend.layouts.backend-master')
@section('title', 'show testimonial details')
@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">testimonial</h1>
        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-danger">
                        <div class="card-header d-flex items-center justify-content-between">
                            <h4 class=" text-capitalize ">Detils of testimonial</h4>
                            <a href="{{ route('admin.testimonial.index') }}" class="btn btn-dark text-capitalize ">
                                <i class="fas fa-arrow-left"></i> Go Back</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped w-full">
                                    <tbody>
                                        <tr>
                                            <td>Name</td>
                                            <td>{{ $testimonial->name }}</td>
                                        </tr>
                                        <tr>
                                            <td>Designation</td>
                                            <td>{{ $testimonial->designation }}</td>
                                        </tr>
                                        <tr>
                                            <td>Details</td>
                                            <td>{{ $testimonial->details }}</td>
                                        </tr>
                                        <tr>
                                            <td>Status</td>
                                            <td>
                                                @if ($testimonial->status === 'active')
                                                    <div class="badge badge-success">Active</div>
                                                @else
                                                    <div class="badge badge-danger">Deactive</div>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Created Time</td>
                                            <td>{{ $testimonial->created_at->format('d M Y') }} |
                                                {{ $testimonial->created_at->diffForHumans() }}</td>
                                        </tr>
                                        <tr>
                                            <td>Last Updated Time</td>
                                            <td>{{ $testimonial->updated_at->format('d M Y') }} |
                                                {{ $testimonial->updated_at->diffForHumans() }}</td>
                                        </tr>
                                        <tr>
                                            <td>Image</td>
                                            <td>
                                                <img alt="image" src="{{ asset($testimonial->image) }}"
                                                    class=" img-fluid img-thumbnail"
                                                    style="height: 150px;width:200px;object-fit:cover;"
                                                    data-toggle="tooltip" title="profile avatar">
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
