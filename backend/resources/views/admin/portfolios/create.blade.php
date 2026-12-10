@extends('admin.layout')

@section('title', 'Add Portfolio Image')
@section('page-title', 'Add Portfolio Image')

@section('content')
    <div class="page-head">
        <a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline">&larr; Back to Portfolio List</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('admin.portfolios.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="title">Project Title *</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="e.g. Executive Festive Gift Hamper" required />
                </div>

                <div class="form-group">
                    <label for="category">Category *</label>
                    <select id="category" name="category" required>
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" {{ old('category') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group full">
                    <label for="short_description">Short Description *</label>
                    <textarea id="short_description" name="short_description" rows="2" placeholder="Brief summary shown on the portfolio card..." required>{{ old('short_description') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="industry">Industry</label>
                    <input type="text" id="industry" name="industry" value="{{ old('industry') }}" placeholder="e.g. Pharmaceuticals & Healthcare" />
                </div>

                <div class="form-group">
                    <label for="sort_order">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" />
                </div>

                <div class="form-group">
                    <label for="client_requirement">Client Requirement</label>
                    <textarea id="client_requirement" name="client_requirement" rows="2" placeholder="What the client needed...">{{ old('client_requirement') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="our_solution">Our Solution</label>
                    <textarea id="our_solution" name="our_solution" rows="2" placeholder="How Ryze solved it...">{{ old('our_solution') }}</textarea>
                </div>

                <div class="form-group full">
                    <label for="execution">Execution</label>
                    <textarea id="execution" name="execution" rows="2" placeholder="Concept, production, quality checks & delivery...">{{ old('execution') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="image">Portfolio Image * (JPG, PNG, WEBP, max 5MB)</label>
                    <input type="file" id="image" name="image" accept="image/*" required />
                </div>

                <div class="form-group" style="justify-content: center;">
                    <label class="checkbox-row" style="margin-top: 22px;">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} />
                        Active (visible on website)
                    </label>
                </div>
            </div>

            <div style="margin-top: 12px;">
                <button type="submit" class="btn btn-primary">Save Portfolio Item</button>
            </div>
        </form>
    </div>
@endsection
