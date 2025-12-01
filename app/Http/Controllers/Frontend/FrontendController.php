<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Order;
use App\Models\Banner;
use App\Models\Review;
use App\Models\BlogTag;
use App\Models\Product;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Platform;
use App\Models\BlogCategory;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Models\Advertisement;
use App\Services\PaymentServices;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Events\AdminOrderNotification;
use Illuminate\Support\Facades\Session;
use Gloudemans\Shoppingcart\Facades\Cart;

class FrontendController extends Controller
{
    /**
     * home page
     */
    public function index()
    {
        $data['sliders'] = Banner::where('status', 'active')->latest()->get();
        $data['populacategory'] = Category::where('status', 'active')->where('show_at_tab', 'active')->get();
        $data['productdata'] = Product::with([
            'category',
            'review'
        ])
            ->withCount(['review as active_review_count' => function ($query) {
                $query->where('status', 'active');
            }])
            ->withAvg([
                'review as active_review_avg' => function ($query) {
                    $query->where('status', 'active');
                },
            ], 'rating')
            ->where('status', 'active');

        $data['popularproducts'] = $data['productdata']->where('food_menu', 'active')
            ->take(8)
            ->get();
        $data['dailyoffers'] = $data['productdata']->where('daily_offer', 'active')->latest()->limit(10)->get();
        $data['adss'] = Advertisement::where('status', 'active')->get();
        $data['platforms'] = Platform::where('status', 'active')->get();

        $data['blogs'] = BlogPost::with(['category', 'user'])->where('status', 'active')->latest()->take(3)->get();
        // return ($data['blogs']);
        return view('frontend.pages.website.index', $data);
    }


    /**
     * product details
     */
    public function details($slug)
    {
        $data['product'] = Product::with(['category', 'size', 'option', 'gallery', 'review'])
            ->withCount([
                'size',
                'option',
                'gallery',
                'review as active_review_count' => function ($q) {
                    $q->where('status', 'active');
                },
            ])
            ->withAvg(['review as active_review_avg' => function ($q) {
                $q->where('status', 'active');
            }], 'rating')
            ->where('slug', $slug)
            ->first();
        $data['relateedproducts'] = Product::with(['category'])->where('status', 'active')->where('category_id', $data['product']->category_id)->get();
        $data['reviews'] = $data['product']->review()->where('status', 'active')->with('user')->get();

        return view('frontend.pages.website.product-details', $data);
        // return ($product);
    }

