@extends('admin.layout')

@section('title', 'Edit Solution')
@section('page-title', 'Edit Solution')

@section('content')
    <div class="page-head">
        <a href="{{ route('admin.solutions.index') }}" class="btn btn-outline">&larr; Back to Solutions</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('admin.solutions.update', $solution) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label for="title">Solution Name *</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $solution->title) }}" required />
                </div>

                <div class="form-group">
                    <label for="detail_heading">Detail Page Heading (Optional)</label>
                    <input type="text" id="detail_heading" name="detail_heading" value="{{ old('detail_heading', $solution->detail_heading) }}" />
                </div>

                <div class="form-group full">
                    <label for="short_description">Short Description *</label>
                    <textarea id="short_description" name="short_description" rows="2" required>{{ old('short_description', $solution->short_description) }}</textarea>
                </div>

                <div class="form-group full">
                    <label for="detail_content">Full Detail Content *</label>
                    <textarea id="detail_content" name="detail_content" rows="8" required>{{ old('detail_content', $solution->detail_content) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="image">Replace Image (Optional)</label>
                    <input type="file" id="image" name="image" accept="image/*" />
                    <div style="margin-top: 10px;">
                        <img src="{{ $solution->image_url }}" alt="{{ $solution->title }}" style="height: 90px; border-radius: 10px; border: 1px solid #e2e8f0;" />
                    </div>
                </div>

                <div class="form-group">
                    <label for="sort_order">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $solution->sort_order) }}" min="0" />
                </div>

                <div class="form-group full">
                    <label class="checkbox-row">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $solution->is_active) ? 'checked' : '' }} />
                        Active (Show in Header Dropdown, Categories Grid &amp; Detail Page)
                    </label>
                </div>
            </div>

            <div style="margin-top: 12px;">
                <button type="submit" class="btn btn-primary">Update Solution</button>
            </div>
        </form>
    </div>
@endsection
