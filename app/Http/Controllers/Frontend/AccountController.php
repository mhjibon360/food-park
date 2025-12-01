<?php

namespace App\Http\Controllers\Frontend;

use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\LiveChat;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    /**
     * user dashboard
     */
    public function index()
    {
        $data['myreviews'] = Review::where('user_id', Auth::id())->get();
        $data['wishlits'] = Auth::user()->wishlists();
        $data['orders'] = Order::where('user_id', Auth::id())->latest()->get();
        $data['totalorders'] = Order::where('user_id', Auth::id())->count();
        $data['completeorders'] = Order::where('user_id', Auth::id())->where('status', 'delivired')->count();
        $data['cancelorders'] = Order::where('user_id', Auth::id())->where('status', 'cancel')->count();
        // return ($data['cancelorders']);
        return view('frontend.pages.dashboard.index', $data);
    }

    /**
     *  profile
     */
    public function profileupdate(Request $request)
    {
        // get auth user
        $data = User::findOrFail($request->id);

        // validate data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $request->id,
            'username' => 'nullable|string|unique:users,username,' . $request->id,
            'photo' => 'nullable',
        ]);

        // unlink old photo and update to new one
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $name = hexdec(uniqid()) . '.' . $photo->getClientOriginalExtension();
            $url = "upload/admin/profile/" . $name;
            $photo->move(public_path('upload/admin/profile/'), $name);

            // unlink old one
            if (file_exists($data->photo)) {
                unlink($data->photo);
            }
        }
        // update data into database
        $data->update([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'designation' => $request->designation,
            'address' => $request->address,
            'phone' => $request->phone,
            'photo' => isset($url) ? $url : $data->photo,
            'updated_at' => now(),
        ]);

        flash()->success('Profile photo update successfully!');
        return back();
    }
    /**
     *  password update
     */
    public function passwordupdate(Request $request)
    {

        // validate data
        $request->validate([
            'password' => 'required',
            'new_password' => 'required',
            'confirm_password' => 'required|same:new_password',
        ]);

        // password update
        if (Hash::check($request->password, Auth::user()->password)) {
            User::where('id', $request->id)->update([
                'password' => Hash::make($request->new_password),
            ]);
            flash()->success('Password change successfully!');
            return back();
        } else {
            flash()->error('Current password doesn\'t match please check and try again!');
            return back();
        }
    }

    /**
     * profile photo update
     */
    public function profilephotoupdate(Request $request)
    {
        // get auth user
        $data = User::findOrFail($request->id);

        // validate data
        $request->validate([
            'photo' => 'nullable',
        ]);

        // unlink old photo and update to new one
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $name = hexdec(uniqid()) . '.' . $photo->getClientOriginalExtension();
            $url = "upload/admin/profile/" . $name;
            $photo->move(public_path('upload/admin/profile/'), $name);

            // unlink old one
            if (file_exists($data->photo)) {
                unlink($data->photo);
            }
        }
        // update data into database
        $data->update([
            'photo' => isset($url) ? $url : $data->photo,
        ]);

        flash()->success('Profile photo update successfully!');
        return back();
    }

    /**
     * add product review
     */
    public function addreview(Request $request)
    {
        $request->validate([
            'rating' => 'required',
            'message' => 'required',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'rating' => $request->rating,
            'message' => $request->message,
        ]);

        flash()->success('Thanks for your review');
        return redirect()->back();
    }

    /**order deatls */
    public function orderdetails(Request $request, $id)
    {
        $order = Order::with('orderdetails.products')->where('id', $id)->first();
        return view('frontend.pages.order.index', compact('order'));
    }

    /**order track */
    public function ordertrack(Request $request)
    {
        $order = Order::where('order_number', $request->order_number)->first();
        if ($order) {
            return view('frontend.pages.order.track-order', compact('order'))->render();
        } else {
            return response()->json(['error' => 'No order found, please check your valid order number']);
        }
    }

    /** live chat */
    public function livechat()
    {
        return view('frontend.pages.live-chat.index');
    }

    /***send message */
    public function sendmessage(Request $request)
    {
        if ($request->message == null) {
            return response()->json(['error' => 'blank message cann\'t send']);
        }

        LiveChat::create([
            'sender_id' => Auth::id(),
            'receiver_id' => '1',
            'message' => $request->message,
        ]);
        return response()->json(['success' => 'congratulation']);
    }

    /**fetch message */
    public function fetchmessage()
    {
        // $showmessage = LiveChat::with(['sender', 'receiver'])->where('sender_id', Auth::id())->get();
        $authId = Auth::id();
        $showmessage = LiveChat::with(['sender', 'receiver'])->where(function ($query) use ($authId) {
            $query->where('sender_id', $authId)->where('receiver_id', 1);
        })->orWhere(function ($query) use ($authId) {
            $query->where('sender_id', 1)->where('receiver_id', $authId);
        })->get();

        return view('frontend.pages.live-chat.show-live-chat-data', compact('showmessage'))->render();
    }
}
