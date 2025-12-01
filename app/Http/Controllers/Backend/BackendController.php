<?php

namespace App\Http\Controllers\Backend;

use App\Models\User;
use App\Models\Order;
use App\Models\LiveChat;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class BackendController extends Controller
{
    /**
     * admin dashboard
     */
    public function index()
    {
        $data['todayorders'] = Order::whereDate('created_at', now()->format('Y-m-d'))->count();
        $data['todaypendingorder'] = Order::whereDate('created_at', now()->format('Y-m-d'))->where('status', 'pending')->count();
        $data['todaycompleteorder'] = Order::whereDate('created_at', now()->format('Y-m-d'))->where('status', 'delivired')->count();
        $data['todaycancelorder'] = Order::whereDate('created_at', now()->format('Y-m-d'))->where('status', 'cancel')->count();
        $data['todaysales'] = Order::whereDate('created_at', now()->format('Y-m-d'))->where('status', 'delivired')->sum('amount');

        $startweek = now()->startOfWeek();
        $endweek = now()->endOfWeek();

        $data['thisweekorders'] = Order::whereBetween('created_at', [$startweek, $endweek])->count();
        $data['thisweekpendingorder'] = Order::whereDate('created_at', [$startweek, $endweek])->where('status', 'pending')->count();
        $data['thisweekcompleteorder'] = Order::whereDate('created_at', [$startweek, $endweek])->where('status', 'delivired')->count();
        $data['thisweekcancelorder'] = Order::whereDate('created_at', [$startweek, $endweek])->where('status', 'cancel')->count();
        $data['thisweeksales'] = Order::whereDate('created_at', [$startweek, $endweek])->where('status', 'delivired')->sum('amount');

        $data['monthorders'] = Order::whereMonth('created_at', now()->format('m'))->count();
        $data['monthpendingorder'] = Order::whereMonth('created_at', now()->format('m'))->where('status', 'pending')->count();
        $data['monthcompleteorder'] = Order::whereMonth('created_at', now()->format('m'))->where('status', 'delivired')->count();
        $data['monthcancelorder'] = Order::whereMonth('created_at', now()->format('m'))->where('status', 'cancel')->count();
        $data['monthsales'] = Order::whereMonth('created_at', now()->format('m'))->where('status', 'delivired')->sum('amount');

        $data['yearorders'] = Order::whereYear('created_at', now()->format('Y'))->count();
        $data['yearpendingorder'] = Order::whereYear('created_at', now()->format('Y'))->where('status', 'pending')->count();
        $data['yearcompleteorder'] = Order::whereYear('created_at', now()->format('Y'))->where('status', 'delivired')->count();
        $data['yearcancelorder'] = Order::whereYear('created_at', now()->format('Y'))->where('status', 'cancel')->count();
        $data['yearsales'] = Order::whereYear('created_at', now()->format('Y'))->where('status', 'delivired')->sum('amount');

        $data['data'] = Order::with(['user', 'orderdetails'])->latest()->get();
        // return ($data['yearorders']);
        return view('backend.pages.dashboard.index', $data);
    }

    /**
     * admin login
     */
    public function adminlogin()
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('admin.dashboard');
            }
        }

        return view('backend.pages.auth.index');
    }

    /**
     * admin logout
     */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        izitoast('success', 'Logout successfully!', 'Success');
        return redirect('/admin/login');
    }

    // ====================================admin account related all routes========================

    /**
     * admin profile
     */
    public function profile()
    {
        return view('backend.pages.profile.index');
    }

    /**
     * admin profile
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

        izitoast('info', 'profile updated success!');
        return back();
    }

    /**
     * admin password
     */
    public function password()
    {
        return view('backend.pages.profile.password');
    }

    /**
     * admin password update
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
            izitoast('warning', 'password change success!');
            return back();
        } else {
            izitoast('error', 'current password doesn\'t match please check and try again !');
            return back();
        }
    }

    /**live chat */
    public function livechat()
    {
        $authid = Auth::id();
        $chatusers = User::whereHas('chat', function ($query) use ($authid) {
            $query->where(function ($query) use ($authid) {
                $query->where('sender_id', $authid)->OrWhere('receiver_id', $authid);
            });
        })->latest()->get();
        return view('backend.pages.live-chat.index', compact('chatusers'));
    }

    /** select chat user */
    public function selectchatuser(Request $request)
    {
        $authId = Auth::id();
        $userId = $request->id;
        $chatusername = User::where('id', $userId)->first();

        $chatdata = LiveChat::with(['sender', 'receiver'])->where(function ($query) use ($authId, $userId) {
            $query->where('sender_id', $authId)
                ->where('receiver_id', $userId);
        })->orWhere(function ($query) use ($authId, $userId) {
            $query->where('sender_id', $userId)
                ->where('receiver_id', $authId);
        })->orderBy('id', 'asc')
            ->get();

        return view('backend.pages.live-chat.chat-data', compact(['chatdata', 'chatusername']))->render();
    }

    /**send message */
    public function sendmessage(Request $request)
    {

        LiveChat::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
        ]);
        return response()->json('congratulation');
    }

    /**fetch message */
    public function fetchcmessage() {}
}
