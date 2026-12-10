@extends('admin.layout')

@section('title', 'Manage Solution Cards & Videos')
@section('page-title', $solution->title . ' — Cards & Videos')

@section('content')
    <style>
        .split-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; align-items: start; }
        .sub-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 16px; margin-top: 18px; }
        .sub-card {
            background: #fcfcfd; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden;
            display: flex; flex-direction: column;
        }
        .sub-card img, .sub-card video { width: 100%; height: 145px; object-fit: cover; display: block; background: #0f172a; }
        .sub-card-body { padding: 12px 14px; flex: 1; }
        .sub-card-body h4 { font-size: 14.5px; font-weight: 700; margin-bottom: 4px; }
        .sub-card-body p { font-size: 12.5px; color: #64748b; line-height: 1.45; }
        .sub-card-foot { padding: 10px 14px; border-top: 1px solid #f1f5f9; }
        @media (max-width: 1050px) { .split-grid { grid-template-columns: 1fr; } }
    </style>

    <div class="page-head">
        <a href="{{ route('admin.solutions.index') }}" class="btn btn-outline">&larr; Back to Solutions</a>
        <span class="badge badge-yellow">Editing: {{ $solution->title }}</span>
    </div>

    <div class="split-grid">
        <!-- Left: WHAT WE CREATE Cards -->
        <div class="card">
            <h2 style="font-size: 18px; font-weight: 800; margin-bottom: 4px;">1. "What We Create" Cards</h2>
            <p style="font-size: 13px; color: #64748b; margin-bottom: 18px;">Add sub-category cards (e.g. Pop-up &amp; 3D Gimmicks, Sound &amp; Light Gimmicks) with image &amp; description.</p>

            <form method="POST" action="{{ route('admin.solutions.items.store', $solution) }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="item_title">Card Title *</label>
                    <input type="text" id="item_title" name="title" placeholder="e.g. Pop-up & 3D Gimmicks" required />
                </div>
                <div class="form-group">
                    <label for="item_desc">Description *</label>
                    <textarea id="item_desc" name="description" rows="2" placeholder="Short description shown on the card..." required></textarea>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="item_image">Card Image *</label>
                        <input type="file" id="item_image" name="image" accept="image/*" required />
                    </div>
                    <div class="form-group">
                        <label for="item_order">Sort Order</label>
                        <input type="number" id="item_order" name="sort_order" value="0" min="0" />
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">+ Add Card</button>
            </form>

            <div class="sub-grid">
                @forelse($solution->items as $item)
                    <div class="sub-card">
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" />
                        <div class="sub-card-body">
                            <h4>{{ $item->title }}</h4>
                            <p>{{ \Illuminate\Support\Str::limit($item->description, 80) }}</p>
                        </div>
                        <div class="sub-card-foot">
                            <form method="POST" action="{{ route('admin.solutions.items.destroy', [$solution, $item]) }}" onsubmit="return confirm('Remove this card?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" style="width: 100%; justify-content: center;">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p style="color: #64748b; font-size: 13px; grid-column: 1 / -1;">No cards added yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Right: Ideas that move (Videos & Gallery) -->
        <div class="card">
            <h2 style="font-size: 18px; font-weight: 800; margin-bottom: 4px;">2. "Ideas That Move" Videos &amp; Gallery</h2>
            <p style="font-size: 13px; color: #64748b; margin-bottom: 18px;">Upload MP4 videos or showcase images for the gallery section.</p>

            <form method="POST" action="{{ route('admin.solutions.media.store', $solution) }}" enctype="multipart/form-data">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label for="media_type">Media Type *</label>
                        <select id="media_type" name="media_type" required>
                            <option value="video">Video (MP4 / WebM)</option>
                            <option value="image">Image (JPG / PNG / WEBP)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="media_title">Caption / Title (Optional)</label>
                        <input type="text" id="media_title" name="title" placeholder="e.g. 3D Gimmick Demo" />
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="media_file">Upload Video or Image * (Max 50MB)</label>
                        <input type="file" id="media_file" name="media_file" accept="video/*,image/*" required />
                    </div>
                    <div class="form-group">
                        <label for="media_order">Sort Order</label>
                        <input type="number" id="media_order" name="sort_order" value="0" min="0" />
                    </div>
                </div>
                <button type="submit" class="btn btn-dark">+ Upload Video / Image</button>
            </form>

            <div class="sub-grid">
                @forelse($solution->media as $m)
                    <div class="sub-card">
                        @if($m->media_type === 'video')
                            <video src="{{ $m->media_url }}" controls muted playsinline></video>
                        @else
                            <img src="{{ $m->media_url }}" alt="{{ $m->title ?? 'Gallery item' }}" />
                        @endif
                        <div class="sub-card-body">
                            <h4>{{ $m->title ?: ucfirst($m->media_type) }}</h4>
                            <span class="badge badge-yellow" style="margin-top: 4px;">{{ strtoupper($m->media_type) }}</span>
                        </div>
                        <div class="sub-card-foot">
                            <form method="POST" action="{{ route('admin.solutions.media.destroy', [$solution, $m]) }}" onsubmit="return confirm('Remove this media item?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" style="width: 100%; justify-content: center;">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p style="color: #64748b; font-size: 13px; grid-column: 1 / -1;">No videos or images uploaded yet.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
