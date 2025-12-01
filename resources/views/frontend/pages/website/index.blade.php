@extends('frontend.layouts.frontend-master')
@section('title', 'home page')
@section('main')

    <!--BANNER START -->
    <section class="fp__banner" style="background: url({{ asset(@$sliders->first()->bg_image) }});">
        <div class="fp__banner_overlay">
            <div class="row banner_slider">
                @foreach ($sliders as $slider)
                    <div class="col-12">
                        <div class="fp__banner_slider">
                            <div class=" container">
                                <div class="row">
                                    <div class="col-xl-5 col-md-5 col-lg-5">
                                        <div class="fp__banner_img wow fadeInLeft" data-wow-duration="1s">
                                            <div class="img">
                                                <img src="{{ asset($slider->image) }}" alt="food item"
                                                    class="img-fluid w-100">
                                                <span> {{ $slider->offer }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-5 col-md-7 col-lg-6">
                                        <div class="fp__banner_text wow fadeInRight" data-wow-duration="1s">
                                            <h1>{{ $slider->heading }}</h1>
                                            <h3>{{ $slider->title }}</h3>
                                            <p>{{ $slider->details }}</p>
                                            <ul class="d-flex flex-wrap">
                                                @if ($slider->url)
                                                    <li><a class="common_btn" href="{{ $slider->url }}">shop now</a>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- BANNER END  -->


    <!-- WHY CHOOSE START  -->
    @include('frontend.layouts.partials.choose-us')
    <!-- WHY CHOOSE END  -->


    <!-- OFFER ITEM START  -->
    <section class="fp__offer_item mt_100 xs_mt_70 pt_95 xs_pt_65 pb_150 xs_pb_120">
        <div class="container">
            <div class="row wow fadeInUp" data-wow-duration="1s">
                <div class="col-md-8 col-lg-7 col-xl-6 m-auto text-center">
                    <div class="fp__section_heading mb_50">
                        <h4>daily offer</h4>
                        <h2>up to 75% off for this day</h2>
                        <span>
                            <img src="{{ asset('frontend') }}/images/heading_shapes.png" alt="shapes"
                                class="img-fluid w-100">
                        </span>
                        <p>Objectively pontificate quality models before intuitive information. Dramatically
                            recaptiualize multifunctional materials.</p>
                    </div>
                </div>
            </div>

            <div class="row offer_item_slider wow fadeInUp" data-wow-duration="1s">
                @foreach ($dailyoffers as $product)
                    <div class="col-xl-4">
                        <div class="fp__offer_item_single">
                            <div class="img">
                                <img src="{{ asset($product->thumbnail) }}" alt="offer" class="img-fluid w-100">
                            </div>
                            @php
                                $price = $product->price - $product->offer_price;
                                $discount = ($price / $product->price) * 100;
                            @endphp
                            <div class="text">
                                <span>{{ round($discount) }}% off</span>
                                <a class="title" href="menu_details.html">{{ $product->title }}</a>
                                <p>{!! $product->short_details !!}</p>
                                <ul class="d-flex flex-wrap">
                                    <li><a href="javascript:void();" id="{{ $product->id }}" onclick="quickView(this.id)"
                                            data-bs-toggle="modal" data-bs-target="#cartModal"><i
                                                class="fas fa-shopping-basket"></i></a></li>
                                    <li><a href="javascript:void();" id="{{ $product->id }}"
                                            onclick="addToWishlist(this.id)"><i class="fal fa-heart"></i></a></li>
                                    <li><a href="{{ route('product.details', $product->slug) }}"><i
                                                class="far fa-eye"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>




    <!-- MENU ITEM START  -->
    <section class="fp__menu mt_95 xs_mt_65">
        <div class="container">
            <div class="row wow fadeInUp" data-wow-duration="1s">
                <div class="col-md-8 col-lg-7 col-xl-6 m-auto text-center">
                    <div class="fp__section_heading mb_45">
                        <h4>food Menu</h4>
                        <h2>Our Popular Delicious Foods</h2>
                        <span>
                            <img src="{{ asset('frontend') }}/images/heading_shapes.png" alt="shapes"
                                class="img-fluid w-100">
                        </span>
                        <p>Objectively pontificate quality models before intuitive information. Dramatically
                            recaptiualize multifunctional materials.</p>
                    </div>
                </div>
            </div>

            <div class="row wow fadeInUp" data-wow-duration="1s">
                <div class="col-12">
                    <div class="menu_filter d-flex flex-wrap justify-content-center">
                        <button class=" active" data-filter="*">all menu</button>
                        @foreach ($populacategory as $category)
                            <button data-filter=".cat-{{ $category->id }}">{{ $category->name }}</button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="row grid">
                @foreach ($popularproducts as $key => $product)
                    <div class="col-xl-3 col-sm-6 col-lg-4 cat-{{ $product->category_id }} wow fadeInUp"
                        data-wow-duration="{{ ($key + 1) * 0.2 }}s">
                        <x-frontend.product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- MENU ITEM END  -->


    <!-- ADD SLIDER START  -->
    <section class="fp__add_slider mt_100 xs_mt_70 pt_100 xs_pt_70 pb_100 xs_pb_70">
        <div class="container">
            <div class="row add_slider wow fadeInUp" data-wow-duration="1s">
                @foreach ($adss as $ads)
                    <div class="col-xl-4">
                        <a href="#" class="fp__add_slider_single" style="background: url({{ asset($ads->image) }});">
                            <div class="text">
                                <h3>{{ $ads->title }}</h3>
                                <p>{!! $ads->details !!}</p>
                            </div>
                        </a>
                    </div>
                @endforeach

            </div>
        </div>
    </section>
    <!-- ADD SLIDER END  -->


    <!-- TEAM START  -->
    @include('frontend.layouts.partials.our-team')
    <!-- TEAM END  -->


    <!-- DOWNLOAD APP START  -->
    <section class="fp__download mt_100 xs_mt_70">
        <div class="fp__download_bg" style="background: url({{ asset('frontend') }}/images/download_bg.jpg);">
            <div class="fp__download_overlay">
                <div class="container">
                    <div class="row justify-content-between">
                        <div class="col-xl-5 col-md-6 wow fadeInUp" data-wow-duration="1s">
                            <div class="fp__download_img">
                                <img src="{{ asset('frontend') }}/images/download_img.png" alt="download"
                                    class="img-fluid w-100">
                            </div>
                        </div>
                        <div class="col-xl-6 col-md-6 wow fadeInUp" data-wow-duration="1s">
                            <div class="fp__download_text">
                                <div class="fp__section_heading mb_25">
                                    <h2>download our mobile apps</h2>
                                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Cumque assumenda
                                        tenetur,
                                        provident earum consequatur, ut voluptas laboriosam fuga error aut eaque
                                        architecto
                                        quo pariatur. Vel dolore omnis quisquam. Lorem ipsum dolor, sit amet consectetur
                                        adipisicing elit Cumque.</p>
                                </div>
                                <ul class="d-flex flex-wrap">
                                    @foreach ($platforms as $platform)
                                        <li>
                                            <a href="#"> <i class="{{ $platform->icon }}"></i>
                                                <p> <span>{{ $platform->title }}</span> {{ $platform->heading }} </p>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- DOWNLOAD APP END  -->


    <!--TESTIMONIAL  START  -->
    @include('frontend.layouts.partials.testimonial')
    <!-- TESTIMONIAL END  -->


    <!-- COUNTER START  -->
    @include('frontend.layouts.partials.counter')
    <!-- COUNTER END  -->


    <!-- BLOG 2 START  -->
    <section class="fp__blog fp__blog2">
        <div class="fp__blog_overlay pt_95 pt_xs_60 pb_100 xs_pb_70">
            <div class="container">
                <div class="row wow fadeInUp" data-wow-duration="1s">
                    <div class="col-md-8 col-lg-7 col-xl-6 m-auto text-center">
                        <div class="fp__section_heading mb_25">
                            <h4>news & blogs</h4>
                            <h2>our latest foods blog</h2>
                            <span>
                                <img src="{{ asset('frontend') }}/images/heading_shapes.png" alt="shapes"
                                    class="img-fluid w-100">
                            </span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @foreach ($blogs as $blog)
                        <div class="col-xl-4 col-sm-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                            {{-- <div class="fp__single_blog">
                                <a href="#" class="fp__single_blog_img">
                                    <img src="{{ asset($blog->thumbnail) }}" alt="blog"
                                        class="img-fluid w-100">
                                </a>
                                <div class="fp__single_blog_text">
                                    <a class="category" href="#">{{ $blog->category->name }}</a>
                                    <ul class="d-flex flex-wrap mt_15">
                                        <li><i class="fas fa-user"></i>{{ $blog->user->name }}</li>
                                        <li><i class="fas fa-calendar-alt"></i>  {{ $blog->created_at->format('d M Y') }}</li>
                                        <li><i class="fas fa-comments"></i> 25 comment </li>
                                    </ul>
                                    <a class="title" href="">{{ Str::words($blog->title,'7','...') }}</a>
                                </div>
                            </div> --}}
                            <x-frontend.blog-card :blog="$blog" />
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </section>
    <!-- BLOG 2 END  -->
@endsection
