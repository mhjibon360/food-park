<?php

namespace App\Http\Controllers\Backend;

use App\Models\Chooseus;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ChooseusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Chooseus::all();
        return view('backend.pages.chooseus.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pages.chooseus.create');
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
            'details' => 'required',
        ]);

        // store data
        Chooseus::create([
            'icon' => $request->icon,
            'title' => $request->title,
            'details' => $request->details,
            'status' => $request->status ? 'active' : 'deacative',
        ]);

        izitoast('success', 'service create success!');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Chooseus $chooseu)
    {
        return view('backend.pages.chooseus.show', compact('chooseu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chooseus $chooseu)
    {
        return view('backend.pages.chooseus.edit', compact('chooseu'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chooseus $chooseu)
    {

        // validate data
        $request->validate([
            'icon' => 'required',
            'title' => 'required',
            'details' => 'required',
        ]);




        // store data
        $chooseu->update([
            'icon' => $request->icon,
            'title' => $request->title,
            'details' => $request->details,
            'status' => $request->status ? 'active' : 'deactive',
            'updated_at' => now(),
        ]);

        izitoast('info', 'service update success!');
        return to_route('admin.chooseus.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chooseus $chooseu)
    {
        // delete
        $chooseu->delete();

        izitoast('warning', 'service delete success!');
        return back();
    }

    /**
     * chooseus status
     */
    public function status($id)
    {
        $data = Chooseus::findOrFail($id);
        // dd($data);

        if ($data->status === 'active') {
            $data->update([
                'status' => 'deacative',
            ]);
            izitoast('warning', 'service deactive success!');
            return back();
        } else {
            $data->update([
                'status' => 'active',
            ]);
            izitoast('warning', 'service active success!');
            return back();
        }
    }
}
