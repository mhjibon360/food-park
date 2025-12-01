<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Counter;
use Illuminate\Http\Request;

class CounterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Counter::all();
        return view('backend.pages.counter.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pages.counter.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate data
        $request->validate([
            'icon' => 'required',
            'number' => 'required',
            'title' => 'required',
        ]);

        // store data
        Counter::create([
            'icon' => $request->icon,
            'number' => $request->number,
            'title' => $request->title,
            'status' => $request->status ? 'active' : 'deacative',
        ]);

        izitoast('success', 'counter create success!');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(counter $counter)
    {
        return view('backend.pages.counter.show', compact('counter'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(counter $counter)
    {
        return view('backend.pages.counter.edit', compact('counter'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, counter $counter)
    {

        // validate data
        $request->validate([
            'icon' => 'required',
            'title' => 'required',
            'number' => 'required',
        ]);

        // store/update data
        $counter->update([
            'icon' => $request->icon,
            'title' => $request->title,
            'number' => $request->number,
            'status' => $request->status ? 'active' : 'decative',
            'updated_at' => now(),
        ]);

        izitoast('info', 'counter update success!');
        return to_route('admin.counter.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(counter $counter)
    {
        // delete
        $counter->delete();

        izitoast('warning', 'counter delete success!');
        return back();
    }

    /**
     * counter status
     */
    public function status($id)
    {
        $data = Counter::findOrFail($id);
        // dd($data);

        if ($data->status === 'active') {
            $data->update([
                'status' => 'deacative',
            ]);
            izitoast('warning', 'counter deactive success!');
            return back();
        } else {
            $data->update([
                'status' => 'active',
            ]);
            izitoast('warning', 'counter active success!');
            return back();
        }
    }
}
