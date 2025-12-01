@extends('frontend.layouts.frontend-master')
@section('title', 'Checkout')
@section('main')
    <!-- BREADCRUMB START -->
    <section class="fp__breadcrumb" style="background: url({{ asset('frontend/images/counter_bg.jpg') }});">
        <div class="fp__breadcrumb_overlay">
            <div class="container">
                <div class="fp__breadcrumb_text">
                    <h1>Checkout</h1>
                    <ul>
                        <li><a href="{{ route('home.index') }}">Home</a></li>
                        <li><a href="javascript:void();">Checkout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- BREADCRUMB END -->

    <!-- CHECKOUT PAGE START -->
    <section class="fp__cart_view mt_125 xs_mt_95 mb_100 xs_mb_70">
        <div class="container">
            <div class="row">
                <!-- Billing Form -->
                <div class="col-lg-8 wow fadeInUp" data-wow-duration="1s">
                    <div class="fp__checkout_form">
                        <form method="get" action="{{ route('checkout.store') }}">
                            @csrf
                            @method('GET')
                            <!-- Hidden fields -->
                            @if (Session::has('coupon'))
                                <input type="hidden" name="findal_total_input"
                                    value="{{ session()->get('coupon')['coupon_discount_amount'] }}">
                            @else
                                <input type="hidden" name="findal_total_input" value="{{ Cart::total() }}">
                            @endif
                            <input type="hidden" name="delivery_charge_input" value="0">

                            <div class="row">
                                <div class="col-12 mb-3">
                                    <h5>Billing Address</h5>
                                </div>

                                <!-- Name -->
                                <div class="col-md-6 mb-3">
                                    <x-frontend.input type='text' name='name' value='{{ Auth::user()->name }}'
                                        required />
                                </div>

                                <!-- Email -->
                                <div class="col-md-6 mb-3">
                                    <x-frontend.input type='text' name='email' value='{{ Auth::user()->email }}'
                                        required />
                                </div>

                                <!-- Phone -->
                                <div class="col-12 mb-3">
                                    <x-frontend.input type='text' name='phone' value='{{ Auth::user()->phone }}'
                                        required />
                                </div>

                                <!-- Division -->
                                <div class="col-md-4 mb-3">
                                    <x-frontend.input type='select' name='division_id' id="division_id" required>
                                        <option value="" selected disabled>--Choose Division--</option>
                                        @foreach ($alldivisions as $division)
                                            <option value="{{ $division->id }}">{{ $division->name }}
                                                ({{ $division->bn_name }})
                                            </option>
                                        @endforeach
                                    </x-frontend.input>
                                </div>

                                <!-- District -->
                                <div class="col-md-4 mb-3">
                                    <x-frontend.input type='select' name='district_id' id="district_id" required>
                                        <option value="" selected disabled>--Choose District--</option>
                                    </x-frontend.input>
                                </div>

                                <!-- Upazila -->
                                <div class="col-md-4 mb-3">
                                    <x-frontend.input type='select' name='state_id' id="state_id" required>
                                        <option value="" selected disabled>--Choose Upazila--</option>
                                    </x-frontend.input>
                                </div>

                                <!-- Address -->
                                <div class="col-12 mb-3">
                                    <x-frontend.input type='text' name='address' value='{{ Auth::user()->address }}'
                                        required />
                                </div>

                                <!-- Post Code -->
                                <div class="col-12 mb-3">
                                    <x-frontend.input type='text' name='post_code' value='{{ Auth::user()->post_code }}'
                                        required />
                                </div>

                                <!-- Notes -->
                                <div class="col-12 mb-3">
                                    <h5>Additional Information</h5>
                                    <x-frontend.input type='textarea' name='notes' value='{{ Auth::user()->notes }}' />
                                </div>

                                <!-- Delivery & Total -->
                                <div class="col-12 mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span>Delivery Charge:</span>
                                        <span>{{ config('settings.site_currency_icon') }} <span
                                                class="delivery_charge">0</span></span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span>Total Price:</span>
                                        <span>{{ config('settings.site_currency_icon') }} <span class="findal_total">
                                                @if (Session::has('coupon'))
                                                    {{ round(Session::get('coupon')['coupon_discount']) }}
                                                @else
                                                    {{ Cart::total() }}
                                                @endif
                                            </span></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Methods -->
                            <div class="row mt-4">
                                <div class="col-12 mb-3">
                                    <h5>Payment Method</h5>
                                </div>

                                @php
                                    $payments = [
                                        [
                                            'name' => 'paypal',
                                            'img' => 'https://logowik.com/content/uploads/images/897_paypal.jpg',
                                            'desc' => 'Secure online payment',
                                        ],
                                        [
                                            'name' => 'stripe',
                                            'img' =>
                                                'https://assets.techrepublic.com/uploads/2024/10/tr_20241002-stripe-review.jpg',
                                            'desc' => 'Credit & Debit card payments',
                                        ],
                                        [
                                            'name' => 'bkash',
                                            'img' =>
                                                'https://www.dailypost.net/media/imgAll/2023September/mb-20240725111132.jpg',
                                            'desc' => 'Mobile wallet',
                                        ],
                                        [
                                            'name' => 'Razorpay',
                                            'img' =>
                                                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQVONhswtSNp7sIu6tBPY6wHZu_cpVMcbFzKCiXpJQb4WZd1anUhiIsXhLuT4lRi5_ZRlY&usqp=CAU',
                                            'desc' => 'Mobile wallet',
                                        ],
                                        [
                                            'name' => 'cash on delivery',
                                            'img' =>
                                                'https://static.vecteezy.com/system/resources/thumbnails/020/960/669/small/fast-and-free-delivery-design-template-free-delivery-icons-fast-shipping-courier-service-cash-on-delivery-badges-vector.jpg',
                                            'desc' => 'Cash On Delivery',
                                        ],
                                    ];
                                @endphp

                                @foreach ($payments as $payment)
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                        <label
                                            class="payment-card d-flex flex-column align-items-center p-3 shadow-sm rounded-3 text-center mb-3">
                                            <input type="radio" name="payment_method" value="{{ $payment['name'] }}"
                                                class="d-none">
                                            <img src="{{ $payment['img'] }}" alt="{{ ucfirst($payment['name']) }}"
                                                class="img-fluid mb-2" style="max-height:100px; object-fit:contain;">
                                            <h6 class="mb-1">{{ ucfirst($payment['name']) }}</h6>
                                            <p class="text-muted small">{{ $payment['desc'] }}</p>
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                            <button type="submit" class="common_btn mt-3 w-100">Place Order</button>
                        </form>
                    </div>
                </div>

                <!-- Cart Summary Sidebar -->
                <div class="col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="card">
                        <div class="card-header">
                            <h6>My Order Products</h6>
                        </div>
                        <div class="card-body checkout_content" id="checkout_content">
                            @foreach (Cart::content() as $product)
                                <div class="my-2 border rounded p-2 d-flex align-items-center">
                                    <img src="{{ asset('frontend/images/banner2_img_2.jpg') }}" class="img-thumbnail me-2"
                                        style="height:50px;width:100px;" alt="">
                                    <div class="flex-grow-1">
                                        <h6><a
                                                href="{{ route('product.details', ['slug' => $product->options->slug]) }}">{{ $product->name }}</a>
                                        </h6>
                                        <small>Price: {{ currencyPosition($product->price) }}</small>
                                    </div>
                                    <div class="text-center">
                                        <button class="btn btn-danger btn-sm" id="{{ $product->rowId }}" type="button"
                                            onclick="cartDecrement(this.id)">-</button>
                                        <input type="text" value="{{ $product->qty }}"
                                            class="form-control form-control-sm my-1" style="width:50px;" readonly>
                                        <button class="btn btn-success btn-sm" id="{{ $product->rowId }}" type="button"
                                            onclick="cartIncrement(this.id)">+</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CHECKOUT PAGE END -->
