<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Coupon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Gloudemans\Shoppingcart\Facades\Cart;

class CoponController extends Controller
{
    /**coupon applay */
    public function couponapplay(Request $request)
    {
        $coupon = Coupon::where('code', $request->coupondata)->where('expire_date', '>', now()->format('Y-m-d'))->where('status', 'active')->first();

        if ($coupon) {
            if ($coupon->discount_type == 'percent') {
                Session::put('coupon', [
                    'name' => $coupon->name,
                    'code' => $coupon->code,
                    'discount_type' => $coupon->discount_type,
                    'discount' => $coupon->discount,
                    'coupon_discount' => Cart::total() * $coupon->discount / 100,
                    'coupon_discount_amount' => Cart::total() - Cart::total() * $coupon->discount / 100,
                ]);
            } else {
                Session::put('coupon', [
                    'name' => $coupon->name,
                    'code' => $coupon->code,
                    'discount_type' => $coupon->discount_type,
                    'discount' => $coupon->discount,
                    'coupon_discount' => Cart::total() - $coupon->discount,
                    'coupon_discount_amount' => Cart::total() - $coupon->discount,
                ]);
            }
            return response()->json(['success' => 'promo applied success']);
        } else {
            return response()->json(['error' => 'invalid coupon']);
        }
    }

    /**
     * coupon calculation
     */
    public function couponcalculation(Request $request)
    {
        return view('frontend.layouts.partials.coupon-calculation');
    }

    /**
     * remove coupon
     */
    public function couponremove()
    {
        Session::forget('coupon');
        return response()->json(['success' => 'Promov code remove success']);
    }
}
