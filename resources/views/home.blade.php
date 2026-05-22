@extends('layouts.app')

@section('title', 'Dashboard - QuizVibe')

@section('content')
<div class="welcome-section">
    <h1>Welcome, <span>{{ Auth::user()->name }}</span>!</h1>
    <p>Choose a category and select your difficulty to start playing.</p>
</div>

<div class="grid-layout">
    <!-- Left Panel: Categories -->
    <div>
        <h2 class="dashboard-title">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7"/></svg>
            Available Categories
        </h2>
        
        <div class="category-grid">
            @foreach($categories as $category)
                <div class="category-card glass-panel">
                    <div class="card-top">
                        <div class="category-icon-wrapper">
                            @if($category->icon == 'code')
                                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5"/></svg>
                            @elseif($category->icon == 'planet')
                                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-11.314l.707.707m11.314 11.314l.707-.707M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10z"/></svg>
                            @elseif($category->icon == 'monument')
                                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            @elseif($category->icon == 'popcorn')
                                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"/></svg>
                            @else
                                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364.364l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                            @endif
                        </div>
                        <h3 class="category-name">{{ $category->name }}</h3>
                        <p class="category-desc">{{ $category->description }}</p>
                    </div>

                    <div style="width:100%;">
                        <div class="category-meta">
                            <span>Questions: <strong>{{ $category->questions_count }}</strong></span>
                        </div>
                        <div class="category-difficulty-picker">
                            <a href="{{ route('quiz.play', [$category->slug, 'easy']) }}" class="difficulty-btn easy" onclick="if(window.QuizSound) window.QuizSound.playClick();">Easy</a>
                            <a href="{{ route('quiz.play', [$category->slug, 'medium']) }}" class="difficulty-btn medium" onclick="if(window.QuizSound) window.QuizSound.playClick();">Medium</a>
                            <a href="{{ route('quiz.play', [$category->slug, 'hard']) }}" class="difficulty-btn hard" onclick="if(window.QuizSound) window.QuizSound.playClick();">Hard</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Right Panel: Sidebar Stats & Leaderboard -->
    <div class="sidebar-panel glass-panel">
        <!-- Stats summary -->
        <div>
            <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 1rem;">Your Stats</h3>
            <div style="display:flex; flex-direction:column; gap:0.75rem;">
                <div class="stats-card">
                    <div class="stats-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="stats-info">
                        <h4>Quizzes Completed</h4>
                        <p>{{ count($recentSessions) }}</p>
                    </div>
                </div>

                <div class="stats-card">
                    <div class="stats-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="stats-info">
                        <h4>Last Score</h4>
                        <p>{{ count($recentSessions) > 0 ? $recentSessions->first()->score . ' / ' . $recentSessions->first()->total_questions : 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leaderboard -->
        <div>
            <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 1rem; display: flex; align-items:center; gap:0.5rem;">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="color:var(--warning);"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                Global Leaderboard
            </h3>
            
            <div class="leaderboard-list">
                @forelse($leaderboard as $index => $row)
                    <div class="leaderboard-item rank-{{ $index + 1 }}">
                        <span class="leaderboard-rank">{{ $index + 1 }}</span>
                        <div class="leaderboard-user-details">
                            <div class="leaderboard-username">{{ $row->user->name }}</div>
                            <div class="leaderboard-meta">
                                {{ $row->category->name }} ({{ ucfirst($row->difficulty) }})
                            </div>
                        </div>
                        <span class="leaderboard-score">{{ $row->max_score }} pts</span>
                    </div>
                @empty
                    <p style="text-align: center; color: var(--text-muted); font-size: 0.9rem; padding: 1rem;">No scores recorded yet!</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