    /**
     * about page
     */
    public function about()
    {
        return view('frontend.pages.website.about');
    }
    /**
     * shop page
     */
    public function shop(Request $request)
    {
        $query = Product::with('category')->where('status', 'active');
        $category_namedata = null;
        if ($request->filled('category_name')) {
            $category_namedata = $request->category_name;
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category_name);
            });
        }
        $products = $query->paginate(12);
        // return ($category_namedata);
        return view('frontend.pages.website.shop', compact(['products', 'category_namedata']));
    }
    /**
     * chef page
     */
    public function chef()
    {
        return view('frontend.pages.website.chef');
    }
    /**
     * blog page
     */
    public function blog(Request $request)
    {
        $query = BlogPost::with(['category', 'tags'])->where('status', 'active');
        if ($request->filled('title')) {
            $data['searchkeyword'] = $request->title;
            $query->where('title', 'LIKE', '%' . $request->title . '%');
        }

        if ($request->filled('category')) {
            $data['categoryname'] = $request->category;
            $query->whereHas('category', function ($query) use ($request) {
                $query->where('slug', $request->category);
            });
        }
        if ($request->filled('tag_name')) {
            $data['tagname'] = $request->tag_name;
            $query->whereHas('tags', function ($query) use ($request) {
                $query->where('slug', $request->tag_name);
            });
        }
        $data['allblogs'] = $query->paginate(9);
        return view('frontend.pages.website.blog', $data);
    }

    /**
     * blog details
     */
    public function blogdetails($slug)
    {
        $data['blog'] = BlogPost::with(['user', 'category', 'tags'])->where('slug', $slug)->firstOrFail();
        $data['previousblog'] = BlogPost::where('id', '<', $data['blog']->id)->first();
        $data['nexblog'] = BlogPost::where('id', '>', $data['blog']->id)->first();
        $data['latestposts'] = BlogPost::where('status', 'active')->latest()->limit(9)->get();
        $data['populartags'] = BlogTag::where('popular_tag', 1)->where('status', 'active')->get();
        $data['blogcategory'] = BlogCategory::where('status', 'active')
            ->withCount(['blogpost as active_post_count' => function ($q) {
                $q->where('status', 'active');
            }])
            ->orderBy('name', 'asc')
            ->get();
        // return($data['blogcategory']);
        // record views data
        views($data['blog'])->cooldown(now()->addMinutes(5))->record();
        return view('frontend.pages.website.blog-detais', $data);
    }


    /**
     * contact page
     */
    public function contact()
    {
        return view('frontend.pages.website.contact');
    }



    /**
     * my checkout page
     */
    public function checkout()
    {
        if (Cart::total() > 0) {
            $alldivisions = DB::table('divisions')->where('status', '1')->orderBy('name', 'asc')->get();
            return view('frontend.pages.website.checkout', compact('alldivisions'));
        } else {
            return to_route('home.index');
        }
    }

    /**checkout content */
    public function checkoutcontent()
    {
        return view('frontend.layouts.partials.checkout-content')->render();
    }


    /**product quick view */
    public function productquickview(Request $request)
    {
        $product = Product::with(['size', 'option'])->withCount(['size', 'option'])->findOrFail($request->id);
        return view('frontend.layouts.inc.product-quick-view', compact('product'))->render();
    }


    /**
     * get district depend on division
     */
    public function selectdistrict(Request $request)
    {
        $districts = DB::table('districts')->where('division_id', $request->division_id)->where('status', 1)->get();
        return response()->json($districts);
    }

    /**
     * get district depend on division
     */
    public function selectstate(Request $request)
    {
        $states = DB::table('upazilas')->where('district_id', $request->district_id)->where('status', 1)->get();
        return response()->json($states);
    }

    /** checkout store */
    public function checkoutstore(Request $request, PaymentServices $paymentservices)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'division_id' => 'required',
            'district_id' => 'required',
            'state_id' => 'required',
            'address' => 'required',
            'post_code' => 'required',
            'notes' => 'nullable',
            'payment_method' => 'required',
        ]);

        $type = $request->payment_method == 'cash on delivery' ? 'offline' : 'online';
        Session::put('billing_address', [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'division_id' => $request->division_id,
            'district_id' => $request->district_id,
            'state_id' => $request->state_id,
            'address' => $request->address,
            'post_code' => $request->post_code,
            'notes' => $request->notes,
            'payment_method' => $request->payment_method,
            'payment_type' => $type,
            'delivery_charge' => $request->delivery_charge_input ?? '',
            'total_amount' => $request->findal_total_input ?? '',
        ]);

        if ($request->payment_method == 'cash on delivery') {
            // return ('cash on delivery');
            $invoiceid = Order::latest()->first();

            $order = Notification::create([
                'user_id' => Auth::id(),
                'invoice_id' => $invoiceid->invoice_no,
                'message' => 'get a new order',
                'created_at' => now(),
            ]);
            // $order = $notification;

            $paymentservices->orderStore();
            event(new AdminOrderNotification($order));
            flash()->success('Order Complete successfully!');
            return redirect()->route('home.index');
        } elseif ($request->payment_method == 'paypal') {
            return redirect()->route('paypal.payment');
        } elseif ($request->payment_method == 'stripe') {
            return redirect()->route('stripe.payment');
        }
    }

    /**
     * get delivery charge
     */
    public function getdeliverycharge(Request $request)
    {
        $charge = DB::table('divisions')->where('id', $request->division_id)->first()->delivery_fee;
        if (Session::has('coupon')) {
            $totalprice = session()->get('coupon')['coupon_discount'];
        } else {
            $totalprice = Cart::total();
        }
        return response()->json([
            'delivery_charge' => $charge,
            'totalprice' => $totalprice,
            'finaltotalprice' => round($totalprice + $charge),
        ]);
    }
    /**search product */
    public function searchproduct(Request $request)
    {
        $products = Product::where('title', 'LIKE', '%' . $request->search_title . '%')->get();
        return view('frontend.layouts.inc.search-result', compact('products'))->render();
        // return ($request->all());
    }
}
