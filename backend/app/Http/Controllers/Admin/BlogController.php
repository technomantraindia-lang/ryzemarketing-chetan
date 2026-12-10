<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest()->paginate(12);
        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blogs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'author' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['required', 'string', 'max:600'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $slug = $this->generateUniqueSlug($validated['title']);
        $imagePath = $request->hasFile('image') ? $this->uploadImage($request->file('image')) : null;
        $isPublished = $request->boolean('is_published', true);

        Blog::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'author' => $validated['author'] ?: 'Ryze Marketing',
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post created successfully!');
    }

    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'author' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['required', 'string', 'max:600'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $slug = $blog->title !== $validated['title']
            ? $this->generateUniqueSlug($validated['title'], $blog->id)
            : $blog->slug;

        $imagePath = $blog->image_path;
        if ($request->hasFile('image')) {
            $this->deleteImageIfLocal($blog->image_path);
            $imagePath = $this->uploadImage($request->file('image'));
        }

        $isPublished = $request->boolean('is_published');

        $blog->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'author' => $validated['author'] ?: 'Ryze Marketing',
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($blog->published_at ?? now()) : null,
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post updated successfully!');
    }

    public function destroy(Blog $blog)
    {
        $this->deleteImageIfLocal($blog->image_path);
        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post deleted successfully!');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'blog-post';
        $slug = $base;
        $counter = 1;

        while (
            Blog::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    private function uploadImage($file): string
    {
        $dir = public_path('uploads/blogs');
        File::ensureDirectoryExists($dir);

        $filename = time() . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/blogs/' . $filename;
    }

    private function deleteImageIfLocal(?string $path): void
    {
        if (!$path || str_starts_with($path, 'uploads/blogs/sample-')) {
            return;
        }
        $fullPath = public_path($path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
