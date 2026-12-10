<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::orderBy('sort_order')->latest()->paginate(12);
        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create()
    {
        $categories = Portfolio::CATEGORIES;
        return view('admin.portfolios.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:personalised-inputs,corporate-gifting,events-exhibitions,branding-marketing'],
            'short_description' => ['required', 'string', 'max:1000'],
            'industry' => ['nullable', 'string', 'max:255'],
            'client_requirement' => ['nullable', 'string', 'max:2000'],
            'our_solution' => ['nullable', 'string', 'max:2000'],
            'execution' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $imagePath = $this->uploadImage($request->file('image'));

        Portfolio::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'category_label' => Portfolio::CATEGORIES[$validated['category']],
            'short_description' => $validated['short_description'],
            'industry' => $validated['industry'] ?? null,
            'client_requirement' => $validated['client_requirement'] ?? null,
            'our_solution' => $validated['our_solution'] ?? null,
            'execution' => $validated['execution'] ?? null,
            'image_path' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.portfolios.index')->with('success', 'Portfolio item added successfully!');
    }

    public function edit(Portfolio $portfolio)
    {
        $categories = Portfolio::CATEGORIES;
        return view('admin.portfolios.edit', compact('portfolio', 'categories'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:personalised-inputs,corporate-gifting,events-exhibitions,branding-marketing'],
            'short_description' => ['required', 'string', 'max:1000'],
            'industry' => ['nullable', 'string', 'max:255'],
            'client_requirement' => ['nullable', 'string', 'max:2000'],
            'our_solution' => ['nullable', 'string', 'max:2000'],
            'execution' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $imagePath = $portfolio->image_path;
        if ($request->hasFile('image')) {
            $this->deleteImageIfLocal($portfolio->image_path);
            $imagePath = $this->uploadImage($request->file('image'));
        }

        $portfolio->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'category_label' => Portfolio::CATEGORIES[$validated['category']],
            'short_description' => $validated['short_description'],
            'industry' => $validated['industry'] ?? null,
            'client_requirement' => $validated['client_requirement'] ?? null,
            'our_solution' => $validated['our_solution'] ?? null,
            'execution' => $validated['execution'] ?? null,
            'image_path' => $imagePath,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.portfolios.index')->with('success', 'Portfolio item updated successfully!');
    }

    public function destroy(Portfolio $portfolio)
    {
        $this->deleteImageIfLocal($portfolio->image_path);
        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')->with('success', 'Portfolio item deleted successfully!');
    }

    private function uploadImage($file): string
    {
        $dir = public_path('uploads/portfolios');
        File::ensureDirectoryExists($dir);

        $filename = time() . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/portfolios/' . $filename;
    }

    private function deleteImageIfLocal(?string $path): void
    {
        if (!$path || str_starts_with($path, 'uploads/portfolios/sample-')) {
            return;
        }
        $fullPath = public_path($path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
