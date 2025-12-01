@extends('backend.layouts.backend-master')
@section('title', 'add new coupon')
@section('content')
    <section class="section">
        <div class="section-header">
            <h1 class="text-capitalize">coupon</h1>

        </div>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card  card-primary">
                        <form method="post" action="{{ route('admin.coupon.store') }}" enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <div class="card-header d-flex items-center justify-content-between">
                                <h4 class=" text-capitalize ">create new coupon</h4>
                                <a href="{{ route('admin.coupon.index') }}" class="btn btn-primary text-capitalize ">
                                    <i class="fas fa-list-alt"></i> all coupon</a>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='text' name='name' />
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='code' />
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='quantity' />
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='text' name='min_purchase_amount' />
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <x-backend.input type='date' name='expire_date'
                                            min="{{ now()->format('Y-m-d') }}" />
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='select' name='discount_type'>
                                            <option value="amount">Solid Amount</option>
                                            <option value="percent">Percent(%)</option>
                                        </x-backend.input>
                                    </div>
                                    <div class="col-md-12 col-12">
                                        <x-backend.input type='text' name='discount' />
                                    </div>
                                </div>
                                <x-backend.input type='checkbox' name='status' value='active'
                                    label='Active (Uncheck to deactivate)' />
                            </div>
                            <div class="card-footer text-left">
                                <button type="submit" class="btn btn-icon icon-left btn-primary">
                                    <i class="far fa-check-circle"></i> submit</button>
                                <a href="{{ route('admin.profile.edit') }}" class="btn btn-icon icon-left btn-danger">
                                    <i class="fas fa-ban"></i> Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
