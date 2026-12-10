<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');

        $blogs = Blog::where('is_published', true)
            ->when($category, fn ($q) => $q->where('category', $category))
            ->orderByDesc('published_at')
            ->latest()
            ->paginate(9);

        $categories = Blog::where('is_published', true)
            ->distinct()
            ->pluck('category');

        return view('blog.index', compact('blogs', 'categories', 'category'));
    }

    public function show(string $slug)
    {
        $blog = Blog::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $relatedBlogs = Blog::where('is_published', true)
            ->where('id', '!=', $blog->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('blog.show', compact('blog', 'relatedBlogs'));
    }
}
