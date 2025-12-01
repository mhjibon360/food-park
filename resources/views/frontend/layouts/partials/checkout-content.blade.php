@foreach (Cart::content() as $product)
    <div class="my-2 border">
        <img src="{{ asset('frontend/images/banner2_img_2.jpg') }}" class=" img-thumbnail"
            style="height: 50px;width:100px;" alt="">
        <div class="p-2">
            <h6><a href="{{ route('product.details', ['slug' => $product->options->slug]) }}">{{ $product->name }}</a>
            </h6>
            <strong class=" my-2">price: {{ currencyPosition($product->price) }}</strong>
            <hr>
            @if ($product->options->size_name)
                <p> {{ $product->options->size_name }}
                    ({{ currencyPosition($product->options->size_price) }})
                </p>
                <hr>
            @endif
            @foreach ($product->options->options as $item)
                <p>{{ $item['name'] }} ({{ currencyPosition($item['price']) }})
                </p>
                <hr>
            @endforeach
        </div>
        <div class="card-footer">
            <div class="quentity_btn">
                <button class="btn btn-danger" id="{{ $product->rowId }}" type="button"
                    {{ $product->qty > 1 ? '' : 'disabled' }} onclick="cartDecrement(this.id)"><i
                        class="fal fa-minus"></i></button>
                <input type="text" placeholder="1" value="{{ $product->qty }}" name="cart_qty">
                <button class="btn btn-success" id="{{ $product->rowId }}" type="button"
                    onclick="cartIncrement(this.id)"><i class="fal fa-plus"></i></button>
            </div>
        </div>
    </div>
@endforeach
