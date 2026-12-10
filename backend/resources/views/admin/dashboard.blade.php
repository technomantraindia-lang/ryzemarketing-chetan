@extends('admin.layout')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
    <style>
        .dash-hero {
            background: linear-gradient(125deg, #0f172a 0%, #1e293b 100%);
            color: #fff;
            border-radius: 20px;
            padding: 26px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 24px;
            border-bottom: 4px solid #ffc400;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.14);
        }
        .dash-hero h2 { font-size: 22px; font-weight: 800; margin-bottom: 4px; }
        .dash-hero h2 span { color: #ffc400; }
        .dash-hero p { color: #cbd5e1; font-size: 14px; }
        .dash-hero-actions { display: flex; gap: 12px; flex-wrap: wrap; }
        .dash-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            align-items: stretch;
        }
        .dash-panel {
            background: #fff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 18px;
            padding: 22px 24px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
            display: flex;
            flex-direction: column;
        }
        .dash-panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 16px;
            margin-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }
        .dash-panel-title { font-size: 17px; font-weight: 800; color: #0f172a; }
        .dash-panel-sub { font-size: 12.5px; color: #64748b; margin-top: 2px; }
        .item-list { display: flex; flex-direction: column; gap: 12px; flex: 1; }
        .item-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 12px 14px;
            border-radius: 14px;
            border: 1px solid #f1f5f9;
            background: #fcfcfd;
            transition: all 0.2s ease;
        }
        .item-row:hover {
            background: #fffdf5;
            border-color: rgba(255, 196, 0, 0.55);
            transform: translateX(2px);
        }
        .item-left { display: flex; align-items: center; gap: 14px; min-width: 0; flex: 1; }
        .item-thumb {
            width: 64px;
            height: 48px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid #e2e8f0;
            flex-shrink: 0;
            background: #f1f5f9;
        }
        .item-thumb-placeholder {
            width: 64px;
            height: 48px;
            border-radius: 10px;
            background: #fef3c7;
            color: #92400e;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 11px;
            flex-shrink: 0;
        }
        .item-info { min-width: 0; flex: 1; }
        .item-title {
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .item-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 5px;
            flex-wrap: wrap;
        }
        .item-date { font-size: 12px; color: #64748b; font-weight: 500; }
        .item-right { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
        @media (max-width: 1050px) {
            .dash-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div class="dash-hero">
        <div>
            <h2>Welcome back, <span>Ryze Admin</span></h2>
            <p>Manage your website portfolio showcase and publish new blog articles directly from here.</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div>
                <div class="stat-label">Total Portfolio Items</div>
                <div class="stat-value">{{ $stats['total_portfolios'] }}</div>
            </div>
            <div class="stat-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-label">Active Portfolios</div>
                <div class="stat-value">{{ $stats['active_portfolios'] }}</div>
            </div>
            <div class="stat-icon" style="background: rgba(34, 197, 94, 0.14); color: #15803d;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-label">Total Blog Posts</div>
                <div class="stat-value">{{ $stats['total_blogs'] }}</div>
            </div>
            <div class="stat-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/></svg>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-label">Published Blogs</div>
                <div class="stat-value">{{ $stats['published_blogs'] }}</div>
            </div>
            <div class="stat-icon" style="background: rgba(59, 130, 246, 0.14); color: #1d4ed8;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            </div>
        </div>
    </div>

    <div class="dash-grid">
        <div class="dash-panel">
            <div class="dash-panel-head">
                <div>
                    <div class="dash-panel-title">Recent Portfolio Items</div>
                    <div class="dash-panel-sub">Latest projects displayed on your portfolio page</div>
                </div>
                <a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline btn-sm">View All</a>
            </div>
            <div class="item-list">
                @forelse($recentPortfolios as $item)
                    <div class="item-row">
                        <div class="item-left">
                            <img class="item-thumb" src="{{ $item->image_url }}" alt="{{ $item->title }}" />
                            <div class="item-info">
                                <div class="item-title">{{ $item->title }}</div>
                                <div class="item-meta">
                                    <span class="badge badge-yellow">{{ $item->category_label }}</span>
                                    <span class="badge {{ $item->is_active ? 'badge-green' : 'badge-gray' }}">{{ $item->is_active ? 'Active' : 'Hidden' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="item-right">
                            <a href="{{ route('admin.portfolios.edit', $item) }}" class="btn btn-outline btn-sm">Edit</a>
                        </div>
                    </div>
                @empty
                    <p style="color: #64748b; padding: 20px 0;">No portfolio items yet.</p>
                @endforelse
            </div>
        </div>

        <div class="dash-panel">
            <div class="dash-panel-head">
                <div>
                    <div class="dash-panel-title">Recent Blog Posts</div>
                    <div class="dash-panel-sub">Latest articles and updates</div>
                </div>
                <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline btn-sm">View All</a>
            </div>
            <div class="item-list">
                @forelse($recentBlogs as $blog)
                    <div class="item-row">
                        <div class="item-left">
                            @if($blog->image_url)
                                <img class="item-thumb" src="{{ $blog->image_url }}" alt="{{ $blog->title }}" />
                            @else
                                <div class="item-thumb-placeholder">BLOG</div>
                            @endif
                            <div class="item-info">
                                <div class="item-title">{{ $blog->title }}</div>
                                <div class="item-meta">
                                    <span class="badge badge-yellow">{{ $blog->category }}</span>
                                    <span class="badge {{ $blog->is_published ? 'badge-green' : 'badge-gray' }}">{{ $blog->is_published ? 'Published' : 'Draft' }}</span>
                                    @if($blog->published_at)
                                        <span class="item-date">{{ $blog->published_at->format('M d, Y') }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="item-right">
                            <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-outline btn-sm">Edit</a>
                        </div>
                    </div>
                @empty
                    <p style="color: #64748b; padding: 20px 0;">No blog posts yet.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
