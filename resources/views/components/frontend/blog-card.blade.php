<div class="fp__single_blog">
    <a href="#" class="fp__single_blog_img">
        <img src="{{ asset($blog->thumbnail) }}" alt="blog" class="img-fluid w-100">
    </a>
    <div class="fp__single_blog_text">
        <a class="category" href="#">{{ $blog->category->name }}</a>
        <ul class="d-flex flex-wrap mt_15">
            <li><i class="fas fa-user"></i>{{ $blog->user->name }}</li>
            <li><i class="fas fa-calendar-alt"></i> {{ $blog->created_at->format('d M Y') }}</li>
            <li><i class="fas fa-eye"></i> {{ views($blog)->count() }} views </li>
        </ul>
        <a class="title" href="{{ route('blog.details', $blog->slug) }}">{{ Str::words($blog->title, '7', '...') }}</a>
    </div>
</div>
