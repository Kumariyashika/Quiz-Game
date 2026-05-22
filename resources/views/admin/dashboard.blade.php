@extends('layouts.admin')

@section('title', 'Admin Dashboard - QuizVibe')
@section('page-title', 'Admin Dashboard')

@section('admin-content')
<!-- Stats Cards Grid -->
<div class="stats-grid">
    <div class="stat-card glass-panel">
        <div class="stat-details">
            <h3>Total Users</h3>
            <p>{{ $stats['users'] }}</p>
        </div>
        <div class="stat-icon-wrapper indigo">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
        </div>
    </div>

    <div class="stat-card glass-panel">
        <div class="stat-details">
            <h3>Categories</h3>
            <p>{{ $stats['categories'] }}</p>
        </div>
        <div class="stat-icon-wrapper emerald">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </svg>
        </div>
    </div>

    <div class="stat-card glass-panel">
        <div class="stat-details">
            <h3>Questions</h3>
            <p>{{ $stats['questions'] }}</p>
        </div>
        <div class="stat-icon-wrapper rose">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
    </div>

    <div class="stat-card glass-panel">
        <div class="stat-details">
            <h3>Quizzes Played</h3>
            <p>{{ $stats['sessions'] }}</p>
        </div>
        <div class="stat-icon-wrapper amber">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364.364l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
            </svg>
        </div>
    </div>
</div>

<!-- Layout for charts/recents -->
<div class="grid-layout" style="margin-top: 0;">
    <!-- Left Area: Recent Play History -->
    <div>
        <h2 class="dashboard-title">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Recent Play Sessions
        </h2>

        <div class="admin-card glass-panel" style="padding: 1.25rem;">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Category</th>
                            <th>Difficulty</th>
                            <th>Score</th>
                            <th>Completed At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSessions as $session)
                            <tr>
                                <td><strong>{{ $session->user->name }}</strong><br><small>{{ $session->user->email }}</small></td>
                                <td>{{ $session->category->name }}</td>
                                <td>
                                    <span class="difficulty-btn {{ $session->difficulty }}" style="padding: 0.2rem 0.5rem; border-radius: 6px; cursor: default;">
                                        {{ ucfirst($session->difficulty) }}
                                    </span>
                                </td>
                                <td>
                                    <strong style="color: var(--primary);">{{ $session->score }}</strong> / {{ $session->total_questions }}
                                </td>
                                <td>{{ $session->completed_at ? $session->completed_at->diffForHumans() : $session->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; color: var(--text-muted);">No quiz sessions recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 1rem; text-align: right;">
                <a href="{{ route('admin.sessions.index') }}" class="secondary-btn" style="padding: 0.5rem 1rem; font-size: 0.85rem; text-decoration: none;">View All History &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Right Area: Sidebar stats (Difficulty & New Users) -->
    <div style="display: flex; flex-direction: column; gap: 2rem;">
        <div>
            <h2 class="dashboard-title">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Questions Difficulty
            </h2>
            <div class="admin-card glass-panel" style="padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-weight: 600; color: var(--success);">Easy</span>
                    <strong style="font-size: 1.1rem;">{{ $questionsByDifficulty['easy'] }}</strong>
                </div>
                <div class="progress-track" style="height: 6px;">
                    <div class="progress-fill" style="background: var(--success); width: {{ $stats['questions'] > 0 ? ($questionsByDifficulty['easy'] / $stats['questions']) * 100 : 0 }}%;"></div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-weight: 600; color: var(--warning);">Medium</span>
                    <strong style="font-size: 1.1rem;">{{ $questionsByDifficulty['medium'] }}</strong>
                </div>
                <div class="progress-track" style="height: 6px;">
                    <div class="progress-fill" style="background: var(--warning); width: {{ $stats['questions'] > 0 ? ($questionsByDifficulty['medium'] / $stats['questions']) * 100 : 0 }}%;"></div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-weight: 600; color: var(--danger);">Hard</span>
                    <strong style="font-size: 1.1rem;">{{ $questionsByDifficulty['hard'] }}</strong>
                </div>
                <div class="progress-track" style="height: 6px;">
                    <div class="progress-fill" style="background: var(--danger); width: {{ $stats['questions'] > 0 ? ($questionsByDifficulty['hard'] / $stats['questions']) * 100 : 0 }}%;"></div>
                </div>
            </div>
        </div>

        <div>
            <h2 class="dashboard-title">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                New Signups
            </h2>
            <div class="admin-card glass-panel" style="padding: 1.25rem;">
                <div class="leaderboard-list">
                    @forelse($recentUsers as $user)
                        <div class="leaderboard-item" style="background: rgba(0,0,0,0.1); border-color: var(--panel-border);">
                            <div class="avatar" style="width:28px; height:28px; background: var(--primary-glow); color: var(--primary); font-size: 0.8rem; font-weight:700; border-radius:50%; display:flex; align-items:center; justify-content:center;">
                                {{ substr($user->name, 0, 2) }}
                            </div>
                            <div class="leaderboard-user-details" style="margin-left: 0.75rem;">
                                <div class="leaderboard-username">{{ $user->name }}</div>
                                <div class="leaderboard-meta" style="font-size: 0.75rem;">{{ $user->email }}</div>
                            </div>
                            <span class="role-badge {{ $user->is_admin ? 'admin' : 'user' }}" style="font-size: 0.65rem;">
                                {{ $user->is_admin ? 'Admin' : 'User' }}
                            </span>
                        </div>
                    @empty
                        <p style="text-align: center; color: var(--text-muted); font-size: 0.9rem;">No users found.</p>
                    @endforelse
                </div>
                <div style="margin-top: 1rem; text-align: right;">
                    <a href="{{ route('admin.users.index') }}" class="secondary-btn" style="padding: 0.5rem 1rem; font-size: 0.85rem; text-decoration: none;">Manage Users &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
