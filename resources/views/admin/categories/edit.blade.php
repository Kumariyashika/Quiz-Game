@extends('layouts.admin')

@section('title', 'Edit Category - QuizVibe Admin')
@section('page-title', 'Edit Category')

@section('admin-content')
<div style="margin-bottom: 2rem;">
    <a href="{{ route('admin.categories.index') }}" class="secondary-btn" style="text-decoration: none;" onclick="if(window.QuizSound) window.QuizSound.playClick();">
        &larr; Back to Categories
    </a>
</div>

<div class="admin-card glass-panel" style="max-width: 600px; margin: 0 auto;">
    <h2 class="form-title" style="font-size: 1.5rem; margin-bottom: 0.5rem;">Edit Category: {{ $category->name }}</h2>
    <p class="form-subtitle" style="margin-bottom: 2rem;">Modify details for this quiz category.</p>

    <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" onsubmit="if(window.QuizSound) window.QuizSound.playClick();">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div class="form-group">
            <label for="name" class="form-label">Category Name</label>
            <input id="name" type="text" name="name" class="form-input" placeholder="e.g. Science Fiction, Sports..." value="{{ old('name', $category->name) }}" required>
            @error('name')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <!-- Icon select -->
        <div class="form-group">
            <label for="icon" class="form-label">Display Icon</label>
            <select id="icon" name="icon" class="form-input" required style="cursor: pointer; background: rgba(0,0,0,0.3);">
                <option value="code" {{ old('icon', $category->icon) == 'code' ? 'selected' : '' }}>Code (Terminal)</option>
                <option value="planet" {{ old('icon', $category->icon) == 'planet' ? 'selected' : '' }}>Planet (Space/Physics)</option>
                <option value="monument" {{ old('icon', $category->icon) == 'monument' ? 'selected' : '' }}>Monument (History/Geography)</option>
                <option value="popcorn" {{ old('icon', $category->icon) == 'popcorn' ? 'selected' : '' }}>Popcorn (Cinema/Media)</option>
                <option value="bulb" {{ old('icon', $category->icon) == 'bulb' ? 'selected' : '' }}>Bulb (General Knowledge)</option>
                <option value="book" {{ old('icon', $category->icon) == 'book' ? 'selected' : '' }}>Book (Literature)</option>
                <option value="trophy" {{ old('icon', $category->icon) == 'trophy' ? 'selected' : '' }}>Trophy (Games/Sports)</option>
            </select>
            @error('icon')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <!-- Description -->
        <div class="form-group">
            <label for="description" class="form-label">Short Description</label>
            <textarea id="description" name="description" rows="3" class="form-input" placeholder="Brief outline of topics covered..." style="resize: vertical;">{{ old('description', $category->description) }}</textarea>
            @error('description')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="primary-btn">Update Category</button>
    </form>
</div>
@endsection
