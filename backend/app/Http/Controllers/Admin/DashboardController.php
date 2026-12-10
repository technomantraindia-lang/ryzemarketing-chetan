<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Portfolio;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_portfolios' => Portfolio::count(),
            'active_portfolios' => Portfolio::where('is_active', true)->count(),
            'total_blogs' => Blog::count(),
            'published_blogs' => Blog::where('is_published', true)->count(),
        ];

        $recentPortfolios = Portfolio::latest()->take(5)->get();
        $recentBlogs = Blog::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentPortfolios', 'recentBlogs'));
    }
}
