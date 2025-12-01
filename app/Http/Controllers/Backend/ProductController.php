<?php

namespace App\Http\Controllers\Backend;

use App\Models\Chef;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\MultiImage;
use App\Models\Option;
use App\Models\Size;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Product::with(['user', 'category', 'chef'])->get();
        return view('backend.pages.product.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('status', 'active')->orderBy('name', 'asc')->get();
        $chefs = Chef::where('status', 'active')->orderBy('name', 'asc')->get();
        return view('backend.pages.product.create', compact(['categories', 'chefs']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate data
        $request->validate([
            'chef_id' => 'nullable',
            'category_id' => 'required',
            'title' => 'required',
            'thumbnail' => 'required',
            'price' => 'required',
            'offer_price' => 'nullable',
            'short_details' => 'nullable',
            'quantity' => 'required',
            'long_details' => 'nullable',
            'daily_offer' => 'nullable',
            'food_menu' => 'nullable',
        ]);


        // upload image
        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');
            $name = hexdec(uniqid()) . '.' . $thumbnail->getClientOriginalExtension();
            $url = "upload/product/thumbnail/" . $name;
            $thumbnail->move(public_path('upload/product/thumbnail/'), $name);
        }

        // store data
        Product::create([
            'thumbnail' => $url,
            'user_id' => Auth::id(),
            'chef_id' => $request->chef_id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'price' => $request->price,
            'offer_price' => $request->offer_price,
            'short_details' => $request->short_details,
            'quantity' => $request->quantity,
            'long_details' => $request->long_details,
            'daily_offer' => $request->daily_offer ? 'active' : 'deactive',
            'food_menu' => $request->food_menu ? 'active' : 'deactive',
            'status' => $request->status ? 'active' : 'deactive',
        ]);

        izitoast('success', 'product create success!');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(product $product)
    {
        return view('backend.pages.product.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(product $product)
    {
        $categories = Category::where('status', 'active')->orderBy('name', 'asc')->get();
        $chefs = Chef::where('status', 'active')->orderBy('name', 'asc')->get();
        return view('backend.pages.product.edit', compact(['categories', 'chefs', 'product']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, product $product)
    {

        // return ($request->all());

        // validate data
        $request->validate([
            'chef_id' => 'nullable',
            'category_id' => 'required',
            'title' => 'required',
            'thumbnail' => 'nullable',
            'price' => 'required',
            'offer_price' => 'nullable',
            'short_details' => 'nullable',
            'quantity' => 'required',
            'long_details' => 'nullable',
            'daily_offer' => 'nullable',
            'food_menu' => 'nullable',
        ]);

        // upload image
        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');
            $name = hexdec(uniqid()) . '.' . $thumbnail->getClientOriginalExtension();
            $url = "upload/product/thumbnail/" . $name;
            $thumbnail->move(public_path('upload/product/thumbnail/'), $name);
            if (file_exists($product->image)) {
                unlink($product->image);
            }
        }

        // store data
        $product->update([
            'thumbnail' =>  isset($url) ? $url : $product->image,
            'user_id' => Auth::id(),
            'chef_id' => $request->chef_id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'price' => $request->price,
            'offer_price' => $request->offer_price,
            'short_details' => $request->short_details,
            'quantity' => $request->quantity,
            'long_details' => $request->long_details,
            'daily_offer' => $request->daily_offer ?? '',
            'food_menu' => $request->food_menu ?? '',
            'status' => $request->status == 'on' ? 'active' : 'deactive',
            'updated_at' => now(),
        ]);

        izitoast('info', 'product update success!');
        return to_route('admin.product.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(product $product)
    {
        if (file_exists($product->thumbnail)) {
            unlink($product->thumbnail);
        }
        // get gallery
        $gallerys = MultiImage::where('product_id', $product->id)->get();
        if ($gallerys) {
            foreach ($gallerys as $gallery) {
                if (file_exists($gallery->photo_name)) {
                    unlink($gallery->photo_name);
                }
                $gallery->delete();
            }
        }
        // get sizes
        $sizes = Size::where('product_id', $product->id)->get();
        if ($sizes) {
            foreach ($sizes as $size) {
                $size->delete();
            }
        }
        // get sizes
        $options = Option::where('product_id', $product->id)->get();
        if ($options) {
            foreach ($options as $option) {
                $option->delete();
            }
        }
        // delete
        $product->delete();

        izitoast('warning', 'product delete success!');
        return back();
    }

    /**
     * product status
     */
    public function status($id)
    {
        $product = Product::findOrFail($id);
        if ($product->status === 'active') {
            $product->update([
                'status' => 'deactive',
            ]);
            izitoast('warning', 'product deactive success!');
            return back();
        } else {
            $product->update([
                'status' => 'active',
            ]);
            izitoast('warning', 'product active success!');
            return back();
        }
    }

    // ==========================product gallery================
    public function gallery($id)
    {
        $product = Product::findOrFail($id);
        $galleries = MultiImage::with('product')->where('product_id', $product->id)->get();
        // return ($galleries);
        return view('backend.pages.product.gallery.index', compact('product', 'galleries'));
    }

    /**
     * product gallery store
     */
    public function gallerystore(Request $request)
    {
        if ($request->hasFile('image')) {
            $image = $request->file('image');

            foreach ($image as $value) {
                $name = hexdec(uniqid()) . '.' . $value->getClientOriginalExtension();
                $url = "upload/product/gallery/" . $name;
                $value->move(public_path("upload/product/gallery/"), $name);
                MultiImage::create([
                    'product_id' => $request->product_id,
                    'photo_name' => $url,
                ]);
            }
        }

        izitoast('success', 'product gallery generate success!');
        return back();
    }

    /**
     * product galery delete
     */
    public function gallerydelete($id)
    {
        $gallery = MultiImage::findOrFail($id);
        if (file_exists($gallery->photo_name)) {
            unlink($gallery->photo_name);
        }
        $gallery->delete();
        izitoast('success', 'product gallery image delete success!');
        return back();
    }

    /**
     * product  gallery status
     */
    public function gallerystatus($id)
    {
        $gallery = MultiImage::findOrFail($id);
        if ($gallery->status === 'active') {
            $gallery->update([
                'status' => 'deacative',
            ]);
            izitoast('warning', 'product deactive success!');
            return back();
        } else {
            $gallery->update([
                'status' => 'active',
            ]);
            izitoast('warning', 'product active success!');
            return back();
        }
    }

    /**
     * product  gallery update
     */
    public function galleryupdate(Request $request, $id)
    {
        $gallery = MultiImage::findOrFail($id);

        // validate data
        $request->validate([
            'image' => 'required',
        ]);

        // upload image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $url = "upload/product/gallery/" . $name;
            $image->move(public_path('upload/product/gallery/'), $name);
            if (file_exists($gallery->photo_name)) {
                unlink($gallery->photo_name);
            }
        }

        $gallery->update([
            'photo_name' => isset($url) ? $url : $gallery->photo_name,
        ]);

        izitoast('info', 'product gallery image update success!');
        return back();
    }

    /**
     * product size and option
     */
    public function sizeoption($id)
    {
        $product = Product::where('id', $id)->first();
        $sizes = Size::where('product_id', $product->id)->get();
        $options = Option::where('product_id', $product->id)->get();
        // return ($options);
        return view('backend.pages.product.sizes.index', compact(['product', 'sizes', 'options']));
    }

    /**
     * product size and option
     */
    public function sizeoptionstore(Request $request)
    {
        // validate data
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|max:255',
        ]);

        Size::create([
            'product_id' => $request->product_id,
            'name' => $request->name,
            'price' => $request->price,
        ]);


        izitoast('success', 'product price added success!');
        return back();
    }

    /**
     * delete size option
     */
    public function sizeoptiondelete($id)
    {
        Size::where('id', $id)->delete();
        izitoast('warning', 'product size delete success!');
        return back();
    }

    /**
     * product size and option
     */
    public function optionstore(Request $request)
    {
        // validate data
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|max:255',
        ]);

        Option::create([
            'product_id' => $request->product_id,
            'name' => $request->name,
            'price' => $request->price,
        ]);

        izitoast('success', 'product price added success!');
        return back();
    }

    /**
     * delete size option
     */
    public function optiondelete($id)
    {
        Option::where('id', $id)->delete();
        izitoast('warning', 'product option delete success!');
        return back();
    }
}
