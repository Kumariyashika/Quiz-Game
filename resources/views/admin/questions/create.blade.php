@extends('layouts.admin')

@section('title', 'Add New Question - QuizVibe Admin')
@section('page-title', 'Add New Question')

@section('admin-content')
<div style="margin-bottom: 2rem;">
    <a href="{{ route('admin.questions.index') }}" class="secondary-btn" style="text-decoration: none;" onclick="if(window.QuizSound) window.QuizSound.playClick();">
        &larr; Back to Questions
    </a>
</div>

<div class="admin-card glass-panel" style="max-width: 750px; margin: 0 auto;">
    <h2 class="form-title" style="font-size: 1.5rem; margin-bottom: 0.5rem;">Add New Question</h2>
    <p class="form-subtitle" style="margin-bottom: 2rem;">Compose custom quiz questions with multi-choice answers.</p>

    <form method="POST" action="{{ route('admin.questions.store') }}" onsubmit="if(window.QuizSound) window.QuizSound.playClick();">
        @csrf

        <!-- Category & Difficulty Row -->
        <div class="form-grid" style="margin-bottom: 1.5rem;">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="category_id" class="form-label">Category</label>
                <select id="category_id" name="category_id" class="form-input" required style="cursor: pointer; background: rgba(0,0,0,0.3);">
                    <option value="" disabled selected>Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="difficulty" class="form-label">Difficulty</label>
                <select id="difficulty" name="difficulty" class="form-input" required style="cursor: pointer; background: rgba(0,0,0,0.3);">
                    <option value="easy" {{ old('difficulty') == 'easy' ? 'selected' : '' }}>Easy</option>
                    <option value="medium" {{ old('difficulty', 'medium') == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="hard" {{ old('difficulty') == 'hard' ? 'selected' : '' }}>Hard</option>
                </select>
                @error('difficulty')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Question Text -->
        <div class="form-group">
            <label for="question_text" class="form-label">Question Text</label>
            <textarea id="question_text" name="question_text" rows="3" class="form-input" placeholder="Type question details..." required style="resize: vertical;">{{ old('question_text') }}</textarea>
            @error('question_text')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <!-- Explanation -->
        <div class="form-group">
            <label for="explanation" class="form-label">Detailed Explanation (Optional)</label>
            <textarea id="explanation" name="explanation" rows="2" class="form-input" placeholder="Explain why the correct answer is correct..." style="resize: vertical;">{{ old('explanation') }}</textarea>
            @error('explanation')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <!-- Options Grid -->
        <div class="form-group">
            <label class="form-label" style="margin-bottom:0.25rem;">Answer Options</label>
            <span class="form-subtitle" style="display:block; margin-bottom:1rem; font-size:0.8rem; line-height: 1.4;">Enter 4 option texts and select the radio button next to the one that is correct.</span>
            
            <div class="options-edit-grid" style="display:flex; flex-direction:column; gap:0.75rem;">
                @for($i = 0; $i < 4; $i++)
                    <div class="option-edit-row" style="display:flex; align-items:center; gap:1rem;">
                        <!-- Custom styled Radio button -->
                        <input type="radio" name="correct_option" value="{{ $i }}" class="option-radio" {{ old('correct_option', '0') == $i ? 'checked' : '' }} required title="Mark as correct" style="width:20px; height:20px; accent-color: var(--success); cursor: pointer;">
                        
                        <!-- Input for Option text -->
                        <input type="text" name="options[]" class="form-input" placeholder="Option {{ $i + 1 }} text..." value="{{ old('options.'.$i) }}" required style="flex:1;">
                    </div>
                @endfor
            </div>
            @error('options')
                <span class="error-text">{{ $message }}</span>
            @enderror
            @error('correct_option')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="primary-btn" style="margin-top: 2rem;">Save Question</button>
    </form>
</div>
@endsection
