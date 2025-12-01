<div class="modal-body">
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fal fa-times"></i></button>
    <div class="fp__cart_popup_img">
        <img src="{{ asset($product->thumbnail) }}" alt="menu" class="img-fluid w-100">
    </div>
    <form class="fp__menu_details_text cart_form" id="cart_form">
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <input type="hidden" id="main_price" class="main_price"
            value="{{ $product->offer_price ? $product->offer_price : $product->price }}" name="main_price">
        <div class="fp__cart_popup_text">
            <a href="#" class="title">{{ $product->title }}</a>
            <p class="rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
                <i class="far fa-star"></i>
                <span>(201)</span>
            </p>
            @if ($product->offer_price)
                <h4 class="price">{{ currencyPosition($product->offer_price) }}
                    <del>{{ currencyPosition($product->price) }}</del>
                </h4>
            @else
                <h4 class="price">{{ currencyPosition($product->price) }} </h4>
            @endif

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
                            <input class="form-check-input checkbox" type="checkbox" value="{{ $option->id }}"
                                id="option-{{ $option->name }}" data-price="{{ $option->price }}"
                                name="product_ptions[]">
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
                        <button type="button" class="btn btn-danger cart_qty_decrement" id="cart_qty_decrement"><i
                                class="fal fa-minus"></i></button>
                        <input type="number" value="1" min="1" name="quantity" id="quantity"
                            class="quantity" style="width: 110px; ">
                        <button type="button" class="btn btn-success cart_qty_increment " id="cart_qty_increment"><i
                                class="fal fa-plus"></i></button>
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
                <li><button class="common_btn add_to_cart" type="submit" id="add_to_cart">add to cart</button></li>
            </ul>
        </div>
    </form>
</div>
