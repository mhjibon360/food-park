@extends('backend.layouts.backend-master')
@section('title', 'show service details')
@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">service</h1>
        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-danger">
                        <div class="card-header d-flex items-center justify-content-between">
                            <h4 class=" text-capitalize ">Detils of service</h4>
                            <a href="{{ route('admin.chooseus.index') }}" class="btn btn-dark text-capitalize ">
                                <i class="fas fa-arrow-left"></i> Go Back</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped w-full">
                                    <tbody>
                                        <tr>
                                            <td>Icon</td>
                                            <td>{{ $chooseu->icon }}</td>
                                        </tr>
                                        <tr>
                                            <td>Title</td>
                                            <td>{{ $chooseu->title }}</td>
                                        </tr>
                                        <tr>
                                            <td>Details</td>
                                            <td>{{ $chooseu->details }}</td>
                                        </tr>
                                        <tr>
                                            <td>Status</td>
                                            <td>
                                                @if ($chooseu->status === 'active')
                                                    <div class="badge badge-success">Active</div>
                                                @else
                                                    <div class="badge badge-danger">Deactive</div>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Created Time</td>
                                            <td>{{ $chooseu->created_at->format('d M Y') }} |
                                                {{ $chooseu->created_at->diffForHumans() }}</td>
                                        </tr>
                                        <tr>
                                            <td>Last Updated Time</td>
                                            <td>{{ $chooseu->updated_at->format('d M Y') }} |
                                                {{ $chooseu->updated_at->diffForHumans() }}</td>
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
