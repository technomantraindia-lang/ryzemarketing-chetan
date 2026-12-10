@extends('admin.layout')

@section('title', 'Portfolio Images')
@section('page-title', 'Portfolio Management')

@section('content')
    <style>
        .mgmt-hero {
            background: linear-gradient(125deg, #0f172a 0%, #1e293b 100%);
            color: #fff;
            border-radius: 20px;
            padding: 24px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 26px;
            border-bottom: 4px solid #ffc400;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.12);
        }
        .mgmt-hero h2 { font-size: 21px; font-weight: 800; margin-bottom: 4px; }
        .mgmt-hero h2 span { color: #ffc400; }
        .mgmt-hero p { color: #cbd5e1; font-size: 13.5px; }
        .portfolio-cms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
            gap: 22px;
        }
        .portfolio-cms-card {
            background: #fff;
            border: 1.5px solid #e2e8f0;
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }
        .portfolio-cms-card:hover {
            transform: translateY(-4px);
            border-color: #ffc400;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
        }
        .portfolio-cms-media {
            position: relative;
            height: 200px;
            background: #f1f5f9;
            overflow: hidden;
        }
        .portfolio-cms-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease;
        }
        .portfolio-cms-card:hover .portfolio-cms-media img {
            transform: scale(1.05);
        }
        .media-top-badges {
            position: absolute;
            top: 12px;
            left: 12px;
            right: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }
        .order-pill {
            background: rgba(15, 23, 42, 0.85);
            color: #fff;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            backdrop-filter: blur(4px);
        }
        .cat-overlay-pill {
            position: absolute;
            bottom: 12px;
            left: 12px;
            background: rgba(15, 23, 42, 0.88);
            color: #ffc400;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }
        .portfolio-cms-body {
            padding: 18px 20px 14px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .portfolio-cms-title {
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 6px;
            line-height: 1.3;
        }
        .portfolio-cms-desc {
            font-size: 13.5px;
            color: #64748b;
            line-height: 1.55;
            flex: 1;
        }
        .portfolio-cms-industry {
            margin-top: 10px;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
        }
        .portfolio-cms-footer {
            padding: 14px 20px;
            border-top: 1px solid #f1f5f9;
            background: #fafbfc;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .portfolio-cms-footer .btn { flex: 1; justify-content: center; }
        .portfolio-cms-footer form { flex: 1; display: flex; }
        .portfolio-cms-footer form button { width: 100%; justify-content: center; }
    </style>

    <div class="mgmt-hero">
        <div>
            <h2>Portfolio <span>Gallery</span> ({{ $portfolios->total() }})</h2>
            <p>Upload, organise, and manage portfolio images &amp; case studies displayed on your website.</p>
        </div>
        <a href="{{ route('admin.portfolios.create') }}" class="btn btn-primary">+ Add Portfolio Image</a>
    </div>

    @if($portfolios->count())
        <div class="portfolio-cms-grid">
            @foreach($portfolios as $portfolio)
                <article class="portfolio-cms-card">
                    <div class="portfolio-cms-media">
                        <img src="{{ $portfolio->image_url }}" alt="{{ $portfolio->title }}" />
                        <div class="media-top-badges">
                            <span class="order-pill">#{{ $portfolio->sort_order }}</span>
                            <span class="badge {{ $portfolio->is_active ? 'badge-green' : 'badge-gray' }}">
                                {{ $portfolio->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </div>
                        <span class="cat-overlay-pill">{{ $portfolio->category_label }}</span>
                    </div>

                    <div class="portfolio-cms-body">
                        <h3 class="portfolio-cms-title">{{ $portfolio->title }}</h3>
                        <p class="portfolio-cms-desc">{{ \Illuminate\Support\Str::limit($portfolio->short_description, 105) }}</p>
                        @if($portfolio->industry)
                            <div class="portfolio-cms-industry">Industry: {{ $portfolio->industry }}</div>
                        @endif
                    </div>

                    <div class="portfolio-cms-footer">
                        <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="btn btn-outline btn-sm">Edit Details</a>
                        <form method="POST" action="{{ route('admin.portfolios.destroy', $portfolio) }}" onsubmit="return confirm('Delete this portfolio item?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        @if($portfolios->hasPages())
            <div style="margin-top: 24px;">{{ $portfolios->links() }}</div>
        @endif
    @else
        <div class="card" style="text-align: center; padding: 48px 24px;">
            <h3 style="margin-bottom: 8px;">No Portfolio Items Yet</h3>
            <p style="color: #64748b; margin-bottom: 18px;">Click the button below to upload your first portfolio image.</p>
            <a href="{{ route('admin.portfolios.create') }}" class="btn btn-primary">+ Add Portfolio Image</a>
        </div>
    @endif
@endsection
