@if (Session::has('coupon'))
    <h6>total cart</h6>
    <p>Coupon: <span>{{ Session::get('coupon')['code'] }} &nbsp; <i onclick="removeCoupon()" style="cursor: pointer "
                class="far fa-times text-danger" aria-hidden="true"></i></span></p>

    <p>Amount: <span>{{ currencyPosition(Cart::total()) }}</span></p>
    <p>Discount: <span>{{ Session::get('coupon')['discount'] }}
            {{ Session::get('coupon')['discount_type'] == 'percent' ? '%' : '' }}</span>
    </p>
    <p>subtotal: <span>{{ currencyPosition(Session::get('coupon')['coupon_discount']) }}</span></p>
    <p class="total"><span>total:</span>
        <span>{{ currencyPosition(Session::get('coupon')['coupon_discount']) }}</span>
    </p>
@else
    <h6>total cart</h6>
    <p>subtotal: <span>{{ currencyPosition(Cart::total()) }}</span></p>
    <p class="total"><span>total:</span> <span>{{ currencyPosition(Cart::total()) }}</span></p>
    <form>
        <input type="text" placeholder="Coupon Code" id="coupon_code" class="coupon_code" name="coupon_code">
        <button type="button" id="coupon_apply" class="coupon_apply" onclick="couponApply()">apply</button>
    </form>
@endif
