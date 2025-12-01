@extends('backend.layouts.backend-master')
@section('title', 'all blog list')
@push('admin_style')
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('backend/assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush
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
                            <h4 class=" text-capitalize ">list of blogs</h4>
                            <a href="{{ route('admin.blog.create') }}" class="btn btn-primary text-capitalize ">
                                <i class="far fa-check-circle"></i> create blog</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped w-full" id="table-1" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Title</th>
                                            <th>Category</th>
                                            <th>Thumbnail</th>
                                            <th>Status</th>
                                            <th>Time</th>
                                            <th style="width: 30%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $key => $item)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $item->title }}</td>
                                                <td>{{ $item->category->name }}</td>
                                                <td>
                                                    <img alt="image" src="{{ asset($item->thumbnail) }}" class=""
                                                        width="35" height="35" data-toggle="tooltip" title="image">
                                                </td>
                                                <td>
                                                    @if ($item->status === 'active')
                                                        <div class="badge badge-success">Active</div>
                                                    @else
                                                        <div class="badge badge-danger">Deactive</div>
                                                    @endif
                                                </td>

                                                <td>
                                                    <span>{{ $item->created_at->format('d M Y') }}</span>
                                                    <hr class=" my-0">
                                                    <span>{{ $item->created_at->diffForHumans() }}</span>
                                                </td>

                                                <td>
                                                    @if ($item->status === 'active')
                                                        <a href="{{ route('admin.blog.status', $item->id) }}"
                                                            title="deactive" class="btn btn-dark"><i
                                                                class=" fas fa-arrow-down"></i></a>
                                                    @else
                                                        <a href="{{ route('admin.blog.status', $item->id) }}"
                                                            title="active" class="btn btn-info"><i
                                                                class=" fas fa-arrow-up"></i></a>
                                                    @endif

                                                    <a href="{{ route('admin.blog.show', $item->id) }}"
                                                        class="btn btn-primary"><i class=" fas fa-eye"></i></a>

                                                    <a href="{{ route('admin.blog.edit', $item->id) }}"
                                                        class="btn btn-warning"><i class=" fas fa-edit"></i></a>

                                                    <form action="{{ route('admin.blog.destroy', ['blog' => $item->id]) }}"
                                                        method="post" style="display: inline-block">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" id="delete_btn"
                                                            class="btn btn-danger delete_btn">
                                                            <i class=" fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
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
@push('admin_script')
    <script src="{{ asset('backend/assets/modules/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('backend/assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}">
    </script>
    <script src="{{ asset('backend/assets/modules/datatables/Select-1.2.4/js/dataTables.select.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/page/modules-datatables.js') }}"></script>
    <script src="{{ asset('backend/assets/modules/sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/page/modules-sweetalert.js') }}"></script>
    <script>
        // delete data by sweet alert
        $(document).ready(function() {
            $(document).on("click", ".delete_btn", function(e) {
                e.preventDefault();
                var form = $(this).closest("form");

                swal({
                    title: "Are you sure?",
                    text: "Once deleted, you will not be able to recover this imaginary file!",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        form.submit();
                        swal("Poof! Your imaginary file has been deleted!", {
                            icon: "success",
                        });
                    } else {
                        swal("Your imaginary file is safe!");
                    }
                });
            });
        });
    </script>
@endpush
