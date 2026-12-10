@extends('admin.layout')

@section('title', 'Edit Blog')
@section('page-title', 'Edit Blog Post')

@section('content')
    <div class="page-head">
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline">&larr; Back to Blog List</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('admin.blogs.update', $blog) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group full">
                    <label for="title">Blog Title *</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $blog->title) }}" required />
                </div>

                <div class="form-group">
                    <label for="category">Category *</label>
                    <select id="category" name="category" required>
                        @foreach(['Corporate Gifting', 'Gimmicks', 'Events & Exhibitions', 'Branding & Marketing', 'Industry Insights'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $blog->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="author">Author Name</label>
                    <input type="text" id="author" name="author" value="{{ old('author', $blog->author) }}" />
                </div>

                <div class="form-group full">
                    <label for="excerpt">Short Excerpt *</label>
                    <textarea id="excerpt" name="excerpt" rows="2" required>{{ old('excerpt', $blog->excerpt) }}</textarea>
                </div>

                <div class="form-group full">
                    <label for="content">Full Blog Content *</label>
                    <textarea id="content" name="content" rows="9" required>{{ old('content', $blog->content) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="image">Replace Featured Image (Optional)</label>
                    <input type="file" id="image" name="image" accept="image/*" />
                    @if($blog->image_url)
                        <div style="margin-top: 10px;">
                            <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" style="height: 90px; border-radius: 10px; border: 1px solid #e2e8f0;" />
                        </div>
                    @endif
                </div>

                <div class="form-group" style="justify-content: center;">
                    <label class="checkbox-row">
                        <input type="checkbox" name="is_published" value="1" {{ old('is_published', $blog->is_published) ? 'checked' : '' }} />
                        Published (visible on website)
                    </label>
                </div>
            </div>

            <div style="margin-top: 12px;">
                <button type="submit" class="btn btn-primary">Update Blog Post</button>
            </div>
        </form>
    </div>
@endsection
