@extends('layouts.admin')

@section('title', 'Manage Questions - QuizVibe Admin')
@section('page-title', 'Manage Questions')

@section('admin-content')
<!-- Header with creation action -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2 class="dashboard-title" style="margin-bottom: 0;">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Questions List
    </h2>
    <a href="{{ route('admin.questions.create') }}" class="primary-btn" style="width: auto; margin-top: 0; padding: 0.6rem 1.25rem; font-size: 0.9rem;" onclick="if(window.QuizSound) window.QuizSound.playClick();">
        + Add New Question
    </a>
</div>

<!-- Filters Bar -->
<div class="admin-card glass-panel" style="padding: 1.25rem; margin-bottom: 1.5rem;">
    <form method="GET" action="{{ route('admin.questions.index') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)) auto; gap: 1rem; align-items: flex-end;">
        <!-- Search query -->
        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label" style="font-size:0.8rem; margin-bottom:0.25rem;">Search Text</label>
            <input type="text" name="search" class="form-input" style="padding: 0.6rem 1rem; font-size:0.9rem;" placeholder="Search question..." value="{{ request('search') }}">
        </div>

        <!-- Category filter -->
        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label" style="font-size:0.8rem; margin-bottom:0.25rem;">Category</label>
            <select name="category_id" class="form-input" style="padding: 0.6rem 1rem; font-size:0.9rem; cursor: pointer; background: rgba(0,0,0,0.3);">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Difficulty filter -->
        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label" style="font-size:0.8rem; margin-bottom:0.25rem;">Difficulty</label>
            <select name="difficulty" class="form-input" style="padding: 0.6rem 1rem; font-size:0.9rem; cursor: pointer; background: rgba(0,0,0,0.3);">
                <option value="">All Difficulties</option>
                <option value="easy" {{ request('difficulty') == 'easy' ? 'selected' : '' }}>Easy</option>
                <option value="medium" {{ request('difficulty') == 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="hard" {{ request('difficulty') == 'hard' ? 'selected' : '' }}>Hard</option>
            </select>
        </div>

        <!-- Filter buttons -->
        <div style="display: flex; gap: 0.5rem; align-items: center;">
            <button type="submit" class="primary-btn" style="width: auto; margin-top: 0; padding: 0.6rem 1.25rem; font-size: 0.9rem;" onclick="if(window.QuizSound) window.QuizSound.playClick();">
                Filter
            </button>
            @if(request()->anyFilled(['search', 'category_id', 'difficulty']))
                <a href="{{ route('admin.questions.index') }}" class="secondary-btn" style="padding: 0.6rem 1rem; font-size: 0.9rem; text-decoration: none;" onclick="if(window.QuizSound) window.QuizSound.playClick();">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Table list -->
<div class="admin-card glass-panel" style="padding: 1.5rem;">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Difficulty</th>
                    <th>Question Text</th>
                    <th>Answer Options</th>
                    <th style="text-align: right; width: 120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($questions as $question)
                    <tr>
                        <td>
                            <strong style="color: var(--primary);">{{ $question->category->name }}</strong>
                        </td>
                        <td>
                            <span class="difficulty-btn {{ $question->difficulty }}" style="padding: 0.25rem 0.5rem; border-radius: 6px; cursor: default;">
                                {{ ucfirst($question->difficulty) }}
                            </span>
                        </td>
                        <td>
                            <div style="font-weight: 600; line-height: 1.4; max-width: 320px; white-space: normal;">
                                {{ $question->question_text }}
                            </div>
                            @if($question->explanation)
                                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem; line-height: 1.3;">
                                    💡 <em>{{ Str::limit($question->explanation, 80) }}</em>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; flex-direction: column; gap: 0.35rem; font-size: 0.85rem;">
                                @foreach($question->options as $option)
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        @if($option->is_correct)
                                            <span style="color: var(--success); font-weight: bold;">✔</span>
                                            <span style="color: var(--success); font-weight: 600;">{{ $option->option_text }}</span>
                                        @else
                                            <span style="color: var(--text-muted);">&bull;</span>
                                            <span>{{ $option->option_text }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </td>
                        <td style="text-align: right;">
                            <div class="action-btns" style="justify-content: flex-end;">
                                <a href="{{ route('admin.questions.edit', $question->id) }}" class="icon-btn edit" title="Edit Question" onclick="if(window.QuizSound) window.QuizSound.playClick();">
                                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                <form action="{{ route('admin.questions.destroy', $question->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this question?');" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-btn delete" title="Delete Question" onclick="if(window.QuizSound) window.QuizSound.playClick();">
                                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--text-muted);">No questions match the current filters.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination links styling override inside Laravel -->
    @if($questions->hasPages())
        <div style="margin-top: 1.5rem; display: flex; justify-content: center; font-size: 0.9rem;">
            {{ $questions->links() }}
        </div>
    @endif
</div>
@endsection