@endsection

@push('front_script')
    <style>
        .payment-card {
            cursor: pointer;
            border: 2px solid #e0e0e0;
            transition: 0.3s;
            background-color: #fff;
        }

        .payment-card:hover {
            border-color: #0d6efd;
            background-color: #f0f7ff;
        }

        .payment-card.selected {
            border-color: #0d6efd;
            background-color: #e7f1ff;
        }

        .payment-card h6 {
            font-weight: 600;
        }

        .payment-card p {
            font-size: 0.85rem;
            margin-bottom: 0;
        }
    </style>

    <script>
        $(document).ready(function() {
            // Division → District
            $(document).on('change', '#division_id', function() {
                var division_id = $(this).val();
                $.get(route('select.district'), {
                    division_id: division_id
                }, function(response) {
                    var html = '<option selected disabled>--Choose District--</option>';
                    $.each(response, function(key, value) {
                        html +=
                            `<option value="${value.id}">${value.name} (${value.bn_name})</option>`;
                    });
                    $('#district_id').html(html);
                    $('#district_id').niceSelect('update');
                }, 'json');
            });

            // District → Upazila
            $(document).on('change', '#district_id', function() {
                var district_id = $(this).val();
                $.get(route('select.state'), {
                    district_id: district_id
                }, function(response) {
                    var html = '<option selected disabled>--Choose Upazila--</option>';
                    $.each(response, function(key, value) {
                        html +=
                            `<option value="${value.id}">${value.name} (${value.bn_name})</option>`;
                    });
                    $('#state_id').html(html);
                    $('#state_id').niceSelect('update');
                }, 'json');
            });

            // Delivery charge update
            $('#division_id').change(function() {
                var division_id = $(this).val();
                $.get(route('get.delivery.charge'), {
                    division_id: division_id
                }, function(response) {
                    $('.delivery_charge').text(response.delivery_charge);
                    $('.findal_total').text(response.finaltotalprice);
                    $('.findal_total_input').val(response.finaltotalprice);
                    $('.delivery_charge_input').val(response.delivery_charge);
                }, 'json');
            });

            // Payment card select
            $('.payment-card').click(function() {
                $('.payment-card').removeClass('selected');
                $(this).addClass('selected');
                $(this).find('input[type=radio]').prop('checked', true);
            });

            // Optionally preselect first payment
            $('.payment-card:first').click();
        });
    </script>
@endpush
