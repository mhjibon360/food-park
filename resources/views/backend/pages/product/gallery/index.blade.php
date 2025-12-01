@extends('backend.layouts.backend-master')
@section('title', 'manage product gallery')
@push('admin_style')
    <link rel="stylesheet" href="{{ asset('backend/assets/css/dropify.min.css') }}">
@endpush

@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">gallery({{ $product->title }})</h1>
        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-primary">
                        <form method="post" action="{{ route('admin.product.gallery.store') }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <input type="hidden" id="product_id" name="product_id" value="{{ $product->id }}">
                            <div class="card-header d-flex items-center justify-content-between">
                                <h4 class=" text-capitalize ">create new product gallery</h4>
                                <a href="{{ route('admin.product.index') }}" class="btn btn-primary text-capitalize ">
                                    <i class=" fas fa-arrow-left"></i> go back</a>
                            </div>
                            <div class="card-body">
                                <button type="button" id="generating_gallery"
                                    class="generating_gallery btn btn-icon icon-left btn-primary">
                                    <i class="fas fa-plus-circle"></i>Generate Gallery</button>
                                <hr>
                                <div class="row align-items-center holding_gallery" id="holding_gallery">
                                </div>
                            </div>
                            <div class="card-footer text-left">
                                <button type="submit" class="btn btn-icon icon-left btn-primary submit_btn"
                                    style="display: none;" id="submit_btn">
                                    <i class="far fa-check-circle"></i> submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <hr>
        <hr>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-danger">
                        <div class="card-header d-flex items-center justify-content-between">
                            <h4 class=" text-capitalize ">list of gallery image</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped w-full" id="table-1" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Image Gallery</th>
                                            <th>Update</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($galleries as $key => $item)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>
                                                    <img alt="image" src="{{ asset($item->photo_name) }}" class=""
                                                        width="35" height="35" data-toggle="tooltip" title="image">
                                                </td>
                                                <td>
                                                    <form action="{{ route('admin.product.gallery.update', $item->id) }}"
                                                        method="post" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="row align-items-center">
                                                            <div class="col-md-8">
                                                                <x-backend.input type='file' class="dropify"
                                                                    name='image' data-height="50" label='gallery Image'
                                                                    data-default-file="" />
                                                            </div>
                                                            <div class="col-md-4">
                                                                <button class=" btn btn-info">Update</button>
                                                            </div>
                                                        </div>

                                                    </form>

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
                                                        <a href="{{ route('admin.product.gallery.status', $item->id) }}"
                                                            title="deactive" class="btn btn-dark"><i
                                                                class=" fas fa-arrow-down"></i></a>
                                                    @else
                                                        <a href="{{ route('admin.product.gallery.status', $item->id) }}"
                                                            title="active" class="btn btn-info"><i
                                                                class=" fas fa-arrow-up"></i></a>
                                                    @endif

                                                    <form action="{{ route('admin.product.gallery.delete', $item->id) }}"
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
    <script>
        $(document).ready(function() {
            $(document).on('click', '.generating_gallery, .add_more', function(e) {
                var data = `

                    <div class="col-md-4 col-12">
                    <x-backend.input type='file' class="dropify" name='image[]' data-height="100" label='gallery Image'
                        data-default-file="" />
                    </div>
                    <div class="col-md-6 col-12">
                    <span type="button" class="btn btn-icon icon-left btn-sm btn-success add_more">
                        <i class="fas fa-plus-circle"></i> Add More</span>
                    <span type="button" class="btn btn-icon btn-sm icon-left btn-danger remove_more">
                        <i class="fas fa-minus"></i> Remove</span>
                    </div>
                `;
                $('.holding_gallery').append(data);
                $('.dropify').dropify();
                $('.submit_btn').show();
            });

            $(document).on('click', '.remove_more', function() {
                $(this).closest('.col-md-6').prev('.col-md-4').remove();
                $(this).closest('.col-md-6').remove();
            });
        });
    </script>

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
