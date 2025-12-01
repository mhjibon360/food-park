@extends('frontend.layouts.frontend-master')
@section('title', 'shop page')
@section('main')

    <!--BREADCRUMB START-->
    <section class="fp__breadcrumb" style="background: url({{ asset('frontend') }}/images/counter_bg.jpg);">
        <div class="fp__breadcrumb_overlay">
            <div class="container">
                <div class="fp__breadcrumb_text">
                    @if (!empty($category_namedata))
                        <h1>{{ $category_namedata }}</h1>
                    @else
                        <h1>Our Popular Foods menu</h1>
                    @endif

                    <ul>
                        <li><a href="{{ route('home.index') }}">home</a></li>
                        <li><a href="{{ route('shop') }}">menu</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!--BREADCRUMB END-->


    <!--MENU PAGE START-->
    <section class="fp__menu mt_95 xs_mt_45 mb_100 xs_mb_70">
        <div class="container">
            <div class="row">
                @foreach ($products as $product)
                    <div class="col-xl-3 col-sm-6 col-lg-4 burger pizza wow fadeInUp" data-wow-duration="1s">
                        <x-frontend.product-card :product="$product" />
                    </div>
                @endforeach
            </div>
            <div class="fp__pagination mt_35">
                <div class="row">
                    <div class="col-12">
                        {{ $products->links('pagination::food-park-pagination') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
