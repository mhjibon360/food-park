<?php

namespace App\Http\Controllers\Frontend;

use Stripe;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Services\PaymentServices;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Session;
use Stripe\Service\Climate\OrderService;
use Gloudemans\Shoppingcart\Facades\Cart;

class StripePaymentController extends Controller
{
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function stripe(): View
    {
        if (Session::has('billing_address')) {
            $amount = Session::get('billing_address')['total_amount'];
        } else {
            $amount = Cart::total();
        }
        return view('frontend.pages.payments.stripe', compact('amount'));
    }

    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    // : RedirectResponse
    public function stripePost(Request $request, PaymentServices $PaymentServices)
    {
        // Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
        Stripe\Stripe::setApiKey(config('settings.stripe_secret_key'));

        // return(config('settings.stripe_secret_key'));
        
        Stripe\Charge::create([
            "amount" => $request->payment_amount * 100,
            "currency" => config('settings.site_currency_name'),
            "source" => $request->stripeToken,
            "description" => config('settings.site_name')
        ]);


        // calling order services
        $PaymentServices->orderStore();

        return back()
            ->with('success', 'Payment successful!');
    }
}
