<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $blog->title }} | Ryze Marketing Blog</title>
    <link rel="icon" type="image/png" href="/uploads/ryze-logo.png?v=ryze" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', system-ui, sans-serif; color: #0f172a; background: #fffdf8; line-height: 1.7; }
        .container { width: min(920px, 92%); margin: 0 auto; }
        .site-header { background: #fff; border-bottom: 1px solid #e2e8f0; padding: 14px 0; }
        .nav-wrap { width: min(1200px, 92%); margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .brand img { height: 40px; }
        .back-link { text-decoration: none; color: #0f172a; font-weight: 600; font-size: 14px; }
        .article-wrap { padding: 48px 0 70px; }
        .tag { display: inline-block; background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 999px; font-size: 12.5px; font-weight: 700; }
        h1 { font-size: clamp(28px, 4.5vw, 42px); font-weight: 800; line-height: 1.2; margin: 14px 0 12px; }
        .meta { color: #64748b; font-size: 14px; margin-bottom: 28px; }
        .featured-img { width: 100%; max-height: 440px; object-fit: cover; border-radius: 18px; margin-bottom: 30px; }
        .article-content { font-size: 17px; color: #334155; white-space: pre-line; }
        .related { border-top: 1px solid #e2e8f0; padding-top: 40px; margin-top: 50px; }
        .related h2 { font-size: 22px; margin-bottom: 18px; }
        .related-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; }
        .related-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px; text-decoration: none; color: inherit; }
        .related-card h3 { font-size: 16px; margin-top: 6px; }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="nav-wrap">
            <a class="brand" href="{{ route('blog.index') }}">
                <img src="{{ asset('uploads/ryze-logo.png') }}" alt="Ryze Marketing" />
            </a>
            <a class="back-link" href="{{ route('blog.index') }}">&larr; Back to All Blogs</a>
        </div>
    </header>

    <main class="container article-wrap">
        <span class="tag">{{ $blog->category }}</span>
        <h1>{{ $blog->title }}</h1>
        <div class="meta">By <strong>{{ $blog->author }}</strong> &bull; {{ $blog->published_at?->format('F d, Y') }}</div>

        @if($blog->image_url)
            <img class="featured-img" src="{{ $blog->image_url }}" alt="{{ $blog->title }}" />
        @endif

        <div class="article-content">{{ $blog->content }}</div>

        @if($relatedBlogs->count())
            <section class="related">
                <h2>More from Ryze Marketing</h2>
                <div class="related-grid">
                    @foreach($relatedBlogs as $rel)
                        <a href="{{ route('blog.show', $rel->slug) }}" class="related-card">
                            <span class="tag">{{ $rel->category }}</span>
                            <h3>{{ $rel->title }}</h3>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
</body>
</html>
