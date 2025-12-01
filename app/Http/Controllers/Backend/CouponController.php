<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Coupon::all();
        return view('backend.pages.coupon.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pages.coupon.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate data
        $request->validate([
            'name' => 'required|unique:coupons,name',
            'code' => 'required',
            'quantity' => 'required',
            'min_purchase_amount' => 'required',
            'expire_date' => 'required',
            'discount_type' => 'required',
            'discount' => 'required',
        ]);

        // store data
        Coupon::create([
            'name' => $request->name,
            'code' => $request->code,
            'quantity' => $request->quantity,
            'min_purchase_amount' => $request->min_purchase_amount,
            'expire_date' => $request->expire_date,
            'discount_type' => $request->discount_type,
            'discount' => $request->discount,
            'status' => $request->status == 'on' ? 'active' : 'deactive',
        ]);

        izitoast('success', 'coupon create success!');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(coupon $coupon)
    {
        return view('backend.pages.coupon.show', compact('coupon'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(coupon $coupon)
    {
        return view('backend.pages.coupon.edit', compact('coupon'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, coupon $coupon)
    {

        // validate data
        $request->validate([
            'name' => 'required|unique:coupons,name,' . $coupon->id,
            'code' => 'required',
            'quantity' => 'required',
            'min_purchase_amount' => 'required',
            'expire_date' => 'required',
            'discount_type' => 'required',
            'discount' => 'required',
        ]);

        // store/update data
        $coupon->update([
            'name' => $request->name,
            'code' => $request->code,
            'quantity' => $request->quantity,
            'min_purchase_amount' => $request->min_purchase_amount,
            'expire_date' => $request->expire_date,
            'discount_type' => $request->discount_type,
            'discount' => $request->discount,
            'status' => $request->status == 'on' ? 'active' : 'deactive',
            'updated_at' => now(),
        ]);

        izitoast('info', 'coupon update success!');
        return to_route('admin.coupon.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(coupon $coupon)
    {
        // delete
        $coupon->delete();

        izitoast('warning', 'coupon delete success!');
        return back();
    }

    /**
     * coupon status
     */
    public function status($id)
    {
        $data = Coupon::findOrFail($id);
        // dd($data);

        if ($data->status === 'active') {
            $data->update([
                'status' => 'deactive',
            ]);
            izitoast('warning', 'coupon deactive success!');
            return back();
        } else {
            $data->update([
                'status' => 'active',
            ]);
            izitoast('warning', 'coupon active success!');
            return back();
        }
    }
}
