@extends('backend.layouts.backend-master')
@section('title', 'add new size and extra options')
@section('content')
    <section class="section">
        <div class="section-header d-flex items-center justify-content-between">
            <h1 class="text-capitalize">product sizs & extra option({{ $product->title }})</h1>
            <a href="{{ route('admin.product.index') }}" class="btn btn-dark text-capitalize ">
                <i class="fas fa-arrow-left"></i> go back</a>
        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card  card-primary">
                        <form method="post" action="{{ route('admin.product.size.option.store') }}">
                            @csrf
                            @method('POST')
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="card-header d-flex items-center justify-content-between">
                                <h4 class=" text-capitalize ">create new size with extra price</h4>
                                {{-- <a href="{{ route('admin.chooseus.index') }}" class="btn btn-primary text-capitalize ">
                                    <i class="fas fa-list-alt"></i> all services</a> --}}
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='name'
                                            label='Size Length(ex:small,large etc..)' placeholder='' />
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <x-backend.input type='text' name='price' label='Price' placeholder='0.00' />
                                    </div>
                                    <div class="col-md-2 col-12">
                                        <button type="submit" class="btn btn-icon icon-left btn-primary"
                                            style="margin-top: 28px;">
                                            submit</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer border">
                                @if ($product->offer_price)
                                    <span>${{ $product->offer_price }}</span>
                                    <del class=" text-danger">${{ $product->price }}</del>
                                @else
                                    <span>${{ $product->price }}</span>
                                @endif
                            </div>
                        </form>
                    </div>
                    <hr>
                    <hr>
                    <hr>
                    <div class="card card-warning">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Si</th>
                                            <th>Size Length</th>
                                            <th>Price</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($sizes as $key => $size)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $size->name }}</td>
                                                <td>${{ $size->price }}</td>
                                                <td>
                                                    <form
                                                        action="{{ route('admin.product.size.option.delete', $size->id) }}"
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

                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card  card-primary">
                        <form method="post" action="{{ route('admin.product.option.store') }}">
                            @csrf
                            @method('POST')
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="card-header d-flex items-center justify-content-between">
                                <h4 class=" text-capitalize ">create new option with extra price</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='name' label='Option Name(ex:,7upetc..)'
                                            placeholder='' />
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <x-backend.input type='text' name='price' label='Price' placeholder='0.00' />
                                    </div>
                                    <div class="col-md-2 col-12">
                                        <button type="submit" class="btn btn-icon icon-left btn-primary"
                                            style="margin-top: 28px;">
                                            submit</button>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="card-footer border">
                                @if ($product->offer_price)
                                    <span>${{ $product->offer_price }}</span>
                                    <del class=" text-danger">${{ $product->price }}</del>
                                @else
                                    <span>${{ $product->price }}</span>
                                @endif
                            </div> --}}
                        </form>
                    </div>
                    <hr>
                    <hr>
                    <hr>
                    <div class="card card-dark">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Si</th>
                                            <th>Option Name</th>
                                            <th>Price</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($options as $key => $option)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $option->name }}</td>
                                                <td>${{ $option->price }}</td>
                                                <td>
                                                    <form action="{{ route('admin.product.option.delete', $option->id) }}"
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
