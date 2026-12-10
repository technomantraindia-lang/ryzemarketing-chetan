<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Portfolio;
use App\Models\Solution;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function portfolios(Request $request): JsonResponse
    {
        $category = $request->query('category');

        $items = Portfolio::where('is_active', true)
            ->when($category && $category !== 'all', fn ($q) => $q->where('category', $category))
            ->orderBy('sort_order')
            ->latest()
            ->get()
            ->map(fn (Portfolio $item) => [
                'id' => $item->id,
                'title' => $item->title,
                'category' => $item->category,
                'category_label' => $item->category_label,
                'short_description' => $item->short_description,
                'industry' => $item->industry,
                'client_requirement' => $item->client_requirement,
                'our_solution' => $item->our_solution,
                'execution' => $item->execution,
                'image_url' => $item->image_url,
                'created_at' => $item->created_at?->toIso8601String(),
            ]);

        return $this->corsJson(['data' => $items]);
    }

    public function blogs(Request $request): JsonResponse
    {
        $category = $request->query('category');

        $items = Blog::where('is_published', true)
            ->when($category && $category !== 'all', fn ($q) => $q->where('category', $category))
            ->orderByDesc('published_at')
            ->latest()
            ->get()
            ->map(fn (Blog $blog) => [
                'id' => $blog->id,
                'title' => $blog->title,
                'slug' => $blog->slug,
                'category' => $blog->category,
                'author' => $blog->author,
                'excerpt' => $blog->excerpt,
                'content' => $blog->content,
                'image_url' => $blog->image_url,
                'published_at' => $blog->published_at?->format('M d, Y'),
            ]);

        return $this->corsJson(['data' => $items]);
    }

    public function blogShow(string $slug): JsonResponse
    {
        $blog = Blog::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return $this->corsJson([
            'data' => [
                'id' => $blog->id,
                'title' => $blog->title,
                'slug' => $blog->slug,
                'category' => $blog->category,
                'author' => $blog->author,
                'excerpt' => $blog->excerpt,
                'content' => $blog->content,
                'image_url' => $blog->image_url,
                'published_at' => $blog->published_at?->format('M d, Y'),
            ],
        ]);
    }

    public function solutions(): JsonResponse
    {
        $items = Solution::where('is_active', true)
            ->orderBy('sort_order')
            ->latest()
            ->get()
            ->map(fn (Solution $solution) => [
                'id' => $solution->id,
                'title' => $solution->title,
                'slug' => $solution->slug,
                'short_description' => $solution->short_description,
                'detail_heading' => $solution->detail_heading ?: $solution->title,
                'detail_content' => $solution->detail_content,
                'highlights' => $solution->highlights_list,
                'image_url' => $solution->image_url,
            ]);

        return $this->corsJson(['data' => $items]);
    }

    public function solutionShow(string $slug): JsonResponse
    {
        $solution = Solution::with(['items', 'media'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return $this->corsJson([
            'data' => [
                'id' => $solution->id,
                'title' => $solution->title,
                'slug' => $solution->slug,
                'short_description' => $solution->short_description,
                'detail_heading' => $solution->detail_heading ?: $solution->title,
                'detail_content' => $solution->detail_content,
                'highlights' => $solution->highlights_list,
                'image_url' => $solution->image_url,
                'items' => $solution->items->where('is_active', true)->values()->map(fn ($item) => [
                    'id' => $item->id,
                    'title' => $item->title,
                    'description' => $item->description,
                    'image_url' => $item->image_url,
                ]),
                'media' => $solution->media->where('is_active', true)->values()->map(fn ($m) => [
                    'id' => $m->id,
                    'title' => $m->title,
                    'media_type' => $m->media_type,
                    'media_url' => $m->media_url,
                ]),
            ],
        ]);
    }

    private function corsJson(array $payload, int $status = 200): JsonResponse
    {
        return response()->json($payload, $status, [
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Accept',
        ]);
    }
}
