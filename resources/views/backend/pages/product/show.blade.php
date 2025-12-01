@extends('backend.layouts.backend-master')
@section('title', 'show product details')
@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">product</h1>
        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-danger">
                        <div class="card-header d-flex items-center justify-content-between">
                            <h4 class=" text-capitalize ">Detils of product</h4>
                            <a href="{{ route('admin.product.index') }}" class="btn btn-dark text-capitalize ">
                                <i class="fas fa-arrow-left"></i> Go Back</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped w-full">
                                    <tbody>
                                        <tr>
                                            <td>Thumbnail</td>
                                            <td>
                                                <img alt="image" src="{{ asset($product->thumbnail) }}"
                                                    class=" img-fluid img-thumbnail"
                                                    style="height: 100px;width:100px;object-fit:cover;"
                                                    data-toggle="tooltip" title="bg image">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Food Name</td>
                                            <td>{{ $product->title }}</td>
                                        </tr>
                                        <tr>
                                            <td>Food Slug</td>
                                            <td>{{ $product->slug }}</td>
                                        </tr>
                                        <tr>
                                            <td>Category</td>
                                            <td><span class="badge badge-primary">{{ $product->category->name }}</span></td>
                                        </tr>
                                        <tr>
                                            <td>price</td>
                                            <td>
                                                @if ($product->offer_price)
                                                    <del class=" text-dark"> ${{ $product->price }}</del>
                                                    <span class=" text-primary"> ${{ $product->offer_price }}</span>
                                                @else
                                                    <span class=" text-dark"> ${{ $product->price }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Short Details</td>
                                            <td>
                                                <div id="accordion">
                                                    <div class="accordion">
                                                        <div class="accordion-header" role="button" data-toggle="collapse"
                                                            data-target="#panel-body-1" aria-expanded="true">
                                                            <h4>show short details</h4>
                                                        </div>
                                                        <div class="accordion-body collapse" id="panel-body-1"
                                                            data-parent="#accordion">
                                                            <p class="mb-0">{!! $product->short_details !!}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Long Details</td>
                                            <td>

                                                <div id="accordion">
                                                    <div class="accordion">
                                                        <div class="accordion-header" role="button" data-toggle="collapse"
                                                            data-target="#panel-body-2" aria-expanded="true">
                                                            <h4>show short details</h4>
                                                        </div>
                                                        <div class="accordion-body collapse" id="panel-body-2"
                                                            data-parent="#accordion">
                                                            <p class="mb-0">{!! $product->long_details !!}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Quantity</td>
                                            <td><span class="badge badge-dark">{{ $product->quantity }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Product show at daily offer</td>
                                            <td>
                                                @if ($product->daily_offer === 'active')
                                                    <div class="badge badge-success">Yes</div>
                                                @else
                                                    <div class="badge badge-danger">No</div>
                                                @endif
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>Product show at Food Menu</td>
                                            <td>
                                                @if ($product->food_menu === 'active')
                                                    <div class="badge badge-success">Yes</div>
                                                @else
                                                    <div class="badge badge-danger">No</div>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Status</td>
                                            <td>
                                                @if ($product->status === 'active')
                                                    <div class="badge badge-success">Active</div>
                                                @else
                                                    <div class="badge badge-danger">Deactive</div>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Created Time</td>
                                            <td>
                                                @if ($product->created_at)
                                                    {{ $product->created_at->format('d M Y') }} |
                                                    {{ $product->created_at->diffForHumans() }}
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Last Updated Time</td>
                                            <td>
                                                @if ($product->updated_at)
                                                    {{ $product->updated_at->format('d M Y') }} |
                                                    {{ $product->updated_at->diffForHumans() }}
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
            <hr>
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card card-primary">
                        <div class="card-header d-flex items-center justify-content-between">
                            <h4 class=" text-capitalize ">Detils of product chef and Author</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="table-responsive">
                                        <table class="table table-striped w-full">
                                            <tbody>
                                                <tr>
                                                    <td>Author Photo</td>
                                                    <td>
                                                        <img alt="image"
                                                            src="{{ isset($product->user->photo) ? asset($product->user->photo) : Avatar::create($product->user->name)->toBase64() }}"
                                                            class=" img-fluid img-thumbnail"
                                                            style="height: 100px;width:100px;object-fit:cover;"
                                                            data-toggle="tooltip" title="bg image">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Author Name</td>
                                                    <td>{{ $product->user->name }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Author E-mail</td>
                                                    <td>{{ $product->user->email }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Mobile/Phone</td>
                                                    <td>{{ $product->user->phone }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Join Time</td>
                                                    <td>
                                                        @if ($product->created_at)
                                                            {{ $product->user->created_at->format('d M Y') }} |
                                                            {{ $product->user->created_at->diffForHumans() }}
                                                        @endif
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="table-responsive">
                                        <table class="table table-striped w-full">
                                            <tbody>
                                                <tr>
                                                    <td>Chef Photo</td>
                                                    <td>
                                                        <img alt="image"
                                                            src="{{ isset($product->chef->image) ? asset($product->chef->image) : Avatar::create($product->chef->name)->toBase64() }}"
                                                            class=" img-fluid img-thumbnail"
                                                            style="height: 100px;width:100px;object-fit:cover;"
                                                            data-toggle="tooltip" title="bg image">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Chef Name</td>
                                                    <td>{{ $product->chef->name }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Chef Designation</td>
                                                    <td>{{ $product->chef->designation }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Join Time</td>
                                                    <td>
                                                        @if ($product->created_at)
                                                            {{ $product->user->created_at->format('d M Y') }} |
                                                            {{ $product->user->created_at->diffForHumans() }}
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
                </div>
            </div>
            <hr>
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card card-primary">
                        <div class="card-header d-flex items-center justify-content-between">
                            <h4 class=" text-capitalize ">Detils of product gallery image extra options and sizes</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    @foreach ($product->gallery as $image)
                                        <img src="{{ asset($image->photo_name) }}" style="height: 150px;width:150px;"
                                            class=" img-fluid img-thumbnail" alt="">
                                    @endforeach

                                </div>

                                <div class="col-md-4">
                                    <div class="table-responsive">
                                        <table class="table table-striped w-full">
                                            <tbody>
                                                @foreach ($product->size as $item)
                                                    <tr>
                                                        <td>{{ $item->name }}</td>
                                                        <td>${{ $item->price }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="table-responsive">
                                        <table class="table table-striped w-full">
                                            <tbody>
                                                @foreach ($product->option as $item)
                                                    <tr>
                                                        <td>{{ $item->name }}</td>
                                                        <td>${{ $item->price }}</td>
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
            </div>
        </div>
    </section>
@endsection
