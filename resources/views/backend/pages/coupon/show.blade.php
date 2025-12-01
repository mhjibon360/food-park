@extends('backend.layouts.backend-master')
@section('title', 'show coupon details')
@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">coupon</h1>
        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-danger">
                        <div class="card-header d-flex items-center justify-content-between">
                            <h4 class=" text-capitalize ">Details of coupon</h4>
                            <a href="{{ route('admin.coupon.index') }}" class="btn btn-dark text-capitalize ">
                                <i class="fas fa-arrow-left"></i> Go Back</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped w-full">
                                    <tbody>
                                        <tr>
                                            <td>Name</td>
                                            <td>{{ $coupon->name }}</td>
                                        </tr>
                                        <tr>
                                            <td>Code</td>
                                            <td>{{ $coupon->code }}</td>
                                        </tr>
                                        <tr>
                                            <td>Quantity</td>
                                            <td>{{ $coupon->quantity }}</td>
                                        </tr>
                                        <tr>
                                            <td>Min Purchase Amount</td>
                                            <td>{{ config('settings.site_currency_icon') }}{{ $coupon->min_purchase_amount }}</td>
                                        </tr>
                                        <tr>
                                            <td>Expired Date</td>
                                            <td>
                                                {{ $coupon->expire_date }} |
                                                @if ($coupon->expire_date > date('Y-m-d'))
                                                    <div class="badge badge-success">Valid</div>
                                                @else
                                                    <div class="badge badge-danger">Invalid</div>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Discount Type</td>
                                            <td>{{ $coupon->discount_type }}</td>
                                        </tr>
                                        <tr>
                                            <td>Discount</td>
                                            <td>{{ config('settings.site_currency_icon') }}{{ $coupon->discount }}</td>
                                        </tr>
                                        <tr>
                                            <td>Status</td>
                                            <td>
                                                @if ($coupon->status === 'active')
                                                    <div class="badge badge-success">Active</div>
                                                @else
                                                    <div class="badge badge-danger">Deactive</div>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Created Time</td>
                                            <td>{{ $coupon->created_at->format('d M Y') }} |
                                                {{ $coupon->created_at->diffForHumans() }}</td>
                                        </tr>
                                        <tr>
                                            <td>Last Updated Time</td>
                                            <td>{{ $coupon->updated_at->format('d M Y') }} |
                                                {{ $coupon->updated_at->diffForHumans() }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
