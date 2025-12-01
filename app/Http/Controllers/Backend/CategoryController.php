<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Category::all();
        return view('backend.pages.resturent-category.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pages.resturent-category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate data
        $request->validate([
            'name' => 'required|max:255|string|unique:categories,name',
        ]);

        // store data
        Category::create([
            'name' => $request->name,
            'show_at_tab' => $request->show_at_tab ?? '',
            'status' => $request->status ? 'active' : 'deacative',
        ]);

        izitoast('success', 'resturent-category create success!');
        return back();
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $resturent_category)
    {
        return view('backend.pages.resturent-category.edit', compact('resturent_category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $resturent_category)
    {
        // validate data
        $request->validate([
            'name' => 'required|max:255|string|unique:categories,name,' . $resturent_category->id,
        ]);

        // store/update data
        $resturent_category->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'show_at_tab' => $request->show_at_tab ?? '',
            'status' => $request->status ? 'active' : 'deacative',
            'updated_at' => now(),
        ]);

        izitoast('info', 'resturent-category update success!');
        return to_route('admin.resturent-category.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $resturent_category)
    {
        // delete
        $resturent_category->delete();

        izitoast('warning', 'resturent-category delete success!');
        return back();
    }

    /**
     * resturent-category status
     */
    public function status($id)
    {
        $data = Category::findOrFail($id);
        // dd($data);

        if ($data->status === 'active') {
            $data->update([
                'status' => 'deacative',
            ]);
            izitoast('warning', 'resturent-category deactive success!');
            return back();
        } else {
            $data->update([
                'status' => 'active',
            ]);
            izitoast('warning', 'resturent-category active success!');
            return back();
        }
    }
}
