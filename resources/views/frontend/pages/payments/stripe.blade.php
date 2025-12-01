@extends('frontend.layouts.frontend-master')
@section('title', 'home page')
@push('front_style')
    <style type="text/css">
        #card-element {
            height: 50px;
            padding-top: 16px;
        }
    </style>
@endpush
@section('main')
    <section>
        <div class="container  my-5 mt_120">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="card my-5">
                        {{-- <h3 class="card-header p-3">Strip</h3> --}}
                        <div class="card-body">

                            @session('success')
                                <div class="alert alert-success" role="alert">
                                    {{ $value }}
                                </div>
                            @endsession

                            <form id='checkout-form' method='post' action="{{ route('stripe.post') }}">
                                @csrf

                                <input type="hidden" name="payment_amount" value="{{ $amount }}">
                                <strong>Name:</strong>
                                <input type="input" class="form-control" name="name" placeholder="Enter Name">

                                <input type='hidden' name='stripeToken' id='stripe-token-id'>
                                <br>
                                <div id="card-element" class="form-control"></div>
                                <button id='pay-btn' class="common_btn" type="button"
                                    style="margin-top: 20px; width: 100%;padding: 7px;" onclick="createToken()">PAY
                                    {{ currencyPosition($amount) }}

                                </button>
                                <form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
@push('front_script')
    <script src="https://js.stripe.com/v3/"></script>
    <script type="text/javascript">
        // var stripe = Stripe('{{ env('STRIPE_KEY') }}')
        var stripe = Stripe('{{ config('settings.stripe_client_key') }}')
        var elements = stripe.elements();
        var cardElement = elements.create('card');
        cardElement.mount('#card-element');

        /*------------------------------------------
        --------------------------------------------
        Create Token Code
        --------------------------------------------
        --------------------------------------------*/
        function createToken() {
            document.getElementById("pay-btn").disabled = true;
            stripe.createToken(cardElement).then(function(result) {

                if (typeof result.error != 'undefined') {
                    document.getElementById("pay-btn").disabled = false;
                    alert(result.error.message);
                }

                /* creating token success */
                if (typeof result.token != 'undefined') {
                    document.getElementById("stripe-token-id").value = result.token.id;
                    document.getElementById('checkout-form').submit();
                }
            });
        }
    </script>
@endpush
