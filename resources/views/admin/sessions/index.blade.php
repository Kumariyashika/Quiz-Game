@extends('layouts.admin')

@section('title', 'Play History Logs - QuizVibe Admin')
@section('page-title', 'Play History Logs')

@section('admin-content')
<!-- Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2 class="dashboard-title" style="margin-bottom: 0;">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
        Quiz Game History Logs
    </h2>
</div>

<!-- Filters Bar -->
<div class="admin-card glass-panel" style="padding: 1.25rem; margin-bottom: 1.5rem;">
    <form method="GET" action="{{ route('admin.sessions.index') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)) auto; gap: 1rem; align-items: flex-end;">
        <!-- Search User -->
        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label" style="font-size:0.8rem; margin-bottom:0.25rem;">Search User Name/Email</label>
            <input type="text" name="search" class="form-input" style="padding: 0.6rem 1rem; font-size:0.9rem;" placeholder="Search user..." value="{{ request('search') }}">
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
                <a href="{{ route('admin.sessions.index') }}" class="secondary-btn" style="padding: 0.6rem 1rem; font-size: 0.9rem; text-decoration: none;" onclick="if(window.QuizSound) window.QuizSound.playClick();">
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
                    <th>User</th>
                    <th>Category</th>
                    <th>Difficulty</th>
                    <th style="text-align: center;">Score</th>
                    <th style="text-align: center;">Accuracy</th>
                    <th>Completed At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sessions as $session)
                    @php
                        $accuracy = $session->total_questions > 0 
                            ? round(($session->score / $session->total_questions) * 100) 
                            : 0;
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $session->user->name }}</strong><br>
                            <small><code>{{ $session->user->email }}</code></small>
                        </td>
                        <td>{{ $session->category->name }}</td>
                        <td>
                            <span class="difficulty-btn {{ $session->difficulty }}" style="padding: 0.25rem 0.5rem; border-radius: 6px; cursor: default;">
                                {{ ucfirst($session->difficulty) }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <strong style="color: var(--primary); font-size: 1.1rem;">{{ $session->score }}</strong> / {{ $session->total_questions }}
                        </td>
                        <td style="text-align: center;">
                            <span class="role-badge" style="background: {{ $accuracy >= 70 ? 'rgba(52,211,153,0.1)' : ($accuracy >= 45 ? 'rgba(251,191,36,0.1)' : 'rgba(248,113,113,0.1)') }}; color: {{ $accuracy >= 70 ? 'var(--success)' : ($accuracy >= 45 ? 'var(--warning)' : 'var(--danger)') }}; border-color: {{ $accuracy >= 70 ? 'var(--success)' : ($accuracy >= 45 ? 'var(--warning)' : 'var(--danger)') }}; font-weight: bold;">
                                {{ $accuracy }}%
                            </span>
                        </td>
                        <td>{{ $session->completed_at ? $session->completed_at->format('M d, Y H:i') : $session->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted);">No play sessions match the selected filters.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($sessions->hasPages())
        <div style="margin-top: 1.5rem; display: flex; justify-content: center; font-size: 0.9rem;">
            {{ $sessions->links() }}
        </div>
    @endif
</div>
@endsection
