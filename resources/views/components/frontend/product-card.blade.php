<div class="fp__menu_item">
    <div class="fp__menu_item_img">
        <img src="{{ asset($product->thumbnail) }}" alt="{{ $product->slug }}" class="img-fluid w-100">
        <a class="category"
            href="{{ route('shop', ['category_name' => $product->category->slug]) }}">{{ $product->category->name }}</a>
    </div>

    <div class="fp__menu_item_text">
        <p class="rating">
            @for ($i = 1; $i <= 5; $i++)
                @if ($product->active_review_avg >= $i)
                    <i class="fas fa-star"></i>
                @else
                    <i class="far fa-star"></i>
                @endif
            @endfor
            <span>{{ $product->active_review_count }}</span>
        </p>
        <a class="title" href="{{ route('product.details', ['slug' => $product->slug]) }}">{!! Str::words($product->title, '3', '...') !!}</a>
        @if ($product->offer_price)
            <h5 class="price">{{ currencyPosition($product->offer_price) }}
                <del>{{ currencyPosition($product->price) }}</del>
            </h5>
        @else
            <h5 class="price">{{ currencyPosition($product->price) }}</h5>
        @endif
        <ul class="d-flex flex-wrap justify-content-center">
            <li>
                <a href="javascript:void();" id="{{ $product->id }}" onclick="quickView(this.id)"
                    data-bs-toggle="modal" data-bs-target="#cartModal"><i class="fas fa-shopping-basket"
                        aria-hidden="true"></i></a>
            </li>
            <li><a href="javascript:void();" id="{{ $product->id }}" onclick="addToWishlist(this.id)"><i
                        class="fal fa-heart"></i></a></li>
            <li><a href="{{ route('product.details', $product->slug) }}"><i class="far fa-eye"></i></a></li>
        </ul>
    </div>
</div>
