<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Category;

class BlogController extends Controller
{
    public function home()
    {
        $latest = Blog::where('visible', true)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        return view('home', ['latestBlogs' => $latest]);
    }

    public function blogIndividual(Blog $blog)
    {
        // 3 latest posts (for the bottom grid)
        $latest = Blog::where('visible', true)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        return view('layouts.blogs.blog-individual', [
            'blog'        => $blog,
            'latestBlogs' => $latest
        ]);
    }

    public function publicIndex(Request $request, Category $category = null)
    {
        // grab all cats for the filter bar:
        $categories = Category::all();

        // base query: only visible posts
        $query = Blog::where('visible', true);

        // if a category slug was passed in, filter by it
        if ($category) {
            $query->where('category_id', $category->id);
        }

        // paginate 6 per page
        $blogs = $query->orderBy('published_at','desc')
            ->paginate(6)
            ->withQueryString();  // preserve ?page and category

        return view('blogs', compact('blogs','categories','category'));
    }

    public function index(Request $request)
    {
        $q      = $request->input('q');
        $status = $request->input('status', 'all');
        $category = $request->input('category', 'all');
        $sortBy = in_array($request->input('sort_by'), ['id','title','published_at','created_at','updated_at'])
            ? $request->input('sort_by') : 'id';
        $sortDir = $request->input('sort_dir') === 'asc' ? 'asc' : 'desc';

        $categories = Category::orderBy('name')->get();
        $query = Blog::with('category');

        if ($q) {
            $query->where('title', 'like', "%{$q}%");
        }
        if ($status === 'published') {
            $query->whereNotNull('published_at');
        } elseif ($status === 'draft') {
            $query->whereNull('published_at');
        }
        if ($category !== 'all') {
            $query->where('category_id', $category);
        }

        $blogs = $query
            ->orderBy($sortBy, $sortDir)
            ->paginate(10)
            ->appends($request->only('q','status','category','sort_by','sort_dir'));

        return view('admin.blogs.index', compact('blogs','categories'));
    }

    public function create()
    {
        // ✅ Ensure $blog is always defined in the form
        $blog = new Blog;
        return view('admin.blogs.create', compact('blog'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request, true);

        // image upload
        $path = $request->file('image_path')->store('uploads', 'public');
        $data['image_path'] = "storage/{$path}";
        // first/second image upload (optional)
        if ($request->hasFile('first_image_path')) {
            $firstPath = $request->file('first_image_path')->store('uploads', 'public');
            $data['first_image_path'] = "storage/{$firstPath}";
        }
        if ($request->hasFile('second_image_path')) {
            $secondPath = $request->file('second_image_path')->store('uploads', 'public');
            $data['second_image_path'] = "storage/{$secondPath}";
        }

        // slug
        $data['slug'] = $this->makeSlug($data['title']);

        Blog::create($data);

        return redirect()
            ->route('admin.blogs.index')
            ->with('message', 'Blog created!');
    }

    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $data = $this->validateData($request, false);

        if ($request->hasFile('image_path')) {
            $path = $request->file('image_path')->store('uploads', 'public');
            $data['image_path'] = "storage/{$path}";
        }

        if (isset($data['title']) && $data['title'] !== $blog->title) {
            $data['slug'] = $this->makeSlug($data['title']);
        }

        if ($request->hasFile('first_image_path')) {
            $firstPath = $request->file('first_image_path')->store('uploads', 'public');
            $data['first_image_path'] = "storage/{$firstPath}";
        }
        if ($request->hasFile('second_image_path')) {
            $secondPath = $request->file('second_image_path')->store('uploads', 'public');
            $data['second_image_path'] = "storage/{$secondPath}";
        }


        $blog->update($data);

        return redirect()
            ->route('admin.blogs.index')
            ->with('message', 'Blog updated!');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();

        return back()->with('message', 'Post deleted');
    }

    protected function validateData(Request $request, bool $isNew): array
    {
        $rules = [
            'title'            => 'required|string|max:255',
            'name'             => 'nullable|string|max:255',    // Featured person
            'location'         => 'nullable|string|max:255',
            'description'      => 'required|string',
            'excerpt'          => 'nullable|string',
            'meta_description' => 'nullable|string|max:255',
            'category_id'      => 'nullable|exists:categories,id',
            'highlighted'      => 'boolean',
            'priority'         => 'nullable|integer',
            'published_at'     => 'nullable|date',
            'visible'          => 'boolean',
            'first_image_path'  => 'nullable|image',
            'second_image_path' => 'nullable|image',

        ];

        // new posts must include an image
        $rules['image_path'] = $isNew
            ? 'required|image'
            : 'nullable|image';

        return $request->validate($rules);
    }

    protected function makeSlug(string $title): string
    {
        $base = Str::slug($title);
        return "{$base}-" . time();
    }
}
