@foreach ($cartproducts as $product)
    <li>
        <div class="menu_cart_img">
            <img src="{{ asset($product->options->thumbnail) }}" alt="menu" class="img-fluid w-100">
        </div>
        <div class="menu_cart_text">
            <a class="title"
                href="{{ route('product.details', ['slug' => $product->options->slug]) }}">{{ $product->name }}</a>
            @if ($product->options->size_name)
                <p class="size">
                    {{ $product->options->size_name }} -
                    ({{ currencyPosition($product->options->size_price) }})
                </p>
            @endif
            @foreach ($product->options->options as $opt)
                <span class="extra">{{ $opt['name'] }}</span>
            @endforeach
            @if ($product->price)
                <p class="price"> {{ currencyPosition($product->price) }} <span class=" text-black">*</span> {{ $product->qty }}</p>
            @else
                {{-- <p class="price">$99.00 <del>$110.00</del></p> --}}
            @endif

        </div>
        <span class="del_icon remove_mini_cart_item" id="{{ $product->rowId }}" onclick="removeMiniCartItem(this.id)"><i
                class="fal fa-times"></i></span>
    </li>
@endforeach
