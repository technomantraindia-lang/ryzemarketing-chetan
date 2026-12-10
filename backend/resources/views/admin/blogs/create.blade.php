@extends('admin.layout')

@section('title', 'Add New Blog')
@section('page-title', 'Write New Blog Post')

@section('content')
    <div class="page-head">
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline">&larr; Back to Blog List</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('admin.blogs.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                <div class="form-group full">
                    <label for="title">Blog Title *</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Enter an engaging blog headline..." required />
                </div>

                <div class="form-group">
                    <label for="category">Category *</label>
                    <select id="category" name="category" required>
                        @foreach(['Corporate Gifting', 'Gimmicks', 'Events & Exhibitions', 'Branding & Marketing', 'Industry Insights'] as $cat)
                            <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="author">Author Name</label>
                    <input type="text" id="author" name="author" value="{{ old('author', 'Ryze Marketing') }}" />
                </div>

                <div class="form-group full">
                    <label for="excerpt">Short Excerpt *</label>
                    <textarea id="excerpt" name="excerpt" rows="2" placeholder="1-2 sentence summary shown on the blog listing card..." required>{{ old('excerpt') }}</textarea>
                </div>

                <div class="form-group full">
                    <label for="content">Full Blog Content *</label>
                    <textarea id="content" name="content" rows="9" placeholder="Write the full article here..." required>{{ old('content') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="image">Featured Image (Optional, max 5MB)</label>
                    <input type="file" id="image" name="image" accept="image/*" />
                </div>

                <div class="form-group" style="justify-content: center;">
                    <label class="checkbox-row" style="margin-top: 22px;">
                        <input type="checkbox" name="is_published" value="1" {{ old('is_published', true) ? 'checked' : '' }} />
                        Publish immediately on website
                    </label>
                </div>
            </div>

            <div style="margin-top: 12px;">
                <button type="submit" class="btn btn-primary">Publish Blog Post</button>
            </div>
        </form>
    </div>
@endsection
