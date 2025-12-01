@extends('frontend.layouts.frontend-master')
@section('title', 'blog details')
@push('front_style')
    <meta property="og:title" content="{{ $blog->title }}">
    <meta property="og:description" content="{{ Str::limit($blog->details, 150) }}">
    <meta property="og:image" content="{{ asset($blog->thumbnail) }}">
    <meta property="og:url" content="{{ url('/blog/' . $blog->slug) }}">
    <meta property="og:type" content="article">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $blog->title }}">
    <meta name="twitter:description" content="{{ Str::limit($blog->details, 150) }}">
    <meta name="twitter:image" content="{{ asset($blog->thumbnail) }}">
@endpush
@section('main')
    <!--BREADCRUMB START-->
    <section class="fp__breadcrumb" style="background: url({{ asset('frontend') }}/images/counter_bg.jpg);">
        <div class="fp__breadcrumb_overlay">
            <div class="container">
                <div class="fp__breadcrumb_text">
                    <h1>blog details</h1>
                    <ul>
                        <li><a href="{{ route('home.index') }}">home</a></li>
                        <li><a href="javascript:void();">blog details</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!--BREADCRUMB END-->


    <!--BLOG DETAILS START-->
    <section class="fp__blog_details mt_120 xs_mt_90 mb_100 xs_mb_70">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-lg-8">
                    <div class="fp__blog_det_area">
                        <div class="fp__blog_details_img wow fadeInUp" data-wow-duration="1s">
                            <img src="{{ asset($blog->thumbnail) }}" alt="blog details" class="imf-fluid w-100">
                        </div>
                        <div class="fp__blog_details_text wow fadeInUp" data-wow-duration="1s">
                            <ul class="details_bloger d-flex flex-wrap">
                                <li><i class="far fa-user"></i> By {{ $blog->user->name }}</li>
                                <li><i class="fas fa-eye"></i> {{ views($blog)->count() }} views</li>
                                <li><i class="far fa-calendar-alt"></i> {{ $blog->created_at->format('d M Y') }}</li>
                            </ul>
                            <h2>{{ $blog->title }}</h2>
                            <div>
                                {!! $blog->details !!}
                            </div>
                            <div class="blog_tags_share d-flex flex-wrap justify-content-between align-items-center">
                                <div class="tags d-flex flex-wrap align-items-center">
                                    <span>tags:</span>
                                    <ul class="d-flex flex-wrap">
                                        @foreach ($blog->tags as $tag)
                                            <li><a
                                                    href="{{ route('blog', ['tag_name' => $tag->slug]) }}">{{ $tag->name }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="share d-flex flex-wrap align-items-center">
                                    <span>share:</span>
                                    <ul class="d-flex flex-wrap">
                                        <!-- Facebook -->
                                        <li>
                                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url('/blog/' . $blog->slug)) }}"
                                                target="_blank">
                                                <i class="fab fa-facebook-f"></i>
                                            </a>
                                        </li>
                                        <!-- LinkedIn -->
                                        <li>
                                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url('/blog/' . $blog->slug)) }}"
                                                target="_blank">
                                                <i class="fab fa-linkedin-in"></i>
                                            </a>
                                        </li>
                                        <!-- Twitter -->
                                        <li>
                                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($blog->title) }}&url={{ urlencode(url('/blog/' . $blog->slug)) }}"
                                                target="_blank">
                                                <i class="fab fa-twitter"></i>
                                            </a>
                                        </li>
                                        <!-- Pinterest -->
                                        <li>
                                            <a href="https://pinterest.com/pin/create/button/?url={{ urlencode(url('/blog/' . $blog->slug)) }}&description={{ urlencode($blog->title) }}"
                                                target="_blank">
                                                <i class="fab fa-pinterest-p"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <ul class="blog_det_button mt_100 xs_mt_70 wow fadeInUp" data-wow-duration="1s">
                        @if ($previousblog)
                            <li>
                                <a href="{{ route('blog.details', $previousblog->slug) }}">
                                    <img src="{{ asset($previousblog->thumbnail) }}" alt="button img"
                                        class="img-fluid w-100">
                                    <p>{{ $previousblog->title }}
                                        <span> <i class="far fa-long-arrow-left"></i> Previous</span>
                                    </p>
                                </a>
                            </li>
                        @endif
                        @if ($nexblog)
                            <li>
                                <a href="{{ route('blog.details', $nexblog->slug) }}">
                                    <p>{{ $nexblog->title }}
                                        <span>next <i class="far fa-long-arrow-right"></i></span>
                                    </p>
                                    <img src="{{ asset($nexblog->thumbnail) }}" alt="button img" class="img-fluid w-100">
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>

                <div class="col-xl-4 col-lg-4">
                    <div id="sticky_sidebar">
                        <div class="fp__blog_search blog_sidebar m-0 wow fadeInUp" data-wow-duration="1s">
                            <h3>Search</h3>
                            <form method="GET" action="{{ route('blog') }}">
                                @method('GET')
                                <input type="text" placeholder="Search" name="title">
                                <button type="submit"><i class="fas fa-search"></i></button>
                            </form>
                        </div>
                        <div class="fp__related_blog blog_sidebar wow fadeInUp" data-wow-duration="1s">
                            <h3>Latest Post</h3>
                            <ul>
                                @foreach ($latestposts as $blog)
                                    <li>
                                        <img src="{{ asset($blog->thumbnail) }}" alt="blog" class="img-fluid w-100">
                                        <div class="text">
                                            <a href="{{ route('blog.details', $blog->slug) }}">{!! $blog->title !!}</a>
                                            <p><i class="far fa-calendar-alt"></i>
                                                {{ $blog->created_at->format('d M Y') }}
                                            </p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="fp__blog_categori blog_sidebar wow fadeInUp" data-wow-duration="1s">
                            <h3>Categories</h3>
                            <ul>
                                @foreach ($blogcategory as $category)
                                    <li><a href="{{ route('blog', ['category' => $category->slug]) }}">{!! $category->name !!}
                                            <span>{{ $category->active_post_count }}</span></a></li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="fp__blog_tags blog_sidebar wow fadeInUp" data-wow-duration="1s">
                            <h3>Popular Tags</h3>
                            <ul>
                                @foreach ($populartags as $tag)
                                    <li><a href="{{ route('blog', ['tag_name' => $tag->slug]) }}">{!! $tag->name !!}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--BLOG DETAILS END-->
@endsection
