@extends('backend.layouts.backend-master')
@section('title', 'show advertisement details')
@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">advertisement</h1>
        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-danger">
                        <div class="card-header d-flex items-center justify-content-between">
                            <h4 class=" text-capitalize ">Detils of advertisement</h4>
                            <a href="{{ route('admin.advertisement.index') }}" class="btn btn-dark text-capitalize ">
                                <i class="fas fa-arrow-left"></i> Go Back</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped w-full">
                                    <tbody>
                                        <tr>
                                            <td>Image</td>
                                            <td>
                                                <img alt="image"
                                                    src="{{ $advertisement->image ? asset($advertisement->image) : Avatar::create($advertisement->name)->toBase64() }}"
                                                    class=" img-fluid img-thumbnail"
                                                    style="height: 100px;width:100px;object-fit:cover;"
                                                    data-toggle="tooltip" title="bg image">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Title</td>
                                            <td>{{ $advertisement->title }}</td>
                                        </tr>
                                        <tr>
                                            <td>Designation</td>
                                            <td>{{ $advertisement->details }}</td>
                                        </tr>
                                        <tr>
                                            <td>Status</td>
                                            <td>
                                                @if ($advertisement->status === 'active')
                                                    <div class="badge badge-success">Active</div>
                                                @else
                                                    <div class="badge badge-danger">Deactive</div>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Created Time</td>
                                            <td>
                                                @if ($advertisement->created_at)
                                                    {{ $advertisement->created_at->format('d M Y') }} |
                                                    {{ $advertisement->created_at->diffForHumans() }}
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Last Updated Time</td>
                                            <td>{{ $advertisement->updated_at->format('d M Y') }} |
                                                {{ $advertisement->updated_at->diffForHumans() }}</td>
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
