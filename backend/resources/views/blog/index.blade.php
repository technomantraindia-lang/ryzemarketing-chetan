<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Our Blog | Ryze Marketing</title>
    <link rel="icon" type="image/png" href="/uploads/ryze-logo.png?v=ryze" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', system-ui, sans-serif; color: #0f172a; background: #fffdf8; line-height: 1.6; }
        .container { width: min(1200px, 92%); margin: 0 auto; }
        .site-header {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 30;
        }
        .nav-wrap { display: flex; align-items: center; justify-content: space-between; padding: 14px 0; gap: 20px; }
        .brand img { height: 42px; }
        .nav-links { display: flex; align-items: center; gap: 22px; flex-wrap: wrap; }
        .nav-links a { text-decoration: none; color: #1e293b; font-weight: 600; font-size: 14.5px; }
        .nav-links a.active, .nav-links a:hover { color: #d97706; }
        .nav-cta {
            background: #ffc400;
            color: #0f172a;
            padding: 10px 18px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
        }
        .hero {
            background: linear-gradient(125deg, #0f172a 0%, #1e293b 100%);
            color: #fff;
            padding: 64px 0 56px;
        }
        .hero h1 { font-size: clamp(32px, 5vw, 48px); font-weight: 800; }
        .hero h1 span { color: #ffc400; }
        .hero p { color: #cbd5e1; margin-top: 10px; font-size: 17px; max-width: 620px; }
        .hero-bar { width: 68px; height: 4px; background: #ffc400; border-radius: 99px; margin-top: 20px; }
        .filter-bar { display: flex; gap: 10px; flex-wrap: wrap; margin: 36px 0 28px; }
        .filter-pill {
            padding: 8px 18px;
            border-radius: 999px;
            border: 1.5px solid #e2e8f0;
            background: #fff;
            color: #334155;
            font-weight: 600;
            font-size: 13.5px;
            text-decoration: none;
        }
        .filter-pill.active, .filter-pill:hover { background: #ffc400; border-color: #ffc400; color: #0f172a; }
        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(330px, 1fr));
            gap: 26px;
            padding-bottom: 64px;
        }
        .blog-card {
            background: #fff;
            border: 1.5px solid #e2e8f0;
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }
        .blog-card:hover {
            transform: translateY(-5px);
            border-color: #ffc400;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
        }
        .blog-thumb { height: 215px; background: #f1f5f9; overflow: hidden; }
        .blog-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .blog-body { padding: 22px; display: flex; flex-direction: column; flex: 1; }
        .blog-meta { display: flex; justify-content: space-between; font-size: 12.5px; color: #64748b; margin-bottom: 10px; font-weight: 600; }
        .blog-tag { background: #fef3c7; color: #92400e; padding: 3px 10px; border-radius: 999px; }
        .blog-title { font-size: 20px; font-weight: 700; color: #0f172a; margin-bottom: 10px; line-height: 1.3; }
        .blog-excerpt { color: #475569; font-size: 14.5px; flex: 1; margin-bottom: 18px; }
        .blog-link { color: #0f172a; font-weight: 700; text-decoration: none; font-size: 14px; display: inline-flex; align-items: center; gap: 6px; }
        .blog-link:hover { color: #d97706; }
        .site-footer { background: #0f172a; color: #cbd5e1; padding: 28px 0; text-align: center; font-size: 14px; }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="{{ route('blog.index') }}">
                <img src="{{ asset('uploads/ryze-logo.png') }}" alt="Ryze Marketing" />
            </a>
            <nav class="nav-links">
                <a href="{{ route('blog.index') }}" class="active">Blog</a>
                <a href="{{ route('admin.login') }}">Admin Panel</a>
                <a class="nav-cta" href="{{ route('admin.blogs.create') }}">+ Write Blog</a>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <h1>Insights &amp; <span>Blog</span></h1>
            <p>Ideas, trends, and practical guides on corporate gifting, pharma gimmicks, exhibitions, and brand engagement.</p>
            <div class="hero-bar"></div>
        </div>
    </section>

    <main class="container">
        <div class="filter-bar">
            <a href="{{ route('blog.index') }}" class="filter-pill {{ !$category ? 'active' : '' }}">All Articles</a>
            @foreach($categories as $cat)
                <a href="{{ route('blog.index', ['category' => $cat]) }}" class="filter-pill {{ $category === $cat ? 'active' : '' }}">{{ $cat }}</a>
            @endforeach
        </div>

        <div class="blog-grid">
            @forelse($blogs as $blog)
                <article class="blog-card">
                    <div class="blog-thumb">
                        @if($blog->image_url)
                            <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" />
                        @endif
                    </div>
                    <div class="blog-body">
                        <div class="blog-meta">
                            <span class="blog-tag">{{ $blog->category }}</span>
                            <span>{{ $blog->published_at?->format('M d, Y') }}</span>
                        </div>
                        <h2 class="blog-title">{{ $blog->title }}</h2>
                        <p class="blog-excerpt">{{ $blog->excerpt }}</p>
                        <a href="{{ route('blog.show', $blog->slug) }}" class="blog-link">Read Full Article &rarr;</a>
                    </div>
                </article>
            @empty
                <p style="padding: 40px 0; color: #64748b;">No blog posts published yet.</p>
            @endforelse
        </div>

        @if($blogs->hasPages())
            <div style="padding-bottom: 50px;">{{ $blogs->links() }}</div>
        @endif
    </main>

    <footer class="site-footer">
        <div class="container">&copy; {{ date('Y') }} Ryze Marketing. All rights reserved.</div>
    </footer>
</body>
</html>
