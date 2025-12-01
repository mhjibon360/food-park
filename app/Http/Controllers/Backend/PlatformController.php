<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Platform;
use Illuminate\Http\Request;

class PlatformController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Platform::all();
        return view('backend.pages.Platform.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pages.Platform.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate data
        $request->validate([
            'icon' => 'required',
            'title' => 'required',
            'heading' => 'required',
        ]);

        // store data
        Platform::create([
            'icon' => $request->icon,
            'title' => $request->title,
            'heading' => $request->heading,
            'status' => $request->status ? 'active' : 'deacative',
        ]);

        izitoast('success', 'platform create success!');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Platform $platform)
    {
        return view('backend.pages.Platform.show', compact('platform'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Platform $platform)
    {
        return view('backend.pages.Platform.edit', compact('platform'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Platform $platform)
    {

        // validate data
        $request->validate([
            'icon' => 'required',
            'title' => 'required',
            'heading' => 'required',
        ]);

        // store/update data
        $platform->update([
            'icon' => $request->icon,
            'title' => $request->title,
            'heading' => $request->heading,
            'status' => $request->status ? 'active' : 'decative',
            'updated_at' => now(),
        ]);

        izitoast('info', 'platform update success!');
        return to_route('admin.platform.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Platform $platform)
    {
        // delete
        $platform->delete();

        izitoast('warning', 'platform delete success!');
        return back();
    }

    /**
     * Platform status
     */
    public function status($id)
    {
        $data = Platform::findOrFail($id);
        // dd($data);

        if ($data->status === 'active') {
            $data->update([
                'status' => 'deacative',
            ]);
            izitoast('warning', 'platform deactive success!');
            return back();
        } else {
            $data->update([
                'status' => 'active',
            ]);
            izitoast('warning', 'platform active success!');
            return back();
        }
    }
}
