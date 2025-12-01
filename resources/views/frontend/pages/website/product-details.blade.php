@extends('frontend.layouts.frontend-master')
@section('title', $product->slug)
{{-- @push('front_style')
    <link rel="stylesheet" href="{{ asset('frontend/css/starability-all.css') }}">
@endpush --}}
@section('main')
    <!--BREADCRUMB START-->
    <section class="fp__breadcrumb" style="background: url({{ asset('frontend') }}/images/counter_bg.jpg);">
        <div class="fp__breadcrumb_overlay">
            <div class="container">
                <div class="fp__breadcrumb_text">
                    <h1>menu Details</h1>
                    <ul>
                        <li><a href="{{ route('home.index') }}">home</a></li>
                        <li><a href="javascript:void();">menu Details</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!--BREADCRUMB END -->

    <!--MENU DETAILS START-->

    <section class="fp__menu_details mt_115 xs_mt_85 mb_95 xs_mb_65">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 col-md-9 wow fadeInUp" data-wow-duration="1s">
                    <div class="exzoom hidden" id="exzoom">
                        <div class="exzoom_img_box fp__menu_details_images">
                            <ul class='exzoom_img_ul'>
                                @if ($product->gallery_count > 0)
                                    @foreach ($product->gallery as $galleryitem)
                                        <li>
                                            <img class="zoom ing-fluid w-100" src="{{ asset($galleryitem->photo_name) }}"
                                                alt="product">
                                        </li>
                                    @endforeach
                                @else
                                    <li>
                                        <img class="zoom ing-fluid w-100" src="{{ asset($product->thumbnail) }}"
                                            alt="product">
                                    </li>
                                @endif
                            </ul>
                        </div>
                        <div class="exzoom_nav"></div>
                        <p class="exzoom_btn">
                            <a href="javascript:void(0);" class="exzoom_prev_btn"> <i class="far fa-chevron-left"></i>
                            </a>
                            <a href="javascript:void(0);" class="exzoom_next_btn"> <i class="far fa-chevron-right"></i>
                            </a>
                        </p>
                    </div>
                </div>
                <div class="col-lg-7 wow fadeInUp" data-wow-duration="1s">
                    <form class="fp__menu_details_text cart_form" id="cart_form">
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" id="main_price" class="main_price"
                            value="{{ $product->offer_price ? $product->offer_price : $product->price }}" name="main_price">
                        <h2>{!! $product->title !!}</h2>

                        <p class="rating">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($product->active_review_avg >= $i)
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                            <span>({{ round($product->active_review_avg) }})</span> <b
                                class=" text-black"><i>{{ $product->active_review_count }}</i> reviews</b>
                        </p>
                        @if ($product->offer_price)
                            <h5 class="price"> {{ currencyPosition($product->offer_price) }} <del>
                                    {{ currencyPosition($product->price) }}</del>
                            </h5>
                        @else
                            <h5 class="price">{{ currencyPosition($product->price) }}</h5>
                        @endif
                        <p class="short_description">{!! $product->short_details !!}</p>
                        @if ($product->size_count > 0)
                            <div class="details_size">
                                <h5>select size</h5>
                                @foreach ($product->size as $size)
                                    <div class="form-check">
                                        <input class="form-check-input checkbox" type="radio" name="product_price"
                                            id="size-{{ $size->name }}" value="{{ $size->id }}"
                                            data-price="{{ $size->price }}">
                                        <label class="form-check-label" for="size-{{ $size->name }}">
                                            {{ $size->name }} <span>+{{ currencyPosition($size->price) }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if ($product->option_count > 0)
                            <div class="details_extra_item">
                                <h5>select option <span>(optional)</span></h5>
                                @foreach ($product->option as $option)
                                    <div class="form-check">
                                        <input class="form-check-input checkbox" type="checkbox"
                                            value="{{ $option->id }}" id="option-{{ $option->name }}"
                                            data-price="{{ $option->price }}" name="product_ptions[]">
                                        <label class="form-check-label" for="option-{{ $option->name }}">
                                            {{ $option->name }} <span>+{{ currencyPosition($option->price) }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div class="details_quentity">
                            <h5>select quentity</h5>
                            <div class="quentity_btn_area d-flex flex-wrapa align-items-center">
                                <div class="quentity_btn">
                                    <button type="button" class="btn btn-danger cart_qty_decrement"
                                        id="cart_qty_decrement"><i class="fal fa-minus"></i></button>
                                    <input type="number" value="1" min="1" name="quantity" id="quantity"
                                        class="quantity" style="width: 110px; ">
                                    <button type="button" class="btn btn-success cart_qty_increment "
                                        id="cart_qty_increment"><i class="fal fa-plus"></i></button>
                                </div>
                                @if ($product->offer_price)
                                    <h3>{{ config('settings.site_currency_icon') }}<h3 id="price"
                                            style="margin-left: 0 !important;">{{ $product->offer_price }}
                                        </h3>
                                    </h3>
                                @else
                                    <h3>{{ config('settings.site_currency_icon') }}<h3 id="price"
                                            style="margin-left: 0 !important;">{{ $product->price }}</h3>
                                    </h3>
                                @endif
                            </div>
                        </div>
                        <ul class="details_button_area d-flex flex-wrap">
                            <li><button class="common_btn add_to_cart" type="submit" id="add_to_cart">add to cart</button>
                            </li>
                            <li><a class="wishlist" href="javascript:void();" id="{{ $product->id }}"
                                    onclick="addToWishlist(this.id)"><i class="far fa-heart"></i></a></li>
                        </ul>
                    </form>
                </div>
                <div class="col-12 wow fadeInUp" data-wow-duration="1s">
                    <div class="fp__menu_description_area mt_100 xs_mt_70">
                        <ul class="nav nav-pills" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-home" type="button" role="tab"
                                    aria-controls="pills-home" aria-selected="true">Description</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-contact" type="button" role="tab"
                                    aria-controls="pills-contact" aria-selected="false">Reviews</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                                aria-labelledby="pills-home-tab" tabindex="0">
                                <div class="menu_det_description">
                                    {!! $product->long_details !!}
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-contact" role="tabpanel"
                                aria-labelledby="pills-contact-tab" tabindex="0">
                                <div class="fp__review_area">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <h4>{{ count($reviews) }} reviews</h4>
                                            @if (count($reviews) > 0)
                                                <div class="fp__comment pt-0 mt_20">
                                                    @foreach ($reviews as $review)
                                                        <div class="fp__single_comment m-0 border-0">
                                                            <img src="{{ isset($review->user->photo) ? asset($review->user->photo) : Avatar::create($review->user->name) }}"
                                                                alt="review" class="img-fluid">
                                                            <div class="fp__single_comm_text">
                                                                <h3>{{ $review->user->name }}
                                                                    <span>{{ $review->created_at->format('d M Y') }}</span>
                                                                </h3>
                                                                <span class="rating">
                                                                    @for ($i = 0; $i < $review->rating; $i++)
                                                                        <i class="fas fa-star"></i>
                                                                    @endfor
                                                                    @for ($i = 0; $i < 5 - $review->rating; $i++)
                                                                        <i class="fal fa-star"></i>
                                                                    @endfor
                                                                    <b>({{ $review->rating }})</b>
                                                                </span>
                                                                <p>{!! $review->message !!}</p>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif

                                        </div>
                                        <div class="col-lg-4">
                                            <div class="fp__post_review">
                                                <h4>write a Review</h4>
                                                <form method="POST" enctype="multipart/form-data"
                                                    action="{{ route('add.review') }}">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                    <p class="rating">
                                                    <div id="rateYo"></div>
                                                    <input type="hidden" name="rating" id="ratingValue">
                                                    </p>
                                                    @error('rating')
                                                        <span class=" text-danger">{{ $message }}</span>
                                                    @enderror
                                                    <div class="row">
                                                        <div class="col-xl-12">
                                                            <textarea rows="3" name="message" placeholder="Write your review"></textarea>
                                                            @error('message')
                                                                <span class=" text-danger">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                        <div class="col-12">
                                                            <button class="common_btn" type="submit">submit
                                                                review</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="fp__related_menu mt_90 xs_mt_60">
                <h2>related item</h2>
                <div class="row related_product_slider">
                    @foreach ($relateedproducts as $product)
                        <div class="col-xl-3 wow fadeInUp" data-wow-duration="1s">
                            <x-frontend.product-card :product="$product" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
@push('front_script')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.4/jquery.rateyo.min.css"
        integrity="sha512-JEUoTOcC35/ovhE1389S9NxeGcVLIqOAEzlpcJujvyUaxvIXJN9VxPX0x1TwSo22jCxz2fHQPS1de8NgUyg+nA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.4/jquery.rateyo.min.js"
        integrity="sha512-09bUVOnphTvb854qSgkpY/UGKLW9w7ISXGrN0FR/QdXTkjs0D+EfMFMTB+CGiIYvBoFXexYwGUD5FD8xVU89mw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        $(function() {
            $("#rateYo").rateYo({
                rating: 0,
                fullStar: true
            }).on("rateyo.change", function(e, data) {
                $("#ratingValue").val(data.rating);
            });
        });
    </script>
@endpush
