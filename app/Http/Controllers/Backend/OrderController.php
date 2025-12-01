<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /** show all order */
    public function allorder()
    {
        $data = Order::with(['user', 'orderdetails'])->get();
        return view('backend.pages.order.all-order', compact('data'));
    }

    /** show all  cancel order */
    public function cancelorders()
    {
        $data = Order::with(['user', 'orderdetails'])->where('status', 'cancel')->get();
        return view('backend.pages.order.cancel-order', compact('data'));
    }

    /** show all pendin gorder  */
    public function pendingorder()
    {
        $data = Order::with(['user', 'orderdetails'])->where('status', 'pending')->get();
        return view('backend.pages.order.pending-order', compact('data'));
    }

    /** show all processing gorder  */
    public function processingorder()
    {
        $data = Order::with(['user', 'orderdetails'])->where('status', 'progress')->get();
        return view('backend.pages.order.progess-order', compact('data'));
    }

    /** show all delivered gorder  */
    public function deliveredorder()
    {
        $data = Order::with(['user', 'orderdetails'])->where('status', 'delivired')->get();
        return view('backend.pages.order.delivired-order', compact('data'));
    }

    /** view order */
    public function vieworder($id)
    {
        $order = Order::with(['user', 'orderdetails.products'])->findOrFail($id);
        // return ($order);
        return view('backend.pages.order.order-details', compact('order'));
    }

    /**
     * order approved
     */
    public function approveorder(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        if ($order->status == 'pending') {
            $order->update([
                'status' => 'progress',
                'processing_date' => now(),
            ]);
            izitoast('success', 'order progessing  success!');
            return back();
        } else if ($order->status == 'progress') {
            $order->update([
                'status' => 'delivired',
                'delivered_date' => now(),
            ]);
            izitoast('success', 'order delivired  success!');
            return back();
        }

        izitoast('success', 'order status update  success!');
        return back();
    }

    /**cancel order */
    public function cancelorder($id)
    {
        $order = Order::findOrFail($id);
        $order->update([
            'status' => 'cancel',
            'cancel_date' => now(),
        ]);
        izitoast('error', 'order cancel  success!');
        return back();
    }
}
