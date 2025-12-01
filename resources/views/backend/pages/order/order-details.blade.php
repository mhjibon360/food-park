@extends('backend.layouts.backend-master')
@section('title', 'order details')
@push('admin_style')
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('backend/assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush
@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">order-details: #{{ $order->order_number }}</h1>
        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-danger">
                        <div class="card-header d-flex items-center justify-content-between">
                            <h4 class=" text-capitalize "><span class=" text-info">{{ $order->status }}</span></h4>
                            <a href="{{ route('admin.all.order') }}" class="btn btn-primary text-capitalize ">
                                <i class="fas fa-arrow-left"></i> go back</a>
                        </div>
                        @php
                            $division = DB::table('divisions')->where('id', $order->division_id)->first();
                            $district = DB::table('districts')->where('id', $order->district_id)->first();
                            $upazila = DB::table('upazilas')->where('id', $order->state_id)->first();
                            // dd($upazila);
                        @endphp
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="">
                                        <div class="card-header">
                                            <h4>Order Details</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-md">
                                                    <tbody>
                                                        <tr>
                                                            <th>Order ID : </th>
                                                            <th>{{ $order->order_number }}</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Total Product : </th>
                                                            <th>{{ $order->orderdetails->sum('qty') }}</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Shipping Cost : </th>
                                                            <th> {{ currencyPosition($division->delivery_fee) }}</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Tax : </th>
                                                            <th>0</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Packaging Cost : </th>
                                                            <th>0</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Total Cost : </th>
                                                            <th>{{ currencyPosition($order->amount) }}</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Ordered Date : </th>
                                                            <th>{{ $order->created_at->format('l,d M Y') }}
                                                                ({{ $order->created_at->diffForHumans() }})</th>
                                                        </tr>

                                                        <tr>
                                                            <th>Payment Method : </th>
                                                            <th>{{ $order->payment_method }}</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Payment Status : </th>
                                                            <th>
                                                                @if ($order->payment_method == 'cash on delivery')
                                                                    <span>Unpaid</span>
                                                                @else
                                                                    <span>paid</span>
                                                                @endif
                                                            </th>
                                                        </tr>

                                                        @if ($order->processing_date)
                                                            <tr>
                                                                <th>Processing Date : </th>
                                                                <th>
                                                                    {{ Carbon\Carbon::parse($order->processing_date)->format('l,d M Y') }}
                                                                    ({{ Carbon\Carbon::parse($order->processing_date)->format('h:i A') }})
                                                                </th>
                                                            </tr>
                                                        @endif
                                                        @if ($order->delivered_date)
                                                            <tr>
                                                                <th>Delivired Date : </th>
                                                                <th>
                                                                    {{ Carbon\Carbon::parse($order->delivered_date)->format('l,d M Y') }}
                                                                    ({{ Carbon\Carbon::parse($order->delivered_date)->format('h:i A') }})
                                                                </th>
                                                            </tr>
                                                        @endif

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        @php
                                            $coupon = json_decode($order->coupon_info);
                                        @endphp
                                        @if ($order->coupon_info)
                                            <div class="card-footer text-right">
                                                <table>
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>Coupon:
                                                                    &nbsp;&nbsp;&nbsp;{{ $coupon->code }}</strong>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                @if ($coupon->discount_type == 'percent')
                                                                    <strong>Discount:&nbsp;&nbsp;&nbsp;
                                                                        {{ $coupon->discount }}%</strong>
                                                                @else
                                                                    <strong>Discount: &nbsp;&nbsp;&nbsp;
                                                                        {{ currencyPosition($coupon->discount) }}</strong>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="">
                                        <div class="card-header">
                                            <h4>Billing Details Edit</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-md">
                                                    <tbody>
                                                        <tr>
                                                            <th>Name: </th>
                                                            <th>{{ $order->user->name }}</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Email: </th>
                                                            <th>{{ $order->user->email }}</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Phone: </th>
                                                            <th>{{ $order->user->phone }}</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Address: </th>
                                                            <th>{{ $order->user->address }}</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Division: </th>
                                                            <th>{{ $division->name }} ({{ $division->bn_name }})</th>
                                                        </tr>
                                                        <tr>
                                                            <th>District: </th>
                                                            <th>{{ $district->name }} ({{ $district->bn_name }})</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Upazilas: </th>
                                                            <th>{{ $upazila->name }} ({{ $upazila->bn_name }})</th>
                                                        </tr>
                                                        <tr>
                                                            <th>Postal: </th>
                                                            <th>{{ $order->post_code }}</th>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="card-footer text-right">

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="">
                                        <div class="card-header">
                                            <h4>Order Details</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-md">
                                                    <thead>
                                                        <tr>
                                                            <td style="width: 35%">Product</td>
                                                            <td style="width: 10%">Thumbnail</td>
                                                            <td style="width: 20%">Details</td>
                                                            <td style="width: 20%">Sub Total</td>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($order->orderdetails as $details)
                                                            <tr>
                                                                <td>{{ $details->products->title }}</td>
                                                                <td><img src="{{ asset($details->products->thumbnail) }}"
                                                                        style="height: 80px;width:80px;"
                                                                        class=" img-fluid img-thumbnail" alt="">
                                                                </td>
                                                                <td>
                                                                    <span>qty: {{ $details->qty }}</span>
                                                                    <br>
                                                                    @if ($details->size)
                                                                        <span>size: {{ $details->size }}</span>
                                                                        <br>
                                                                    @endif
                                                                    @if ($details->options)
                                                                        <span>options: {{ $details->options }}</span>
                                                                        <br>
                                                                    @endif
                                                                    <span>price:
                                                                        {{ currencyPosition($details->price) }}</span>
                                                                </td>
                                                                <td>{{ currencyPosition($details->price * $details->qty) }}
                                                                </td>
                                                                @php
                                                                    $totalprice =
                                                                        $details->sum('price') * $details->qty;
                                                                @endphp
                                                            </tr>
                                                        @endforeach
                                                        <tr>
                                                            <td colspan="3">Total</td>
                                                            <td><b>{{ currencyPosition($totalprice) }}</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="card-footer text-center">
                                            @if ($order->status == 'pending')
                                                <a href="{{ route('admin.approve.order', $order->id) }}"
                                                    class="order_btn btn btn-info">Processing</a>
                                                <a href="{{ route('admin.cancel.order', $order->id) }}"
                                                    class="cancel_btn btn btn-danger">Cancel</a>
                                            @elseif ($order->status == 'progress')
                                                <a href="{{ route('admin.approve.order', $order->id) }}"
                                                    class="order_btn btn btn-success">Delivired</a>
                                            @elseif ($order->status == 'delivired')
                                                <a class="btn btn-success">congratulation order complete
                                                    success</a>
                                            @endif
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
@push('admin_script')
    <script src="{{ asset('backend/assets/modules/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('backend/assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}">
    </script>
    <script src="{{ asset('backend/assets/modules/datatables/Select-1.2.4/js/dataTables.select.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/page/modules-datatables.js') }}"></script>
    <script src="{{ asset('backend/assets/modules/sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/page/modules-sweetalert.js') }}"></script>
    <script>
        // delete data by sweet alert
        $(document).ready(function() {
            $(document).on("click", ".order_btn", function(e) {
                e.preventDefault();
                var link = $(this).attr('href');

                swal({
                    title: "Are you sure?",
                    text: "this is your order handeing step your can't back or restore after confirmed!",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        window.location.href = link;
                        swal("congratulation your step succes", {
                            icon: "success",
                        });
                    } else {
                        swal("Sorry you cancel this action!");
                    }
                });
            });
            // cancel btn
            $(document).on("click", ".cancel_btn", function(e) {
                e.preventDefault();
                var link = $(this).attr('href');

                swal({
                    title: "Are you sure?",
                    text: "this is your order handeing step your can't back or restore after confirmed!",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        window.location.href = link;
                        swal("congratulation your step succes", {
                            icon: "success",
                        });
                    } else {
                        swal("Sorry you cancel this action!");
                    }
                });
            });
        });
    </script>
@endpush
