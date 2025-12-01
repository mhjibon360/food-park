<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderDetails;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class PaymentServices
{
    public function orderStore()
    {
        $billingdata = Session::get('billing_address');
        $coupon = Session::get('coupon');
        $order = Order::create([
            'user_id'        => Auth::id(),
            'division_id'    => $billingdata['division_id'],
            'district_id'    => $billingdata['district_id'],
            'state_id'       => $billingdata['state_id'],
            'name'           => $billingdata['name'],
            'email'          => $billingdata['email'],
            'phone'          => $billingdata['phone'],
            'address'      => $billingdata['address'],
            'post_code'      => $billingdata['post_code'],
            'notes'          => $billingdata['notes'],
            'payment_type'   => $billingdata['payment_type'] ? $billingdata['payment_type'] : 'offline',
            'payment_method' => $billingdata['payment_method'],
            'transaction_id' => 'TRANS' . rand(111, 999),
            'currency'       => config('settings.site_currency_icon'),
            'amount'         => $billingdata['total_amount'],
            'order_number'   => mt_rand(100000, 999999),
            'invoice_no'     => 'invc' . mt_rand(100000, 999999),
            'order_date'     => now(),
            'order_month'    => now()->format('M'),
            'order_year'     => now()->format('Y'),
            'coupon_info'    => $coupon ? json_encode($coupon) : '',
            'status'         => 'pending',
        ]);

        $cartdata = Cart::content();

        foreach ($cartdata as  $item) {
            OrderDetails::create([
                'order_id'   => $order->id,
                'product_id' => $item->id,
                'size'       => $item->options->size ?? null,
                'options'    => $cartitem->options ?? '',
                'qty'        => $item->qty,
                'price'      => $item->price,
            ]);
        }

        Cart::destroy();
        Session::forget('billing_address');
        Session::forget('coupon');
    }
}
