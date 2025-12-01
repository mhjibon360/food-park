<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Services\PaymentServices;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Gloudemans\Shoppingcart\Facades\Cart;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PayPalController extends Controller
{
    /**
     * Write code on Method
     *
     * @return response()
     */
    public function index()
    {
        return view('paypal');
    }

    /**set paypal config */
    // public function setPaypalConfig()
    // {
    //     $paypalconfig = [
    //         'mode'    => config('settings.paypal_acount_mode'), // Can only be 'sandbox' Or 'live'. If empty or invalid, 'live' will be used.
    //         'sandbox' => [
    //             'client_id'         => config('settings.paypal_client_key'),
    //             'client_secret'     => config('settings.paypal_secret_key'),
    //             'app_id'            => 'APP-80W284485P519543T',
    //         ],
    //         'live' => [
    //             'client_id'         => config('settings.paypal_client_key'),
    //             'client_secret'     => config('settings.paypal_secret_key'),
    //             'app_id'            => env('PAYPAL_LIVE_APP_ID', ''),
    //         ],

    //         'payment_action' => 'Sale', // Can only be 'Sale', 'Authorization' or 'Order'
    //         'currency'       => 'USD',
    //         'notify_url'     => '', // Change this accordingly for your application.
    //         'locale'         => 'en_US', // force gateway language  i.e. it_IT, es_ES, en_US ... (for express checkout only)
    //         'validate_ssl'   => true, // Validate SSL when creating api client.
    //     ];
    // }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function payment(Request $request)
    {

        if (Session::has('billing_address')) {
            $amount = Session::get('billing_address')['total_amount'];
        } else {
            $amount = Cart::total();
        }

        config([
            'paypal.mode' => config('settings.paypal_acount_mode'),
            'paypal.sandbox.client_id' => config('settings.paypal_client_key'),
            'paypal.sandbox.client_secret' => config('settings.paypal_secret_key'),

            'paypal.live.client_id' => config('settings.paypal_client_key'),
            'paypal.live.client_secret' => config('settings.paypal_secret_key'),
        ]);

        // $provider = new PayPalClient;
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();



        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => route('paypal.payment.success'),
                "cancel_url" => route('paypal.payment/cancel'),
            ],
            "purchase_units" => [
                0 => [
                    "amount" => [
                        "currency_code" => 'USD',
                        "value" => $amount,
                    ]
                ]
            ]
        ]);

        if (isset($response['id']) & $response['id'] != null) {
            foreach ($response['links'] as $links) {
                if ($links['rel'] == 'approve') {
                    return redirect()->away($links['href']);
                }
            }
            return redirect()
                ->route('cancel.payment')
                ->with('error', 'Something went wrong.');
        } else {
            return redirect()
                ->route('create.payment')
                ->with('error', $response['message'] ?? 'Something went wrong.');
        }
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function paymentCancel()
    {
        return redirect()
            ->route('paypal')
            ->with('error', $response['message'] ?? 'You have canceled the transaction.');
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function paymentSuccess(Request $request, PaymentServices $PaymentServices)
    {
        config([
            'paypal.mode' => config('settings.paypal_acount_mode'),
            'paypal.sandbox.client_id' => config('settings.paypal_client_key'),
            'paypal.sandbox.client_secret' => config('settings.paypal_secret_key'),

            'paypal.live.client_id' => config('settings.paypal_client_key'),
            'paypal.live.client_secret' => config('settings.paypal_secret_key'),
        ]);

        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();
        $response = $provider->capturePaymentOrder($request['token']);

        if (isset($response['status']) & $response['status'] == 'COMPLETED') {
            // calling payment services
            $PaymentServices->orderStore();
            return redirect()
                ->route('dashboard')
                ->with('success', 'Transaction complete.');
        } else {
            return redirect()
                ->route('checkout')
                ->with('error', $response['message'] ?? 'Something went wrong.');
        }
    }
}
