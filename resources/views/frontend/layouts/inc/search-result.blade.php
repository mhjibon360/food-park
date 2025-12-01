@forelse ($products as $product)
    <div class="d-flex align-items-center bg-white p-2 shadow-sm">
        <img src="{{ asset($product->thumbnail) }}" style="height: 80px !important;width:80px !important;"
            class=" img-fluid img-thumbnail" alt="{{ $product->slug }}">
        <div class=" ms-2">
            <a href="{{ route('product.details', ['slug' => $product->slug]) }}">
                <h4 class=" fw-bold text-capitalize" style="font-size: 18px;">{{ $product->title }}</h4>
            </a>
            <br class=" my-0">
            <div class=" search_price ms-2 mt-2">
                @if ($product->offer_price)
                    <h5 class="price" style="font-size: 16px;color: #f86f03;">
                        {{ currencyPosition($product->offer_price) }}
                        <del style="color: #010f1c;">{{ currencyPosition($product->price) }}</del>
                    </h5>
                @else
                    <h5 class="price" style="font-size: 16px;color: #f86f03;">
                        {{ currencyPosition($product->price) }}
                    </h5>
                @endif

            </div>
        </div>
    </div>
@empty
    <img src="https://img.freepik.com/premium-vector/file-folder-mascot-character-design-vector_166742-4413.jpg?semt=ais_hybrid&w=740&q=80"
        style="height: 300px;width:300px;object-fit:cover;" alt="">
@endforelse
