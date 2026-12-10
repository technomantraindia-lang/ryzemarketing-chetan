@extends('admin.layout')

@section('title', 'Add New Solution')
@section('page-title', 'Add New Solution')

@section('content')
    <div class="page-head">
        <a href="{{ route('admin.solutions.index') }}" class="btn btn-outline">&larr; Back to Solutions</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('admin.solutions.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="title">Solution Name * (e.g. Festive Hampers, Packaging Design)</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Enter solution title..." required />
                </div>

                <div class="form-group">
                    <label for="detail_heading">Detail Page Heading (Optional)</label>
                    <input type="text" id="detail_heading" name="detail_heading" value="{{ old('detail_heading') }}" placeholder="e.g. Customised Packaging Solutions for Your Brand" />
                </div>

                <div class="form-group full">
                    <label for="short_description">Short Description * (shown on Categories Grid card)</label>
                    <textarea id="short_description" name="short_description" rows="2" placeholder="1-2 sentence summary..." required>{{ old('short_description') }}</textarea>
                </div>

                <div class="form-group full">
                    <label for="detail_content">Full Detail Content * (shown when user opens this Solution's Detail Page)</label>
                    <textarea id="detail_content" name="detail_content" rows="8" placeholder="Write complete details about this solution, process, benefits, and deliverables..." required>{{ old('detail_content') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="image">Solution Image * (JPG, PNG, WEBP, max 5MB)</label>
                    <input type="file" id="image" name="image" accept="image/*" required />
                </div>

                <div class="form-group">
                    <label for="sort_order">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" />
                </div>

                <div class="form-group full">
                    <label class="checkbox-row">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} />
                        Active (Show in Header Dropdown, Categories Grid &amp; Detail Page)
                    </label>
                </div>
            </div>

            <div style="margin-top: 12px;">
                <button type="submit" class="btn btn-primary">Save &amp; Publish Solution</button>
            </div>
        </form>
    </div>
@endsection
