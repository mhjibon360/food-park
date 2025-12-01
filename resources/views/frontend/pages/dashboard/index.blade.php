@extends('frontend.layouts.frontend-master')
@section('title', 'dashboard')
@push('front_style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.12.4/build/css/intlTelInput.css">
    <style>
        .iti {
            display: block !important;
        }

        .iti__selected-country {
            height: 30px;
            max-height: 100%;
        }

        .iti__country-container {
            /* top: -28px !important; */
        }
    </style>
@endpush
@section('main')
    <!--BREADCRUMB START-->
    <section class="fp__breadcrumb" style="background: url({{ asset('frontend') }}/images/counter_bg.jpg);">
        <div class="fp__breadcrumb_overlay">
            <div class="container">
                <div class="fp__breadcrumb_text">
                    <h1>dashboard</h1>
                    <ul>
                        <li><a href="{{ route('home.index') }}">home</a></li>
                        <li><a href="javascript:void();">dashboard</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!--BREADCRUMB END-->


    <!--DASHBOARD START-->
    <section class="fp__dashboard mt_120 xs_mt_90 mb_100 xs_mb_70">
        <div class="container">
            <div class="fp__dashboard_area">
                <div class="row">
                    <div class="col-xl-3 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                        <div class="fp__dashboard_menu">
                            <div class="dasboard_header">
                                <div class="dasboard_header_img">
                                    <img src="{{ isset(Auth::user()->photo) ? asset(Auth::user()->photo) : Avatar::create(Auth::user()->name)->toBase64() }}"
                                        alt="{{ Auth::user()->name }}" class="img-fluid w-100 photo_preview"
                                        id="photo_preview">
                                    <form action="{{ route('profile.photo.update') }}" method="post" class=" w-full"
                                        style="width: 100%;" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="id" value="{{ Auth::user()->id }}">
                                        <label for="upload"><i class="far fa-camera"></i></label>
                                        <input type="file" id="upload" class="photo" name="photo" hidden>
                                        <button style="display: none;margin-bottom:20px;" id="photo_update_button"
                                            class="photo_update_button common_btn btn-sm mt-2  mb-4 w-full bg-info">upload
                                            now</button>
                                    </form>
                                </div>
                                <h2>{{ Auth::user()->name }}</h2>

                                <a href="{{ route('live.chat') }}" class="mt-2 common_btn"> Live Chat </a>
                            </div>
                            <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist"
                                aria-orientation="vertical">
                                <button class="nav-link active" id="v-pills-home-tab" data-bs-toggle="pill"
                                    data-bs-target="#v-pills-home" type="button" role="tab"
                                    aria-controls="v-pills-home" aria-selected="true"><span><i
                                            class="fas fa-user"></i></span> Parsonal Info</button>



                                <button class="nav-link" id="v-pills-profile-tab" data-bs-toggle="pill"
                                    data-bs-target="#v-pills-profile" type="button" role="tab"
                                    aria-controls="v-pills-profile" aria-selected="false"><span><i
                                            class="fas fa-bags-shopping"></i></span> Order</button>

                                <button class="nav-link" id="v-pills-messages-tab2" data-bs-toggle="pill"
                                    data-bs-target="#v-pills-messages2" type="button" role="tab"
                                    aria-controls="v-pills-messages2" aria-selected="false"><span><i
                                            class="far fa-heart"></i></span> wishlist</button>

                                <button class="nav-link" id="v-pills-messages-tab" data-bs-toggle="pill"
                                    data-bs-target="#v-pills-messages" type="button" role="tab"
                                    aria-controls="v-pills-messages" aria-selected="false"><span><i
                                            class="fas fa-star"></i></span> Reviews</button>

                                <button class="nav-link w-full" id="v-pills-settings-tab" data-bs-toggle="pill"
                                    data-bs-target="#v-pills-settings" type="button" role="tab"
                                    aria-controls="v-pills-settings" aria-selected="false"><span><i
                                            class="fas fa-user-lock"></i></span> Change Password </button>

                                <button class="nav-link w-full" id="v-pills-track-tab" data-bs-toggle="pill"
                                    data-bs-target="#v-pills-track" type="button" role="tab"
                                    aria-controls="v-pills-track" aria-selected="false"><span><i
                                            class="fas fa-user-lock"></i></span> Track Order </button>



                                <form action="{{ route('logout') }}" method="post">
                                    @csrf
                                    <button class="nav-link w-full" type="button" style="width: 100%!important;"
                                        onclick="event.preventDefault();this.closest('form').submit();"> <span> <i
                                                class="fas fa-sign-out-alt"></i>
                                        </span> Logout</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-9 col-lg-8 wow fadeInUp" data-wow-duration="1s">
                        <div class="fp__dashboard_content">
                            <div class="tab-content" id="v-pills-tabContent">

                                <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel"
                                    aria-labelledby="v-pills-home-tab">
                                    <div class="fp_dashboard_body">
                                        <h3>Welcome to your Profile</h3>

                                        <div class="fp__dsahboard_overview">
                                            <div class="row">
                                                <div class="col-xl-4 col-sm-6 col-md-4">
                                                    <div class="fp__dsahboard_overview_item">
                                                        <span class="icon"><i class="far fa-shopping-basket"></i></span>
                                                        <h4>total order <span>({{ $totalorders }})</span></h4>
                                                    </div>
                                                </div>
                                                <div class="col-xl-4 col-sm-6 col-md-4">
                                                    <div class="fp__dsahboard_overview_item green">
                                                        <span class="icon"><i class="far fa-shopping-basket"></i></span>
                                                        <h4>Completed <span>({{ $completeorders }})</span></h4>
                                                    </div>
                                                </div>
                                                <div class="col-xl-4 col-sm-6 col-md-4">
                                                    <div class="fp__dsahboard_overview_item red">
                                                        <span class="icon"><i class="far fa-shopping-basket"></i></span>
                                                        <h4>cancel <span>({{ $cancelorders }})</span></h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="fp_dash_personal_info">
                                            <h4>Parsonal Information
                                                <a class="dash_info_btn">
                                                    <span class="edit">edit</span>
                                                    <span class="cancel">cancel</span>
                                                </a>
                                            </h4>

                                            <div class="personal_info_text">
                                                <p><span>Name:</span> {{ Auth::user()->name }}</p>
                                                <p><span>Email:</span> {{ Auth::user()->email }}</p>
                                                <p><span>Username:</span> {{ Auth::user()->username }} </p>
                                                <p><span>Phone:</span> {{ Auth::user()->phone }}</p>
                                                <p><span>Address:</span> {{ Auth::user()->address }}</p>
                                            </div>

                                            <div class="fp_dash_personal_info_edit comment_input p-0">
                                                <form action="{{ route('profile.update') }}" method="POST"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" value="{{ Auth::user()->id }}" name="id">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <x-frontend.input type='text' name='name'
                                                                value='{{ Auth::user()->name }}' />
                                                        </div>
                                                        <div class="col-xl-6 col-lg-6">
                                                            <x-frontend.input type='email' name='email'
                                                                value='{{ Auth::user()->email }}' />
                                                        </div>
                                                        <div class="col-xl-6 col-lg-6">
                                                            <x-frontend.input type='text' name='phone'
                                                                value='{{ Auth::user()->phone }}' />
                                                        </div>
                                                        <div class="col-xl-6 col-lg-6">
                                                            <x-frontend.input type='text' name='username'
                                                                value='{{ Auth::user()->username }}' />
                                                        </div>
                                                        <div class="col-xl-6 col-lg-6">
                                                            <x-frontend.input type='text' name='address'
                                                                value='{{ Auth::user()->address }}' />
                                                        </div>
                                                        <div class="col-xl-12">
                                                            <button type="submit" class="common_btn">update</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>



                                <div class="tab-pane fade" id="v-pills-profile" role="tabpanel"
                                    aria-labelledby="v-pills-profile-tab">
                                    <div class="fp_dashboard_body">
                                        <h3>order list</h3>
                                        <div class="fp_dashboard_order">
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <tbody>
                                                        <tr class="t_header">
                                                            <th>Order</th>
                                                            <th>Date</th>
                                                            <th>Status</th>
                                                            <th>Paid/Unpad</th>
                                                            <th>Amount</th>
                                                            <th>Action</th>
                                                        </tr>
                                                        @forelse ($orders as $order)
                                                            <tr>
                                                                <td>
                                                                    <h5>#{{ $order->order_number }}</h5>
                                                                </td>
                                                                <td>
                                                                    <p>{{ $order->created_at->diffForHumans() }}</p>
                                                                </td>
                                                                <td>
                                                                    @if ($order->status == 'pending')
                                                                        <span class="active">pending</span>
                                                                    @elseif ($order->status == 'progress')
                                                                        <span class="active">progress</span>
                                                                    @elseif ($order->status == 'delivered')
                                                                        <span class="complete">delivered</span>
                                                                    @else
                                                                        <span class="cancel">calcel</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <h5>
                                                                        @if ($order->payment_type == 'online')
                                                                            <span
                                                                                class="text-info">{{ $order->payment_type }}</span>
                                                                        @else
                                                                            <span
                                                                                class="text-primary">{{ $order->payment_type }}</span>
                                                                        @endif
                                                                    </h5>
                                                                </td>
                                                                <td>
                                                                    <h5>{{ currencyPosition($order->amount) }}</h5>
                                                                </td>
                                                                <td><a href="{{ route('order.details', $order->id) }}"
                                                                        class="view_invoice">View Details</a></td>
                                                            </tr>
                                                        @empty
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        {{-- <div class="fp__invoice">
                                            <a class="go_back"><i class="fas fa-long-arrow-alt-left"></i> go back</a>
                                            <div class="fp__track_order">
                                                <ul>
                                                    <li class="active">order pending</li>
                                                    <li>order accept</li>
                                                    <li>order process</li>
                                                    <li>on the way</li>
                                                    <li>Completed</li>
                                                </ul>
                                            </div>
                                            <div class="fp__invoice_header">
                                                <div class="header_address">
                                                    <h4>invoice to</h4>
                                                    <p>{{ $order->address }}</p>
                                                    <p>{{ $order->phone }}</p>
                                                </div>
                                                <div class="header_address">
                                                    <p><b>invoice no: </b><span>{{ $order->invoice_no }}</span></p>
                                                    <p><b>Order ID:</b> <span> #{{ $order->order_number }}</span></p>
                                                    <p><b>date:</b> <span> {{ $order->created_at->format('d-M-Y') }}</span></p>
                                                </div>
                                            </div>
                                            <div class="fp__invoice_body">
                                                <div class="table-responsive">
                                                    <table class="table table-striped">
                                                        <tbody>
                                                            <tr class="border_none">
                                                                <th class="sl_no">SL</th>
                                                                <th class="package">item description</th>
                                                                <th class="price">Price</th>
                                                                <th class="qnty">Quantity</th>
                                                                <th class="total">Total</th>
                                                            </tr>
                                                            <tr>
                                                                <td class="sl_no">01</td>
                                                                <td class="package">
                                                                    <p>Hyderabadi Biryani</p>
                                                                    <span class="size">small</span>
                                                                    <span class="coca_cola">coca-cola</span>
                                                                    <span class="coca_cola2">7up</span>
                                                                </td>
                                                                <td class="price">
                                                                    <b>$120</b>
                                                                </td>
                                                                <td class="qnty">
                                                                    <b>2</b>
                                                                </td>
                                                                <td class="total">
                                                                    <b>$240</b>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="sl_no">02</td>
                                                                <td class="package">
                                                                    <p>Daria Shevtsova</p>
                                                                    <span class="size">medium</span>
                                                                    <span class="coca_cola">coca-cola</span>
                                                                </td>
                                                                <td class="price">
                                                                    <b>$120</b>
                                                                </td>
                                                                <td class="qnty">
                                                                    <b>2</b>
                                                                </td>
                                                                <td class="total">
                                                                    <b>$240</b>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="sl_no">03</td>
                                                                <td class="package">
                                                                    <p>Hyderabadi Biryani</p>
                                                                    <span class="size">large</span>
                                                                    <span class="coca_cola2">7up</span>
                                                                </td>
                                                                <td class="price">
                                                                    <b>$120</b>
                                                                </td>
                                                                <td class="qnty">
                                                                    <b>2</b>
                                                                </td>
                                                                <td class="total">
                                                                    <b>$240</b>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="sl_no">04</td>
                                                                <td class="package">
                                                                    <p>Hyderabadi Biryani</p>
                                                                    <span class="size">medium</span>
                                                                    <span class="coca_cola">coca-cola</span>
                                                                    <span class="coca_cola2">7up</span>
                                                                </td>
                                                                <td class="price">
                                                                    <b>$120</b>
                                                                </td>
                                                                <td class="qnty">
                                                                    <b>2</b>
                                                                </td>
                                                                <td class="total">
                                                                    <b>$240</b>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="sl_no">05</td>
                                                                <td class="package">
                                                                    <p>Daria Shevtsova</p>
                                                                    <span class="size">large</span>
                                                                </td>
                                                                <td class="price">
                                                                    <b>$120</b>
                                                                </td>
                                                                <td class="qnty">
                                                                    <b>2</b>
                                                                </td>
                                                                <td class="total">
                                                                    <b>$240</b>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="sl_no">04</td>
                                                                <td class="package">
                                                                    <p>Hyderabadi Biryani</p>
                                                                    <span class="size">medium</span>
                                                                    <span class="coca_cola">coca-cola</span>
                                                                    <span class="coca_cola2">7up</span>
                                                                </td>
                                                                <td class="price">
                                                                    <b>$120</b>
                                                                </td>
                                                                <td class="qnty">
                                                                    <b>2</b>
                                                                </td>
                                                                <td class="total">
                                                                    <b>$240</b>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="sl_no">04</td>
                                                                <td class="package">
                                                                    <p>Hyderabadi Biryani</p>
                                                                    <span class="size">medium</span>
                                                                    <span class="coca_cola">coca-cola</span>
                                                                    <span class="coca_cola2">7up</span>
                                                                </td>
                                                                <td class="price">
                                                                    <b>$120</b>
                                                                </td>
                                                                <td class="qnty">
                                                                    <b>2</b>
                                                                </td>
                                                                <td class="total">
                                                                    <b>$240</b>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <td class="package" colspan="3">
                                                                    <b>sub total</b>
                                                                </td>
                                                                <td class="qnty">
                                                                    <b>12</b>
                                                                </td>
                                                                <td class="total">
                                                                    <b>$755</b>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="package coupon" colspan="3">
                                                                    <b>(-) Discount coupon</b>
                                                                </td>
                                                                <td class="qnty">
                                                                    <b></b>
                                                                </td>
                                                                <td class="total coupon">
                                                                    <b>$0.00</b>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="package coast" colspan="3">
                                                                    <b>(+) Shipping Cost</b>
                                                                </td>
                                                                <td class="qnty">
                                                                    <b></b>
                                                                </td>
                                                                <td class="total coast">
                                                                    <b>$10.00</b>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="package" colspan="3">
                                                                    <b>Total Paid</b>
                                                                </td>
                                                                <td class="qnty">
                                                                    <b></b>
                                                                </td>
                                                                <td class="total">
                                                                    <b>$765</b>
                                                                </td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                            <a class="print_btn common_btn" href="#"><i class="far fa-print"></i>
                                                print
                                                PDF</a>

                                        </div> --}}
                                    </div>
                                </div>

                                <div class="tab-pane fade " id="v-pills-messages2" role="tabpanel"
                                    aria-labelledby="v-pills-messages-tab2">
                                    <div class="fp_dashboard_body">
                                        <h3>wishlist</h3>
                                        <div class="fp__dashoard_wishlist">
                                            <div class="row">
                                                @foreach ($wishlits['default'][0] as $product)
                                                    <div class="col-xl-4 col-sm-6 col-lg-6">
                                                        <x-frontend.product-card :product="$product" />
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="v-pills-messages" role="tabpanel"
                                    aria-labelledby="v-pills-messages-tab">
                                    <div class="fp_dashboard_body dashboard_review">
                                        <h3>review</h3>
                                        <div class="fp__review_area">
                                            <div class="fp__comment pt-0 mt_20">
                                                @foreach ($myreviews as $review)
                                                    <div class="fp__single_comment m-0 border-0">
                                                        <img src="{{ asset($review->product->thumbnail) }}"
                                                            alt="review" class="img-fluid">
                                                        <div class="fp__single_comm_text">
                                                            <h3><a
                                                                    href="{{ route('product.details', ['slug' => $review->product->slug]) }}">{{ $review->product->title }}</a>
                                                                <span>{{ $review->created_at->format('d M Y') }}
                                                                </span>
                                                            </h3>
                                                            <span class="rating">
                                                                @for ($i = 0; $i < $review->rating; $i++)
                                                                    <i class="fas fa-star"></i>
                                                                @endfor
                                                                @for ($i = 0; $i < 5 - $review->rating; $i++)
                                                                    <i class="fal fa-star"></i>
                                                                @endfor
                                                                <b>({{ $review->product->review()->count() }})</b>
                                                            </span>
                                                            <p>{{ $review->message }}</p>
                                                            @if ($review->status == 'active')
                                                                <span class="status active">active</span>
                                                            @else
                                                                <span class="status inactive">inactive</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="v-pills-settings" role="tabpanel"
                                    aria-labelledby="v-pills-settings-tab">
                                    <div class="fp_dashboard_body fp__change_password">
                                        <div class="fp__review_input">
                                            <h3>change password</h3>
                                            <div class="comment_input pt-0">
                                                <form method="POST" action="{{ route('user.password.update') }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" value="{{ Auth::user()->id }}" name="id">

                                                    <div class="row">
                                                        <div class="col-xl-6">
                                                            <x-frontend.input type='password' name='password'
                                                                placeholder='password' />
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <x-frontend.input type='password' name='new_password'
                                                                placeholder='new password' />
                                                        </div>
                                                        <div class="col-xl-12">
                                                            <x-frontend.input type='password' name='confirm_password'
                                                                placeholder='confirm password' />
                                                            <button type="submit"
                                                                class="common_btn mt_20">submit</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="v-pills-track" role="tabpanel"
                                    aria-labelledby="v-pills-track-tab">
                                    <div class="fp_dashboard_body fp__change_password">
                                        <div class="fp__review_input">
                                            <h3>Track Order</h3>
                                            <div class="comment_input pt-0">
                                                <div>
                                                    <div class="row">
                                                        <div class="col-xl-12">
                                                            <x-frontend.input type='text' name='order_number'
                                                                placeholder='Please enter your order number' />
                                                            <button type="button" id="track_order_submit"
                                                                class="track_order_submit common_btn mt_20">Track</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="order_tracking_data" id="order_tracking_data">

                                        </div>








                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
@push('front_script')
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.12.4/build/js/intlTelInput.min.js"></script>
    <script>
        const input = document.querySelector("#phone");
        window.intlTelInput(input, {
            loadUtils: () => import("https://cdn.jsdelivr.net/npm/intl-tel-input@25.12.4/build/js/utils.js"),
        });
    </script>
    <script>
        $(document).ready(function() {
            $(document).on('change', '.photo', function(e) {
                photo_preview.src = URL.createObjectURL(e.target.files['0']);
                $('#photo_update_button').show();
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $(document).on('click', '.track_order_submit', function(e) {
                e.preventDefault();
                var order_number = $('#order_number').val();
                $.ajax({
                    type: "GET",
                    url: route('order.track'),
                    data: {
                        order_number: order_number,
                    },
                    // dataType: "html",
                    beforeSend: function() {
                        $('.track_order_submit').html('Tracking...');
                    },
                    success: function(response) {
                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'top-right',
                            // iconColor: 'white',
                            customClass: {
                                popup: 'colored-toast',
                            },
                            showConfirmButton: false,
                            timer: 3500,
                            timerProgressBar: true,
                        });

                        if (response.error) {
                            $('#order_tracking_data').html('');
                            Toast.fire({
                                icon: 'error',
                                title: response.error,
                            });

                        } else {
                            $('#order_tracking_data').html(response);
                        }
                    },
                    complete: function() {
                        $('.track_order_submit').html('Track');
                    }
                });
            });
        });
    </script>
@endpush
