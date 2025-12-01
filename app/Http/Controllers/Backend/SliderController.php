<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Banner::all();
        return view('backend.pages.slider.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pages.slider.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // return ($request->all());

        // validate data
        $request->validate([
            'bg_image' => 'required',
            'image' => 'required',
            'offer' => 'nullable',
            'heading' => 'required',
            'title' => 'required',
            'details' => 'required|string',
            'url' => 'nullable',
        ]);


        // upload image
        if ($request->hasFile('bg_image')) {
            $bg_image = $request->file('bg_image');
            $bg_imagename = hexdec(uniqid()) . '.' . $bg_image->getClientOriginalExtension();
            $bg_imageurl = "upload/slider/" . $bg_imagename;
            $bg_image->move(public_path('upload/slider/'), $bg_imagename);
        }

        // upload image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagename = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $imageurl = "upload/slider/" . $imagename;
            $image->move(public_path('upload/slider/'), $imagename);
        }

        // store data
        Banner::create([
            'bg_image' => $bg_imageurl,
            'image' => $imageurl,
            'offer' => $request->offer,
            'heading' => $request->heading,
            'title' => $request->title,
            'details' => $request->details,
            'url' => $request->url,
            'status' => $request->status ? 'active' : 'deactive',
        ]);

        izitoast('success', 'Slider create success!');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Banner $slider)
    {
        return view('backend.pages.slider.show',compact('slider'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Banner $slider)
    {
        return view('backend.pages.slider.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Banner $slider)
    {

        // validate data
        $request->validate([
            'bg_image' => 'nullable',
            'image' => 'nullable',
            'offer' => 'nullable',
            'heading' => 'required',
            'title' => 'required',
            'details' => 'required|string',
            'url' => 'nullable',
        ]);


        // upload image
        if ($request->hasFile('bg_image')) {
            $bg_image = $request->file('bg_image');
            $bg_imagename = hexdec(uniqid()) . '.' . $bg_image->getClientOriginalExtension();
            $bg_imageurl = "upload/slider/" . $bg_imagename;
            $bg_image->move(public_path('upload/slider/'), $bg_imagename);
            if (file_exists($slider->bg_image)) {
                unlink($slider->bg_image);
            }
        }

        // upload image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagename = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $imageurl = "upload/slider/" . $imagename;
            $image->move(public_path('upload/slider/'), $imagename);
            if (file_exists($slider->image)) {
                unlink($slider->image);
            }
        }

        // store data
        $slider->update([
            'bg_image' => isset($bg_imageurl) ? $bg_imageurl : $slider->bg_image,
            'image' =>  isset($imageurl) ? $imageurl : $slider->image,
            'offer' => $request->offer,
            'heading' => $request->heading,
            'title' => $request->title,
            'details' => $request->details,
            'url' => $request->url,
            'status' => $request->status ? 'active' : 'deactive',
            'updated_at' => now(),
        ]);

        izitoast('info', 'Slider update success!');
        return to_route('admin.slider.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Banner $slider)
    {
        if (file_exists($slider->bg_image)) {
            unlink($slider->bg_image);
        }

        if (file_exists($slider->image)) {
            unlink($slider->image);
        }
        // delete
        $slider->delete();

        izitoast('warning', 'Slider delete success!');
        return back();
    }

    /**
     * slider status
     */
    public function status($id)
    {
        $slider = Banner::findOrFail($id);
        if ($slider->status === 'active') {
            $slider->update([
                'status' => 'deactive',
            ]);
            izitoast('warning', 'Slider deactive success!');
            return back();
        } else {
            $slider->update([
                'status' => 'active',
            ]);
            izitoast('warning', 'Slider active success!');
            return back();
        }
    }
}
