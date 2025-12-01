<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Testimonial::all();
        return view('backend.pages.testimonial.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pages.testimonial.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate data
        $request->validate([
            'image' => 'required',
            'name' => 'required',
            'designation' => 'required',
            'details' => 'required',
        ]);


        // upload image
        if ($request->hasFile('image')) {
            $bg_image = $request->file('image');
            $bg_imagename = hexdec(uniqid()) . '.' . $bg_image->getClientOriginalExtension();
            $bg_imageurl = "upload/testimonial/" . $bg_imagename;
            $bg_image->move(public_path('upload/testimonial/'), $bg_imagename);
        }

        // store data
        Testimonial::create([
            'image' => $bg_imageurl,
            'name' => $request->name,
            'designation' => $request->designation,
            'details' => $request->details,
            'status' => $request->status ? 'active' : 'deactive',
        ]);

        izitoast('success', 'Testimonial create success!');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Testimonial $testimonial)
    {
        return view('backend.pages.testimonial.show', compact('testimonial'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Testimonial $testimonial)
    {
        // return($testimonial);
        return view('backend.pages.testimonial.edit', compact('testimonial'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Testimonial $testimonial)
    {
        // validate data
        $request->validate([
            'image' => 'nullable',
            'name' => 'required',
            'designation' => 'required',
            'details' => 'required',
        ]);


        // upload image
        if ($request->hasFile('image')) {
            $bg_image = $request->file('image');
            $bg_imagename = hexdec(uniqid()) . '.' . $bg_image->getClientOriginalExtension();
            $bg_imageurl = "upload/testimonial/" . $bg_imagename;
            $bg_image->move(public_path('upload/testimonial/'), $bg_imagename);
            if (file_exists($testimonial->image)) {
                unlink($testimonial->image);
            }
        }

        // store data
        $testimonial->update([
            'image' => isset($bg_imageurl) ? $bg_imageurl : $testimonial->image,
            'name' => $request->name,
            'designation' => $request->designation,
            'details' => $request->details,
            'status' => $request->status ? 'active' : 'deactive',
            'updated_at' => now(),
        ]);

        izitoast('info', 'testimonial update success!');
        return to_route('admin.testimonial.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Testimonial $testimonial)
    {

        if (file_exists($testimonial->image)) {
            unlink($testimonial->image);
        }

        // delete
        $testimonial->delete();

        izitoast('warning', 'testimonial delete success!');
        return back();
    }

    /**
     * testimonial status
     */
    public function status($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        if ($testimonial->status === 'active') {
            $testimonial->update([
                'status' => 'deacative',
            ]);
            izitoast('warning', 'testimonial deactive success!');
            return back();
        } else {
            $testimonial->update([
                'status' => 'active',
            ]);
            izitoast('warning', 'testimonial active success!');
            return back();
        }
    }
}
