<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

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
        $latest = Blog::where('visible', true)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        return view('layouts.blogs.blog-individual', [
            'blog'        => $blog->load('images','category'),
            'latestBlogs' => $latest
        ]);
    }

    public function publicIndex(Request $request, Category $category = null)
    {
        $categories = Category::all();
        $query = Blog::where('visible', true);

        if ($category) {
            $query->where('category_id', $category->id);
        }

        $blogs = $query->orderBy('published_at','desc')
            ->paginate(6)
            ->withQueryString();

        return view('blogs', compact('blogs','categories','category'));
    }

    public function index(Request $request)
    {
        $q        = $request->input('q');
        $status   = $request->input('status', 'all');
        $category = $request->input('category', 'all');
        $sortBy   = in_array($request->input('sort_by'), ['id','title','published_at','created_at','updated_at'])
            ? $request->input('sort_by') : 'id';
        $sortDir  = $request->input('sort_dir') === 'asc' ? 'asc' : 'desc';

        $categories = Category::orderBy('name')->get();
        $query = Blog::with('category');

        if ($q) $query->where('title', 'like', "%{$q}%");
        if ($status === 'published') $query->whereNotNull('published_at');
        elseif ($status === 'draft') $query->whereNull('published_at');

        if ($category !== 'all') $query->where('category_id', $category);

        $blogs = $query->orderBy($sortBy, $sortDir)
            ->paginate(10)
            ->appends($request->only('q','status','category','sort_by','sort_dir'));

        return view('admin.blogs.index', compact('blogs','categories'));
    }

    public function create()
    {
        $blog = new Blog;
        return view('admin.blogs.create', compact('blog'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request, true);

        // slug
        $data['slug'] = $this->makeSlug($data['title']);

        // hero image (required on create)
        $path = $request->file('image_path')->store('uploads', 'public');
        $data['image_path'] = "storage/{$path}";

        // optional extras
        if ($request->hasFile('first_image_path')) {
            $firstPath = $request->file('first_image_path')->store('uploads', 'public');
            $data['first_image_path'] = "storage/{$firstPath}";
        }
        if ($request->hasFile('second_image_path')) {
            $secondPath = $request->file('second_image_path')->store('uploads', 'public');
            $data['second_image_path'] = "storage/{$secondPath}";
        }
        // ✅ NEW: mobile hero
        if ($request->hasFile('hero_mobile_image_path')) {
            $mobPath = $request->file('hero_mobile_image_path')->store('uploads', 'public');
            $data['hero_mobile_image_path'] = "storage/{$mobPath}";
        }

        // ✅ ensure booleans saved even if unchecked
        $data['highlighted'] = $request->boolean('highlighted');
        $data['visible']     = $request->boolean('visible');

        $blog = Blog::create($data);

        $this->syncGallery($request, $blog);

        return redirect()->route('admin.blogs.index')->with('message', 'Blog created!');
    }

    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $data = $this->validateData($request, false);

        // hero image (optional on edit)
        if ($request->hasFile('image_path')) {
            $path = $request->file('image_path')->store('uploads', 'public');
            $data['image_path'] = "storage/{$path}";
        }

        // slug only if title changed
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
        // ✅ NEW: mobile hero on edit
        if ($request->hasFile('hero_mobile_image_path')) {
            $mobPath = $request->file('hero_mobile_image_path')->store('uploads', 'public');
            $data['hero_mobile_image_path'] = "storage/{$mobPath}";
        }

        // ✅ ensure booleans update correctly
        $data['highlighted'] = $request->boolean('highlighted');
        $data['visible']     = $request->boolean('visible');

        $blog->update($data);

        $this->syncGallery($request, $blog);

        return redirect()->route('admin.blogs.index')->with('message', 'Blog updated!');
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
            'name'             => 'nullable|string|max:255',
            'location'         => 'nullable|string|max:255',
            'description'      => 'nullable|string',
            'excerpt'          => 'nullable|string',
            'meta_title'       => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'category_id'      => 'required|exists:categories,id',
            'highlighted'      => 'nullable|boolean',
            'priority'         => 'nullable|integer',
            'published_at'     => 'nullable|date',
            'visible'          => 'nullable|boolean',

            // hero/extra images
            'image_path'             => $isNew ? 'required|image|mimes:jpg,jpeg,png,webp,avif|max:20480' : 'nullable|image|mimes:jpg,jpeg,png,webp,avif|max:20480',
            'first_image_path'       => 'nullable|image|mimes:jpg,jpeg,png,webp,avif|max:20480',
            'second_image_path'      => 'nullable|image|mimes:jpg,jpeg,png,webp,avif|max:20480',
            'hero_mobile_image_path' => 'nullable|image|mimes:jpg,jpeg,png,webp,avif|max:20480',
            'hero_alt'               => 'nullable|string|max:255',

            // ✅ hero controls
            'hero_pos_x'      => 'nullable|numeric|between:0,100',
            'hero_pos_y'      => 'nullable|numeric|between:0,100',
            'hero_overlay'    => 'nullable|numeric|between:0,1',
            'hero_h_desktop'  => 'nullable|string|max:20',
            'hero_h_mobile'   => 'nullable|string|max:20',
            'hero_h_align'    => 'nullable|in:left,center,right',
            'hero_v_align'    => 'nullable|in:top,middle,bottom',
            'hero_text_color' => 'nullable|string|max:20',

            // ✅ SEO arrays
            'seo_primary_keywords'     => 'nullable|array',
            'seo_primary_keywords.*'   => 'nullable|string|max:255',
            'seo_secondary_keywords'   => 'nullable|array',
            'seo_secondary_keywords.*' => 'nullable|string|max:255',
            'seo_longtail_phrases'     => 'nullable|array',
            'seo_longtail_phrases.*'   => 'nullable|string|max:255',
            'seo_local_keywords'       => 'nullable|array',
            'seo_local_keywords.*'     => 'nullable|string|max:255',

            // gallery
            'images'              => 'nullable|array',
            'images.*.file'       => 'nullable|image|mimes:jpg,jpeg,png,webp,avif|max:20480',
            'images.*.alt'        => 'nullable|string|max:255',
            'images.*.caption'    => 'nullable|string|max:255',
            'images.*.sort_order' => 'nullable|integer|min:0',
            'remove_image_ids'    => 'nullable|array',
            'remove_image_ids.*'  => 'integer|exists:blog_images,id',
        ];

        $data = $request->validate($rules);

        // Normalize numeric strings → float
        foreach (['hero_pos_x','hero_pos_y','hero_overlay'] as $f) {
            if (array_key_exists($f, $data) && $data[$f] !== null && $data[$f] !== '') {
                $data[$f] = (float) $data[$f];
            }
        }

        return $data;
    }

    protected function makeSlug(string $title): string
    {
        $base = Str::slug($title);
        return "{$base}-" . time();
    }

    private function syncGallery(Request $request, Blog $blog): void
    {
        // remove existing
        foreach ((array) $request->input('remove_image_ids', []) as $id) {
            if ($img = $blog->images()->find($id)) {
                if (str_starts_with($img->image_path, 'storage/')) {
                    $rel = str_replace('storage/', '', $img->image_path);
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($rel);
                }
                $img->delete();
            }
        }

        // update order for existing (hidden inputs)
        foreach ((array) $request->input('existing_sort_orders', []) as $id => $order) {
            if ($img = $blog->images()->find($id)) {
                $img->update(['sort_order' => (int) $order]);
            }
        }

        // add new uploads (IGNORE rows without file)
        $rows = $request->file('images', []); // images[0][file], images[1][file], ...
        foreach ($rows as $idx => $row) {
            $file = is_array($row) ? ($row['file'] ?? null) : $row;
            if ($file instanceof \Illuminate\Http\UploadedFile) {
                $path = $file->store('uploads', 'public');
                $blog->images()->create([
                    'image_path' => "storage/{$path}",
                    'alt'        => $request->input("images.$idx.alt") ?: null,
                    'caption'    => $request->input("images.$idx.caption") ?: null,
                    'sort_order' => (int) ($request->input("images.$idx.sort_order") ?? 0),
                ]);
            }
        }
    }
}
