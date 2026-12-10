@extends('admin.layout')

@section('title', 'Our Solutions')
@section('page-title', 'Solutions Management')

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
        .sol-cms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
            gap: 22px;
        }
        .sol-cms-card {
            background: #fff;
            border: 1.5px solid #e2e8f0;
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }
        .sol-cms-card:hover {
            transform: translateY(-4px);
            border-color: #ffc400;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
        }
        .sol-cms-media { position: relative; height: 200px; background: #f1f5f9; overflow: hidden; }
        .sol-cms-media img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .media-top-badges {
            position: absolute; top: 12px; left: 12px; right: 12px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .order-pill {
            background: rgba(15, 23, 42, 0.85); color: #fff;
            padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700;
        }
        .sol-cms-body { padding: 18px 20px 14px; flex: 1; display: flex; flex-direction: column; }
        .sol-cms-title { font-size: 17px; font-weight: 800; color: #0f172a; margin-bottom: 6px; }
        .sol-cms-desc { font-size: 13.5px; color: #64748b; line-height: 1.55; flex: 1; }
        .sol-cms-footer {
            padding: 14px 20px; border-top: 1px solid #f1f5f9; background: #fafbfc;
            display: flex; gap: 10px; align-items: center;
        }
        .sol-cms-footer .btn { flex: 1; justify-content: center; }
        .sol-cms-footer form { flex: 1; display: flex; }
        .sol-cms-footer form button { width: 100%; justify-content: center; }
    </style>

    <div class="mgmt-hero">
        <div>
            <h2>Custom <span>Solutions</span> ({{ $solutions->total() }})</h2>
            <p>Add a new solution here — it automatically appears in the Header dropdown, Product Categories grid, and opens its own Detail page.</p>
        </div>
        <a href="{{ route('admin.solutions.create') }}" class="btn btn-primary">+ Add New Solution</a>
    </div>

    @if($solutions->count())
        <div class="sol-cms-grid">
            @foreach($solutions as $solution)
                <article class="sol-cms-card">
                    <div class="sol-cms-media">
                        <img src="{{ $solution->image_url }}" alt="{{ $solution->title }}" />
                        <div class="media-top-badges">
                            <span class="order-pill">#{{ $solution->sort_order }}</span>
                            <span class="badge {{ $solution->is_active ? 'badge-green' : 'badge-gray' }}">
                                {{ $solution->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </div>
                    </div>

                    <div class="sol-cms-body">
                        <h3 class="sol-cms-title">{{ $solution->title }}</h3>
                        <p class="sol-cms-desc">{{ \Illuminate\Support\Str::limit($solution->short_description, 110) }}</p>
                        <div style="margin-top: 10px; display: flex; gap: 8px; flex-wrap: wrap;">
                            <span class="badge badge-yellow">{{ $solution->items_count }} Cards</span>
                            <span class="badge badge-gray">{{ $solution->media_count }} Videos/Media</span>
                        </div>
                    </div>

                    <div class="sol-cms-footer">
                        <a href="{{ route('admin.solutions.content', $solution) }}" class="btn btn-primary btn-sm">Cards &amp; Videos</a>
                        <a href="{{ route('admin.solutions.edit', $solution) }}" class="btn btn-outline btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.solutions.destroy', $solution) }}" onsubmit="return confirm('Delete this solution?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        @if($solutions->hasPages())
            <div style="margin-top: 24px;">{{ $solutions->links() }}</div>
        @endif
    @else
        <div class="card" style="text-align: center; padding: 48px 24px;">
            <h3 style="margin-bottom: 8px;">No Custom Solutions Added Yet</h3>
            <p style="color: #64748b; margin-bottom: 18px;">Click "+ Add New Solution" to add a new solution to your header dropdown, categories grid, and detail page.</p>
            <a href="{{ route('admin.solutions.create') }}" class="btn btn-primary">+ Add New Solution</a>
        </div>
    @endif
@endsection
