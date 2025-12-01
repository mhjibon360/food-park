@extends('frontend.layouts.frontend-master')
@section('title', 'dashboard')
@section('main')
    <!--BREADCRUMB START-->
    <section class="fp__breadcrumb" style="background: url({{ asset('frontend') }}/images/counter_bg.jpg);">
        <div class="fp__breadcrumb_overlay">
            <div class="container">
                <div class="fp__breadcrumb_text">
                    <h1>order no: {{ $order->order_number }}</h1>
                    <ul>
                        <li><a href="{{ route('home.index') }}">home</a></li>
                        <li><a href="{{ route('dashboard') }}">dashboard</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!--BREADCRUMB END-->


    <!--DASHBOARD START-->
    <section class="fp__dashboard mt_120 xs_mt_90 mb_100 xs_mb_70">
        <div class="container">
            <div class="fp_dashboard_body">
                <h3>order - #{{ $order->invoice_no }}</h3>
                <div class="fp__invoice" style="display: block;">
                    <a class="go_back" href="{{ route('dashboard') }}"><i class="fas fa-long-arrow-alt-left"
                            aria-hidden="true"></i> go back</a>
                    <div class="fp__track_order">
                        <ul>
                            @if ($order->status == 'pending')
                                <li class="active" style="width: 33.33%">order pending</li>
                                <li style="width: 33.33%">order process</li>
                                <li style="width: 33.33%">Delivered</li>
                            @elseif ($order->status == 'progress')
                                <li class="active" style="width: 33.33%">order pending</li>
                                <li class="active" style="width: 33.33%">order process</li>
                                <li style="width: 33.33%">Delivered</li>
                            @else
                                <li class="active" style="width: 33.33%">order pending</li>
                                <li class="active" style="width: 33.33%">order process</li>
                                <li class="active" style="width: 33.33%">Delivered</li>
                            @endif

                        </ul>
                    </div>
                    @php
                        $division = DB::table('divisions')->where('id', $order->division_id)->first();
                        $district = DB::table('districts')->where('id', $order->district_id)->first();
                        $upazila = DB::table('upazilas')->where('id', $order->state_id)->first();
                        // dd($upazila);
                    @endphp
                    <div class="fp__invoice_header">
                        <div class="header_address">
                            <h4>invoice to</h4>
                            <p>Name:{{ $order->name }}</p>
                            <p>E-mail:{{ $order->email }}</p>
                            <p>Address:{{ $order->address }}</p>
                            <p>Post code:#{{ $order->post_code }}</p>
                            <p>Phone:{{ $order->phone }}</p>
                            <p>Division:{{ $division->name }} ({{ $division->bn_name }})</p>
                            <p>District:{{ $district->name }} ({{ $district->bn_name }})</p>
                            <p>Upazila:{{ $upazila->name }} ({{ $upazila->bn_name }})</p>
                            <p>Notes:{{ $order->notes }}</p>
                        </div>
                        <div class="header_address">
                            <p><b>invoice no: </b><span>{{ $order->invoice_no }}</span></p>
                            <p><b>Order ID:</b> <span> #{{ $order->order_number }}</span></p>
                            <p><b>date:</b> <span> {{ $order->created_at->format('l,d-M-Y') }}</span></p>
                            <p><b>Payment Method:</b> <span> {{ $order->payment_method }}</span></p>
                            <p><b>Payment Type:</b> <span> {{ $order->payment_type }}</span></p>
                            <p><u>Status:</u>
                                <span>
                                    @if ($order->status == 'pending')
                                        <u class=" text-warning">pending</u>
                                    @elseif ($order->status == 'progress')
                                        <u class=" text-info">processing</u>
                                    @elseif ($order->status == 'delivired')
                                        <u class=" text-success">delivired</u>
                                    @else
                                        <u class=" text-danger">cancel</u>
                                    @endif
                                </span>
                            </p>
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
                                    @php
                                        $qtytotal = 0;
                                        $totalprice = 0;
                                    @endphp
                                    @foreach ($order->orderdetails as $details)
                                        <tr>
                                            <td class="sl_no">{{ $loop->index + 1 }}</td>
                                            <td class="package">
                                                <p>{{ $details->products->title }}</p>
                                                <span class="size">{{ $details->size }}</span>
                                                <span class="coca_cola">{{ $details->options }}</span>
                                            </td>
                                            <td class="price">
                                                <b>{{ currencyPosition($details->price) }} </b>
                                            </td>
                                            <td class="qnty">
                                                <b>{{ $details->qty }}</b>
                                            </td>
                                            <td class="total">
                                                <b>{{ currencyPosition($details->price * $details->qty) }}</b>
                                            </td>
                                        </tr>
                                        @php
                                            $qtytotal += $details->qty;
                                            $totalprice += $details->price * $details->qty;
                                        @endphp
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td class="package" colspan="3">
                                            <b>sub total</b>
                                        </td>
                                        <td class="qnty">
                                            <b>{{ $qtytotal }}</b>
                                        </td>
                                        <td class="total">
                                            <b>{{ currencyPosition($totalprice) }}</b>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="package coupon" colspan="3">
                                            <b>(-) Discount coupon</b>
                                        </td>
                                        <td class="qnty">
                                            <b></b>
                                        </td>
                                        @php
                                            $couponcode = json_decode($order->coupon_info);
                                        @endphp
                                        @if ($order->coupon_info)
                                            <td class="total coupon">
                                                <strong>{{ $couponcode->code }}
                                                    @if ($couponcode->discount_type == 'percent')
                                                        <b>({{ $couponcode->discount }})%</b>
                                                    @else
                                                        <b>({{ $couponcode->discount }})</b>
                                                    @endif

                                                </strong>

                                            </td>
                                        @endif
                                    </tr>
                                    <tr>
                                        <td class="package coast" colspan="3">
                                            <b>(+) Shipping Cost</b>
                                        </td>
                                        <td class="qnty">
                                            <b></b>
                                        </td>
                                        <td class="total coast">
                                            <b>{{ currencyPosition($division->delivery_fee) }}
                                            </b>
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
                                            <b>{{ currencyPosition($order->amount) }}</b>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <a class="print_btn common_btn" href="#"><i class="far fa-print" aria-hidden="true"></i> print
                        PDF</a>

                </div>
            </div>
        </div>
    </section>

@endsection
