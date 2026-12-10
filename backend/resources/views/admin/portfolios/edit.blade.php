@extends('admin.layout')

@section('title', 'Edit Portfolio Item')
@section('page-title', 'Edit Portfolio Item')

@section('content')
    <div class="page-head">
        <a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline">&larr; Back to Portfolio List</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('admin.portfolios.update', $portfolio) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label for="title">Project Title *</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $portfolio->title) }}" required />
                </div>

                <div class="form-group">
                    <label for="category">Category *</label>
                    <select id="category" name="category" required>
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" {{ old('category', $portfolio->category) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group full">
                    <label for="short_description">Short Description *</label>
                    <textarea id="short_description" name="short_description" rows="2" required>{{ old('short_description', $portfolio->short_description) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="industry">Industry</label>
                    <input type="text" id="industry" name="industry" value="{{ old('industry', $portfolio->industry) }}" />
                </div>

                <div class="form-group">
                    <label for="sort_order">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $portfolio->sort_order) }}" min="0" />
                </div>

                <div class="form-group">
                    <label for="client_requirement">Client Requirement</label>
                    <textarea id="client_requirement" name="client_requirement" rows="2">{{ old('client_requirement', $portfolio->client_requirement) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="our_solution">Our Solution</label>
                    <textarea id="our_solution" name="our_solution" rows="2">{{ old('our_solution', $portfolio->our_solution) }}</textarea>
                </div>

                <div class="form-group full">
                    <label for="execution">Execution</label>
                    <textarea id="execution" name="execution" rows="2">{{ old('execution', $portfolio->execution) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="image">Replace Image (Optional)</label>
                    <input type="file" id="image" name="image" accept="image/*" />
                    <div style="margin-top: 10px;">
                        <img src="{{ $portfolio->image_url }}" alt="{{ $portfolio->title }}" style="height: 90px; border-radius: 10px; border: 1px solid #e2e8f0;" />
                    </div>
                </div>

                <div class="form-group" style="justify-content: center;">
                    <label class="checkbox-row">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $portfolio->is_active) ? 'checked' : '' }} />
                        Active (visible on website)
                    </label>
                </div>
            </div>

            <div style="margin-top: 12px;">
                <button type="submit" class="btn btn-primary">Update Portfolio Item</button>
            </div>
        </form>
    </div>
@endsection
