@extends('backend.layouts.backend-master')
@section('title', 'show chef details')
@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">chef</h1>
        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-danger">
                        <div class="card-header d-flex items-center justify-content-between">
                            <h4 class=" text-capitalize ">Detils of chef</h4>
                            <a href="{{ route('admin.chef.index') }}" class="btn btn-dark text-capitalize ">
                                <i class="fas fa-arrow-left"></i> Go Back</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped w-full">
                                    <tbody>
                                        <tr>
                                            <td>Profile</td>
                                            <td>
                                                <img alt="image"
                                                    src="{{ $chef->image ? asset($chef->image) : Avatar::create($chef->name)->toBase64() }}"
                                                    class=" img-fluid img-thumbnail"
                                                    style="height: 100px;width:100px;object-fit:cover;"
                                                    data-toggle="tooltip" title="bg image">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Name</td>
                                            <td>{{ $chef->name }}</td>
                                        </tr>
                                        <tr>
                                            <td>Designation</td>
                                            <td>{{ $chef->designation }}</td>
                                        </tr>
                                        <tr>
                                            <td>Facebook</td>
                                            <td>{{ $chef->facebook }}</td>
                                        </tr>
                                        <tr>
                                            <td>Instagram</td>
                                            <td>{{ $chef->instagram }}</td>
                                        </tr>
                                        <tr>
                                            <td>Twitter</td>
                                            <td>{{ $chef->twitter }}</td>
                                        </tr>
                                        <tr>
                                            <td>Status</td>
                                            <td>
                                                @if ($chef->status === 'active')
                                                    <div class="badge badge-success">Active</div>
                                                @else
                                                    <div class="badge badge-danger">Deactive</div>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Show at Home Page</td>
                                            <td>
                                                @if ($chef->show_at_home == 1)
                                                    <div class="badge badge-primary">Yes</div>
                                                @else
                                                    <div class="badge badge-warning">No</div>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Created Time</td>
                                            <td>
                                                @if ($chef->created_at)
                                                    {{ $chef->created_at->format('d M Y') }} |
                                                    {{ $chef->created_at->diffForHumans() }}
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Last Updated Time</td>
                                            <td>{{ $chef->updated_at->format('d M Y') }} |
                                                {{ $chef->updated_at->diffForHumans() }}</td>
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
