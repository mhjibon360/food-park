<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BloCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = BlogCategory::all();
        return view('backend.pages.blog-category.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pages.blog-category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate data
        $request->validate([
            'name' => 'required|max:255|string|unique:blog_categories,name',
        ]);

        // store data
        BlogCategory::create([
            'name' => $request->name,
            'status' => $request->status ? 'active' : 'deacative',
        ]);

        izitoast('success', 'blog-category create success!');
        return back();
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BlogCategory $blog_category)
    {
        return view('backend.pages.blog-category.edit', compact('blog_category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BlogCategory $blog_category)
    {
        // validate data
        $request->validate([
            'name' => 'required|max:255|string|unique:blog_categories,name,' . $blog_category->id,
        ]);

        // store/update data
        $blog_category->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'status' => $request->status ? 'active' : 'deacative',
            'updated_at' => now(),
        ]);

        izitoast('info', 'blog-category update success!');
        return to_route('admin.blog-category.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BlogCategory $blog_category)
    {
        // delete
        $blog_category->delete();

        izitoast('warning', 'blog-category delete success!');
        return back();
    }

    /**
     * blog-category status
     */
    public function status($id)
    {
        $data = BlogCategory::findOrFail($id);
        // dd($data);

        if ($data->status === 'active') {
            $data->update([
                'status' => 'deacative',
            ]);
            izitoast('warning', 'blog-category deactive success!');
            return back();
        } else {
            $data->update([
                'status' => 'active',
            ]);
            izitoast('warning', 'blog-category active success!');
            return back();
        }
    }
}
