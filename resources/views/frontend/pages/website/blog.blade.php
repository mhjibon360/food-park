@extends('frontend.layouts.frontend-master')
@section('title', 'home page')
@section('main')
    <!--BREADCRUMB START-->
    <section class="fp__breadcrumb" style="background: url({{ asset('frontend') }}/images/counter_bg.jpg);">
        <div class="fp__breadcrumb_overlay">
            <div class="container">
                <div class="fp__breadcrumb_text">
                    <h1>Our Latest Food Blogs</h1>
                    <ul>
                        <li><a href="{{ route('home.index') }}">home</a></li>
                        <li><a href="{{ route('blog') }}">blogs</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!--BREADCRUMB END-->


    <!--BLOG PAGE START-->
    <section class="fp__blog_page fp__blog2 mt_120 xs_mt_65 mb_100 xs_mb_70">
        <div class="container">
            @if (@$searchkeyword)
                <h2>Search : {{ $searchkeyword }}</h2>
                <hr>
            @endif
            @if (@$categoryname)
                <div class=" d-flex">
                    <h2 class=" d-flex">Search : <h2 class=" text-capitalize">{{ $categoryname }}</h2>
                    </h2>
                </div>
                <hr>
            @endif
            <div class="row">
                @foreach ($allblogs as $blog)
                    <div class="col-xl-4 col-sm-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                        <x-frontend.blog-card :blog="$blog" />
                    </div>
                @endforeach
            </div>
            <div class="fp__pagination mt_35">
                <div class="row">
                    <div class="col-12">
                       {{ $allblogs->links('pagination::food-park-pagination') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--BLOG PAGE END-->

@endsection
