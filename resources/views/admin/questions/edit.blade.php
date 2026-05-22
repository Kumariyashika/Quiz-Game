@extends('layouts.admin')

@section('title', 'Edit Question - QuizVibe Admin')
@section('page-title', 'Edit Question')

@section('admin-content')
<div style="margin-bottom: 2rem;">
    <a href="{{ route('admin.questions.index') }}" class="secondary-btn" style="text-decoration: none;" onclick="if(window.QuizSound) window.QuizSound.playClick();">
        &larr; Back to Questions
    </a>
</div>

<div class="admin-card glass-panel" style="max-width: 750px; margin: 0 auto;">
    <h2 class="form-title" style="font-size: 1.5rem; margin-bottom: 0.5rem;">Edit Question #{{ $question->id }}</h2>
    <p class="form-subtitle" style="margin-bottom: 2rem;">Modify composition, difficulty, or answer choices.</p>

    <form method="POST" action="{{ route('admin.questions.update', $question->id) }}" onsubmit="if(window.QuizSound) window.QuizSound.playClick();">
        @csrf
        @method('PUT')

        <!-- Category & Difficulty Row -->
        <div class="form-grid" style="margin-bottom: 1.5rem;">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="category_id" class="form-label">Category</label>
                <select id="category_id" name="category_id" class="form-input" required style="cursor: pointer; background: rgba(0,0,0,0.3);">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $question->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="difficulty" class="form-label">Difficulty</label>
                <select id="difficulty" name="difficulty" class="form-input" required style="cursor: pointer; background: rgba(0,0,0,0.3);">
                    <option value="easy" {{ old('difficulty', $question->difficulty) == 'easy' ? 'selected' : '' }}>Easy</option>
                    <option value="medium" {{ old('difficulty', $question->difficulty) == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="hard" {{ old('difficulty', $question->difficulty) == 'hard' ? 'selected' : '' }}>Hard</option>
                </select>
                @error('difficulty')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Question Text -->
        <div class="form-group">
            <label for="question_text" class="form-label">Question Text</label>
            <textarea id="question_text" name="question_text" rows="3" class="form-input" placeholder="Type question details..." required style="resize: vertical;">{{ old('question_text', $question->question_text) }}</textarea>
            @error('question_text')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <!-- Explanation -->
        <div class="form-group">
            <label for="explanation" class="form-label">Detailed Explanation (Optional)</label>
            <textarea id="explanation" name="explanation" rows="2" class="form-input" placeholder="Explain why the correct answer is correct..." style="resize: vertical;">{{ old('explanation', $question->explanation) }}</textarea>
            @error('explanation')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <!-- Options Grid -->
        <div class="form-group">
            <label class="form-label" style="margin-bottom:0.25rem;">Answer Options</label>
            <span class="form-subtitle" style="display:block; margin-bottom:1rem; font-size:0.8rem; line-height: 1.4;">Modify answer choices. Ensure the radio button matches the correct answer.</span>
            
            <div class="options-edit-grid" style="display:flex; flex-direction:column; gap:0.75rem;">
                @foreach($question->options as $index => $option)
                    <div class="option-edit-row" style="display:flex; align-items:center; gap:1rem;">
                        <!-- Radio selection for correct choice -->
                        <input type="radio" name="correct_option" value="{{ $index }}" class="option-radio" {{ old('correct_option', $option->is_correct ? $index : null) === $index ? 'checked' : '' }} required title="Mark as correct" style="width:20px; height:20px; accent-color: var(--success); cursor: pointer;">
                        
                        <!-- Text Input -->
                        <input type="text" name="options[]" class="form-input" placeholder="Option {{ $index + 1 }} text..." value="{{ old('options.'.$index, $option->option_text) }}" required style="flex:1;">
                    </div>
                @endforeach
            </div>
            @error('options')
                <span class="error-text">{{ $message }}</span>
            @enderror
            @error('correct_option')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="primary-btn" style="margin-top: 2rem;">Update Question</button>
    </form>
</div>
@endsection
