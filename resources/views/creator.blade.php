@extends('layouts.app')

@section('title', 'Quiz Creator - QuizVibe')

@section('content')
<div class="creator-container glass-panel" style="padding: 1rem;">
    <!-- Tabs Header -->
    <div class="tab-container">
        <button class="tab-btn active" data-tab="question">Create Question</button>
        <button class="tab-btn" data-tab="category">Create Category</button>
    </div>

    <!-- Alert Messaging -->
    @if(session('success'))
        <div class="alert-success">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <!-- Panel 1: Create Question -->
    <div class="creator-panel active" id="question-panel">
        <h2 class="form-title" style="font-size: 1.5rem; margin-bottom: 0.5rem;">Add New Question</h2>
        <p class="form-subtitle" style="margin-bottom: 1.5rem;">Compose custom quiz questions with multi-choice answers.</p>

        <form method="POST" action="{{ route('question.store') }}" onsubmit="if(window.QuizSound) window.QuizSound.playClick();">
            @csrf

            <!-- Category -->
            <div class="form-group">
                <label for="category_id" class="form-label">Category</label>
                <select id="category_id" name="category_id" class="form-input" required style="cursor: pointer; background: rgba(0,0,0,0.3);">
                    <option value="" disabled selected>Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <!-- Difficulty -->
            <div class="form-group">
                <label for="difficulty" class="form-label">Difficulty</label>
                <select id="difficulty" name="difficulty" class="form-input" required style="cursor: pointer; background: rgba(0,0,0,0.3);">
                    <option value="easy">Easy</option>
                    <option value="medium" selected>Medium</option>
                    <option value="hard">Hard</option>
                </select>
                @error('difficulty')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <!-- Question Text -->
            <div class="form-group">
                <label for="question_text" class="form-label">Question Text</label>
                <textarea id="question_text" name="question_text" rows="3" class="form-input" placeholder="Type question details..." required style="resize: vertical;"></textarea>
                @error('question_text')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <!-- Explanation -->
            <div class="form-group">
                <label for="explanation" class="form-label">Detailed Explanation (Optional)</label>
                <textarea id="explanation" name="explanation" rows="2" class="form-input" placeholder="Why is the correct answer correct?" style="resize: vertical;"></textarea>
                @error('explanation')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <!-- Options Grid -->
            <div class="form-group">
                <label class="form-label" style="margin-bottom:0.25rem;">Answer Options</label>
                <span class="form-subtitle" style="display:block; margin-bottom:1rem; font-size:0.8rem;">Enter 4 options and check the radio button corresponding to the correct answer.</span>
                
                <div class="options-edit-grid">
                    @for($i = 0; $i < 4; $i++)
                        <div class="option-edit-row">
                            <input type="radio" name="correct_option" value="{{ $i }}" class="option-radio" {{ $i == 0 ? 'checked' : '' }} required title="Mark as correct">
                            <input type="text" name="options[]" class="form-input" placeholder="Option {{ $i + 1 }} text..." required>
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

            <button type="submit" class="primary-btn">Save Question</button>
        </form>
    </div>

    <!-- Panel 2: Create Category -->
    <div class="creator-panel" id="category-panel">
        <h2 class="form-title" style="font-size: 1.5rem; margin-bottom: 0.5rem;">Add New Category</h2>
        <p class="form-subtitle" style="margin-bottom: 1.5rem;">Define a new custom subject area for quizzes.</p>

        <form method="POST" action="{{ route('category.store') }}" onsubmit="if(window.QuizSound) window.QuizSound.playClick();">
            @csrf

            <!-- Name -->
            <div class="form-group">
                <label for="cat_name" class="form-label">Category Name</label>
                <input id="cat_name" type="text" name="name" class="form-input" placeholder="e.g. Science Fiction, Sports..." required>
                @error('name')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <!-- Icon select -->
            <div class="form-group">
                <label for="cat_icon" class="form-label">Display Icon</label>
                <select id="cat_icon" name="icon" class="form-input" required style="cursor: pointer; background: rgba(0,0,0,0.3);">
                    <option value="code" selected>Code (Terminal)</option>
                    <option value="planet">Planet (Space/Physics)</option>
                    <option value="monument">Monument (History/Geography)</option>
                    <option value="popcorn">Popcorn (Cinema/Media)</option>
                    <option value="bulb">Bulb (General Knowledge)</option>
                    <option value="book">Book (Literature)</option>
                    <option value="trophy">Trophy (Games/Sports)</option>
                </select>
                @error('icon')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <!-- Description -->
            <div class="form-group">
                <label for="cat_desc" class="form-label">Short Description</label>
                <textarea id="cat_desc" name="description" rows="3" class="form-input" placeholder="Brief outline of topics covered..." style="resize: vertical;"></textarea>
                @error('description')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="primary-btn">Save Category</button>
        </form>
    </div>
</div>
@endsection
