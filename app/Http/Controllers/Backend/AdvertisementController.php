<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use Illuminate\Http\Request;

class AdvertisementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Advertisement::all();
        return view('backend.pages.advertisement.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pages.advertisement.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate data
        $request->validate([
            'image' => 'nullable',
            'title' => 'required',
            'details' => 'required',
        ]);


        // upload image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagename = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $imageurl = "upload/advertisement/" . $imagename;
            $image->move(public_path('upload/advertisement/'), $imagename);
        }

        // store data
        Advertisement::create([
            'image' => isset($imageurl) ? $imageurl : '',
            'title' => $request->title,
            'details' => $request->details,
            'status' => $request->status ? 'active' : 'deactive',
        ]);

        izitoast('success', 'advertisement create success!');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(advertisement $advertisement)
    {
        return view('backend.pages.advertisement.show', compact('advertisement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(advertisement $advertisement)
    {
        return view('backend.pages.advertisement.edit', compact('advertisement'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, advertisement $advertisement)
    {

        // validate data
        $request->validate([
            'image' => 'nullable',
            'title' => 'required',
            'details' => 'required',
        ]);

        // upload image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagename = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $imageurl = "upload/advertisement/" . $imagename;
            $image->move(public_path('upload/advertisement/'), $imagename);
            if (file_exists($advertisement->image)) {
                unlink($advertisement->image);
            }
        }

        // store data
        $advertisement->update([
            'image' =>  isset($imageurl) ? $imageurl : $advertisement->image,
            'title' => $request->title,
            'details' => $request->details,
            'status' => $request->status ? 'active' : 'deacative',
            'updated_at' => now(),
        ]);

        izitoast('info', 'advertisement update success!');
        return to_route('admin.advertisement.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(advertisement $advertisement)
    {
        if (file_exists($advertisement->image)) {
            unlink($advertisement->image);
        }
        // delete
        $advertisement->delete();

        izitoast('warning', 'advertisement delete success!');
        return back();
    }

    /**
     * advertisement status
     */
    public function status($id)
    {
        $advertisement = Advertisement::findOrFail($id);
        if ($advertisement->status === 'active') {
            $advertisement->update([
                'status' => 'deacative',
            ]);
            izitoast('warning', 'advertisement deactive success!');
            return back();
        } else {
            $advertisement->update([
                'status' => 'active',
            ]);
            izitoast('warning', 'advertisement active success!');
            return back();
        }
    }
}
