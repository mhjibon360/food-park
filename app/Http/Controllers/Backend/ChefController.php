<?php

namespace App\Http\Controllers\Backend;

use App\Models\Chef;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ChefController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Chef::all();
        return view('backend.pages.chef.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pages.chef.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate data
        $request->validate([
            'image' => 'nullable',
            'name' => 'required',
            'designation' => 'required',
            'facebook' => 'nullable',
            'instagram' => 'nullable',
            'twitter' => 'nullable',
            'behance' => 'nullable',
        ]);


        // upload image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagename = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $imageurl = "upload/chef/" . $imagename;
            $image->move(public_path('upload/chef/'), $imagename);
        }

        // store data
        Chef::create([
            'image' => isset($imageurl) ? $imageurl : '',
            'name' => $request->name,
            'designation' => $request->designation,
            'facebook' => $request->facebook,
            'instagram' => $request->instagram,
            'twitter' => $request->twitter,
            'behance' => $request->behance,
            'show_at_home' => $request->show_at_home,
            'status' => $request->status ? 'active' : 'deactive',
        ]);

        izitoast('success', 'chef create success!');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Chef $chef)
    {
        return view('backend.pages.chef.show', compact('chef'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chef $chef)
    {
        return view('backend.pages.chef.edit', compact('chef'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chef $chef)
    {

        // validate data
        $request->validate([
            'image' => 'nullable',
            'name' => 'required',
            'designation' => 'required',
            'facebook' => 'nullable',
            'instagram' => 'nullable',
            'twitter' => 'nullable',
            'behance' => 'nullable',
        ]);

        // upload image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagename = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $imageurl = "upload/chef/" . $imagename;
            $image->move(public_path('upload/chef/'), $imagename);
            if (file_exists($chef->image)) {
                unlink($chef->image);
            }
        }

        // store data
        $chef->update([
            'image' =>  isset($imageurl) ? $imageurl : $chef->image,
            'name' => $request->name,
            'designation' => $request->designation,
            'facebook' => $request->facebook,
            'instagram' => $request->instagram,
            'twitter' => $request->twitter,
            'behance' => $request->behance,
            'show_at_home' => $request->show_at_home,
            'status' => $request->status ? 'active' : 'deacative',
            'updated_at' => now(),
        ]);

        izitoast('info', 'chef update success!');
        return to_route('admin.chef.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chef $chef)
    {
        if (file_exists($chef->image)) {
            unlink($chef->image);
        }
        // delete
        $chef->delete();

        izitoast('warning', 'chef delete success!');
        return back();
    }

    /**
     * chef status
     */
    public function status($id)
    {
        $chef = Chef::findOrFail($id);
        if ($chef->status === 'active') {
            $chef->update([
                'status' => 'deacative',
            ]);
            izitoast('warning', 'chef deactive success!');
            return back();
        } else {
            $chef->update([
                'status' => 'active',
            ]);
            izitoast('warning', 'chef active success!');
            return back();
        }
    }
}
