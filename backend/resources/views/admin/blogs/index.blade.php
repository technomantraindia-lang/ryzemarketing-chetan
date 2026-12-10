@extends('admin.layout')

@section('title', 'Blog Posts')
@section('page-title', 'Blog Management')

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
        .blog-cms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(330px, 1fr));
            gap: 22px;
        }
        .blog-cms-card {
            background: #fff;
            border: 1.5px solid #e2e8f0;
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }
        .blog-cms-card:hover {
            transform: translateY(-4px);
            border-color: #ffc400;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
        }
        .blog-cms-media {
            position: relative;
            height: 195px;
            background: #f1f5f9;
            overflow: hidden;
        }
        .blog-cms-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease;
        }
        .blog-cms-card:hover .blog-cms-media img { transform: scale(1.05); }
        .blog-cms-placeholder {
            height: 100%;
            display: grid;
            place-items: center;
            color: #94a3b8;
            font-weight: 700;
            font-size: 14px;
        }
        .blog-media-badges {
            position: absolute;
            top: 12px;
            left: 12px;
            right: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .blog-cat-pill {
            background: rgba(15, 23, 42, 0.88);
            color: #ffc400;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }
        .blog-cms-body {
            padding: 18px 20px 14px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .blog-cms-meta {
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .blog-cms-title {
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
            line-height: 1.35;
        }
        .blog-cms-excerpt {
            font-size: 13.5px;
            color: #64748b;
            line-height: 1.55;
            flex: 1;
        }
        .blog-cms-footer {
            padding: 14px 20px;
            border-top: 1px solid #f1f5f9;
            background: #fafbfc;
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .blog-cms-footer .btn { flex: 1; justify-content: center; }
        .blog-cms-footer form { flex: 1; display: flex; }
        .blog-cms-footer form button { width: 100%; justify-content: center; }
    </style>

    <div class="mgmt-hero">
        <div>
            <h2>Blog <span>Articles</span> ({{ $blogs->total() }})</h2>
            <p>Create, edit, publish, or manage blog articles for the Ryze Marketing website.</p>
        </div>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">+ Add New Blog</a>
    </div>

    @if($blogs->count())
        <div class="blog-cms-grid">
            @foreach($blogs as $blog)
                <article class="blog-cms-card">
                    <div class="blog-cms-media">
                        @if($blog->image_url)
                            <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" />
                        @else
                            <div class="blog-cms-placeholder">No Featured Image</div>
                        @endif
                        <div class="blog-media-badges">
                            <span class="blog-cat-pill">{{ $blog->category }}</span>
                            <span class="badge {{ $blog->is_published ? 'badge-green' : 'badge-gray' }}">
                                {{ $blog->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </div>
                    </div>

                    <div class="blog-cms-body">
                        <div class="blog-cms-meta">
                            By {{ $blog->author }} &bull; {{ $blog->published_at ? $blog->published_at->format('M d, Y') : 'Draft' }}
                        </div>
                        <h3 class="blog-cms-title">{{ $blog->title }}</h3>
                        <p class="blog-cms-excerpt">{{ \Illuminate\Support\Str::limit($blog->excerpt, 115) }}</p>
                    </div>

                    <div class="blog-cms-footer">
                        @if($blog->is_published)
                            <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="btn btn-outline btn-sm">View</a>
                        @endif
                        <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-outline btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}" onsubmit="return confirm('Delete this blog post?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        @if($blogs->hasPages())
            <div style="margin-top: 24px;">{{ $blogs->links() }}</div>
        @endif
    @else
        <div class="card" style="text-align: center; padding: 48px 24px;">
            <h3 style="margin-bottom: 8px;">No Blog Posts Yet</h3>
            <p style="color: #64748b; margin-bottom: 18px;">Click the button below to write your first blog article.</p>
            <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">+ Add New Blog</a>
        </div>
    @endif
@endsection
