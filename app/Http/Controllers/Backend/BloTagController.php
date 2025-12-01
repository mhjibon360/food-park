<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BlogTag;
use Illuminate\Http\Request;

class BloTagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = BlogTag::all();
        return view('backend.pages.blog-tag.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pages.blog-tag.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate data
        $request->validate([
            'name' => 'required|max:255|string|unique:blog_tags,name',
        ]);

        // store data
        BlogTag::create([
            'name' => $request->name,
            'popular_tag' => $request->popular_tag,
            'status' => $request->status ? 'active' : 'deacative',
        ]);

        izitoast('success', 'blog-tag create success!');
        return back();
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blogtag $blog_tag)
    {
        return view('backend.pages.blog-tag.edit', compact('blog_tag'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blogtag $blog_tag)
    {
        // validate data
        $request->validate([
            'name' => 'required|max:255|string|unique:blog_tags,name,' . $blog_tag->id,
        ]);

        // store/update data
        $blog_tag->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'popular_tag' => $request->popular_tag,
            'status' => $request->status ? 'active' : 'deacative',
            'updated_at' => now(),
        ]);

        izitoast('info', 'blog-tag update success!');
        return to_route('admin.blog-tag.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blogtag $blog_tag)
    {
        // delete
        $blog_tag->delete();

        izitoast('warning', 'blog-tag delete success!');
        return back();
    }

    /**
     * blog-tag status
     */
    public function status($id)
    {
        $data = BlogTag::findOrFail($id);
        // dd($data);

        if ($data->status === 'active') {
            $data->update([
                'status' => 'deacative',
            ]);
            izitoast('warning', 'blog-tag deactive success!');
            return back();
        } else {
            $data->update([
                'status' => 'active',
            ]);
            izitoast('warning', 'blog-tag active success!');
            return back();
        }
    }
}
