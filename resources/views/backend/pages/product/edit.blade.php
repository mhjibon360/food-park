@extends('backend.layouts.backend-master')
@section('title', 'update product')
@push('admin_style')
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/summernote/summernote-bs4.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/dropify.min.css') }}">
@endpush

@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">product</h1>
        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-primary">
                        <form method="post" action="{{ route('admin.product.update', $product->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="card-header d-flex items-center justify-content-between">
                                <h4 class=" text-capitalize ">create new product</h4>
                                <a href="{{ route('admin.product.index') }}" class="btn btn-primary text-capitalize ">
                                    <i class="fas fa-list-alt"></i> all product</a>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='select' class="select2" name='category_id'
                                            label='Food Category Type'>
                                            <option value="" selected disabled>--select food
                                                category--</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}" @selected($category->id == $product->category_id)>
                                                    {{ $category->name }}</option>
                                            @endforeach
                                        </x-backend.input>
                                    </div>

                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='text' name='title' value="{{ $product->title }}"
                                            label='Food Name' />
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='price' value="{{ $product->price }}"
                                            label='price' />
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='offer_price'
                                            value="{{ $product->offer_price }}" label='offer_price' />
                                    </div>

                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='textarea' name='short_details'
                                            value="{{ $product->short_details }}" label='short_details' />
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='quantity' value="{{ $product->quantity }}"
                                            label='quantity' />
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='select' class="select2" name='chef_id' label='chef'>
                                            <option value="" selected disabled style="display: none">--select chef
                                                name
                                                --</option>
                                            @foreach ($chefs as $chef)
                                                <option value="{{ $chef->id }}" @selected($chef->id == $product->chef_id)>
                                                    {{ $chef->name }}({{ $chef->designation }})</option>
                                            @endforeach
                                        </x-backend.input>
                                    </div>

                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='textarea' class='summernote' name='long_details'
                                            value="{!! $product->long_details !!}" label='long_details' />
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='select' name='daily_offer' label='Show At Daily Offer'>
                                            <option value="active" @selected($product->daily_offer === 'active')>Yes</option>
                                            <option value="deactive" @selected($product->daily_offer === 'deactive')>No</option>
                                        </x-backend.input>
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='select' name='food_menu' label='Show At Food Menu'>
                                            <option value="active" @selected($product->food_menu === 'active')>Yes</option>
                                            <option value="deactive" @selected($product->food_menu === 'deactive')>No</option>
                                        </x-backend.input>
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='file' class="dropify" name='thumbnail'
                                            label='Food Thumbnail Image(Default preview Photo)'
                                            data-default-file="{{ asset($product->thumbnail) }}" />
                                    </div>
                                </div>
                                <x-backend.input type='checkbox' name='status' value='active' :checked="$product->status == 'active'"
                                    label='Active (Uncheck to deactivate)' />
                            </div>
                            <div class="card-footer text-left">
                                <button type="submit" class="btn btn-icon icon-left btn-primary">
                                    <i class="far fa-check-circle"></i> submit</button>
                                <a href="{{ route('admin.profile.edit') }}" class="btn btn-icon icon-left btn-danger">
                                    <i class="fas fa-ban"></i> Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('admin_script')
    <script src="{{ asset('backend/assets/modules/select2/dist/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('backend/assets/modules/summernote/summernote-bs4.js') }}"></script>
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
@endpush
