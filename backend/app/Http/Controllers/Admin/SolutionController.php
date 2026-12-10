<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Solution;
use App\Models\SolutionItem;
use App\Models\SolutionMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SolutionController extends Controller
{
    public function index()
    {
        $solutions = Solution::withCount(['items', 'media'])->orderBy('sort_order')->latest()->paginate(12);
        return view('admin.solutions.index', compact('solutions'));
    }

    public function create()
    {
        return view('admin.solutions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'short_description' => ['required', 'string', 'max:1000'],
            'detail_heading' => ['nullable', 'string', 'max:255'],
            'detail_content' => ['required', 'string'],
            'highlights' => ['nullable', 'string', 'max:3000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $slug = $this->generateUniqueSlug($validated['title']);
        $imagePath = $this->uploadImage($request->file('image'));

        Solution::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'short_description' => $validated['short_description'],
            'detail_heading' => $validated['detail_heading'] ?? null,
            'detail_content' => $validated['detail_content'],
            'highlights' => $validated['highlights'] ?? null,
            'image_path' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.solutions.index')->with('success', 'New solution added! It will now appear in the Our Solutions dropdown, Categories page, and its own Detail page.');
    }

    public function edit(Solution $solution)
    {
        return view('admin.solutions.edit', compact('solution'));
    }

    public function update(Request $request, Solution $solution)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'short_description' => ['required', 'string', 'max:1000'],
            'detail_heading' => ['nullable', 'string', 'max:255'],
            'detail_content' => ['required', 'string'],
            'highlights' => ['nullable', 'string', 'max:3000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $slug = $solution->title !== $validated['title']
            ? $this->generateUniqueSlug($validated['title'], $solution->id)
            : $solution->slug;

        $imagePath = $solution->image_path;
        if ($request->hasFile('image')) {
            $this->deleteImageIfLocal($solution->image_path);
            $imagePath = $this->uploadImage($request->file('image'));
        }

        $solution->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'short_description' => $validated['short_description'],
            'detail_heading' => $validated['detail_heading'] ?? null,
            'detail_content' => $validated['detail_content'],
            'highlights' => $validated['highlights'] ?? null,
            'image_path' => $imagePath,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.solutions.index')->with('success', 'Solution updated successfully!');
    }

    public function destroy(Solution $solution)
    {
        $this->deleteImageIfLocal($solution->image_path);
        $solution->delete();

        return redirect()->route('admin.solutions.index')->with('success', 'Solution deleted successfully!');
    }

    public function manageContent(Solution $solution)
    {
        $solution->load(['items', 'media']);
        return view('admin.solutions.content', compact('solution'));
    }

    public function storeItem(Request $request, Solution $solution)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $dir = public_path('uploads/solutions/items');
        File::ensureDirectoryExists($dir);
        $file = $request->file('image');
        $filename = time() . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        $solution->items()->create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image_path' => 'uploads/solutions/items/' . $filename,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        return back()->with('success', 'Card added to "What We Create" section!');
    }

    public function destroyItem(Solution $solution, SolutionItem $item)
    {
        if ($item->solution_id === $solution->id) {
            $this->deleteImageIfLocal($item->image_path);
            $item->delete();
        }
        return back()->with('success', 'Card removed.');
    }

    public function storeMedia(Request $request, Solution $solution)
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'media_type' => ['required', 'in:video,image'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'media_file' => ['required', 'file', 'mimes:mp4,webm,mov,jpeg,png,jpg,webp', 'max:51200'],
        ]);

        $dir = public_path('uploads/solutions/media');
        File::ensureDirectoryExists($dir);
        $file = $request->file('media_file');
        $filename = time() . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        $solution->media()->create([
            'title' => $validated['title'] ?? null,
            'media_type' => $validated['media_type'],
            'media_path' => 'uploads/solutions/media/' . $filename,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        return back()->with('success', 'Media added to "Ideas that move." gallery!');
    }

    public function destroyMedia(Solution $solution, SolutionMedia $media)
    {
        if ($media->solution_id === $solution->id) {
            $this->deleteImageIfLocal($media->media_path);
            $media->delete();
        }
        return back()->with('success', 'Media item removed.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'solution';
        $slug = $base;
        $counter = 1;

        while (
            Solution::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    private function uploadImage($file): string
    {
        $dir = public_path('uploads/solutions');
        File::ensureDirectoryExists($dir);

        $filename = time() . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/solutions/' . $filename;
    }

    private function deleteImageIfLocal(?string $path): void
    {
        if (!$path) {
            return;
        }
        $fullPath = public_path($path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
