<?php

namespace App\Http\Controllers\Backend;

use App\Models\BlogTag;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class BlogPostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = BlogPost::with(['user', 'category', 'tags'])->get();
        return view('backend.pages.blog.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = BlogCategory::where('status', 'active')->orderBy('name', 'asc')->get();
        $tags = BlogTag::where('status', 'active')->orderBy('name', 'asc')->get();
        return view('backend.pages.blog.create', compact(['categories', 'tags']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate data
        $request->validate([
            'category_id' => 'required',
            'title' => 'required',
            'details' => 'required',
            'thumbnail' => 'required',
        ]);


        // upload image
        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');
            $name = hexdec(uniqid()) . '.' . $thumbnail->getClientOriginalExtension();
            $url = "upload/blog/thumbnail/" . $name;
            $thumbnail->move(public_path('upload/blog/thumbnail/'), $name);
        }

        // store data
        $blogpost = BlogPost::create([
            'thumbnail' => $url,
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'details' => $request->details,
            'status' => $request->status ? 'active' : 'deacative',
        ]);

        $blogpost->tags()->attach($request->tags);

        izitoast('success', 'blog create success!');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(BlogPost $blog)
    {
        return view('backend.pages.blog.show', compact('blog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BlogPost $blog)
    {
        $categories = BlogCategory::where('status', 'active')->orderBy('name', 'asc')->get();
        $tags = BlogTag::where('status', 'active')->orderBy('name', 'asc')->get();
        return view('backend.pages.blog.edit', compact(['categories', 'tags', 'blog']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BlogPost $blog)
    {

        // return ($request->all());

        // validate data
        $request->validate([
            'category_id' => 'required',
            'title' => 'required',
            'details' => 'required',
            'thumbnail' => 'nullable',
        ]);

        // upload image
        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');
            $name = hexdec(uniqid()) . '.' . $thumbnail->getClientOriginalExtension();
            $url = "upload/blog/thumbnail/" . $name;
            $thumbnail->move(public_path('upload/blog/thumbnail/'), $name);
            if (file_exists($blog->thumbnail)) {
                unlink($blog->thumbnail);
            }
        }

        // store data
        $blog->update([
            'thumbnail' =>  isset($url) ? $url : $blog->thumbnail,
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => $request->slug,
            'details' => $request->details,
            'status' => $request->status ? 'active' : 'deacative',
            'updated_at' => now(),
        ]);

        izitoast('info', 'blog update success!');
        return to_route('admin.blog.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BlogPost $blog)
    {
        if (file_exists($blog->thumbnail)) {
            unlink($blog->thumbnail);
        }

        // delete
        $blog->delete();

        izitoast('warning', 'blog delete success!');
        return back();
    }

    /**
     * blog status
     */
    public function status($id)
    {
        $blog = BlogPost::findOrFail($id);
        if ($blog->status === 'active') {
            $blog->update([
                'status' => 'deacative',
            ]);
            izitoast('warning', 'blog deactive success!');
            return back();
        } else {
            $blog->update([
                'status' => 'active',
            ]);
            izitoast('warning', 'blog active success!');
            return back();
        }
    }
}
