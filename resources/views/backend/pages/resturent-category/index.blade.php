@extends('backend.layouts.backend-master')
@section('title', 'all resturent-category list')
@push('admin_style')
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('backend/assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">resturent-category</h1>
        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-danger">
                        <div class="card-header d-flex items-center justify-content-between">
                            <h4 class=" text-capitalize ">list of resturent-categorys</h4>
                            <a href="{{ route('admin.resturent-category.create') }}"
                                class="btn btn-primary text-capitalize ">
                                <i class="far fa-check-circle"></i> create resturent-category</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped w-full" id="table-1" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Slug</th>
                                            <th>Show At Home(Tab Filter)</th>
                                            <th>Status</th>
                                            <th style="width: 20%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $key => $item)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $item->name }}</td>
                                                <td>{{ $item->slug }}</td>
                                                <td>
                                                    @if ($item->show_at_tab === 'active')
                                                        <div class="badge badge-success">Yes</div>
                                                    @else
                                                        <div class="badge badge-danger">No</div>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($item->status === 'active')
                                                        <div class="badge badge-success">Active</div>
                                                    @else
                                                        <div class="badge badge-danger">Deactive</div>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($item->status === 'active')
                                                        <a href="{{ route('admin.resturent.category.status', $item->id) }}"
                                                            title="deactive" class="btn btn-dark"><i
                                                                class=" fas fa-arrow-down"></i></a>
                                                    @else
                                                        <a href="{{ route('admin.resturent.category.status', $item->id) }}"
                                                            title="active" class="btn btn-info"><i
                                                                class=" fas fa-arrow-up"></i></a>
                                                    @endif

                                                    <a href="{{ route('admin.resturent-category.edit', $item->id) }}"
                                                        class="btn btn-warning"><i class=" fas fa-edit"></i></a>

                                                    <form
                                                        action="{{ route('admin.resturent-category.destroy', ['resturent_category' => $item->id]) }}"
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
