@extends('layouts.admin')

@section('title', 'Manage Users - QuizVibe Admin')
@section('page-title', 'Manage Users')

@section('admin-content')
<!-- Header & Filter -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <h2 class="dashboard-title" style="margin-bottom: 0;">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        Users List
    </h2>

    <form method="GET" action="{{ route('admin.users.index') }}" style="display: flex; gap: 0.75rem; align-items: center;">
        <input type="text" name="search" class="form-input" style="padding: 0.5rem 1rem; font-size: 0.9rem; max-width: 250px;" placeholder="Search name or email..." value="{{ request('search') }}">
        <button type="submit" class="primary-btn" style="width: auto; margin-top: 0; padding: 0.5rem 1rem; font-size: 0.9rem;" onclick="if(window.QuizSound) window.QuizSound.playClick();">
            Search
        </button>
        @if(request('search'))
            <a href="{{ route('admin.users.index') }}" class="secondary-btn" style="padding: 0.5rem 1rem; font-size: 0.9rem; text-decoration: none;" onclick="if(window.QuizSound) window.QuizSound.playClick();">
                Reset
            </a>
        @endif
    </form>
</div>

<!-- Table list -->
<div class="admin-card glass-panel" style="padding: 1.5rem;">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Avatar</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th style="text-align: center;">Quizzes Played</th>
                    <th>Registered At</th>
                    <th style="text-align: right; width: 180px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="avatar" style="width:34px; height:34px; background: {{ $user->is_admin ? 'var(--primary-glow)' : 'rgba(255,255,255,0.05)' }}; color: {{ $user->is_admin ? 'var(--primary)' : 'var(--text-secondary)' }}; font-size:0.9rem; font-weight:700; border: 1px solid {{ $user->is_admin ? 'var(--primary)' : 'var(--panel-border)' }}; border-radius:50%; display:flex; align-items:center; justify-content:center; text-transform: uppercase;">
                                {{ substr($user->name, 0, 2) }}
                            </div>
                        </td>
                        <td>
                            <strong>{{ $user->name }}</strong>
                            @if($user->id === Auth::id())
                                <span style="font-size: 0.75rem; color: var(--primary); margin-left: 0.25rem;">(You)</span>
                            @endif
                        </td>
                        <td><code>{{ $user->email }}</code></td>
                        <td>
                            <span class="role-badge {{ $user->is_admin ? 'admin' : 'user' }}">
                                {{ $user->is_admin ? 'Admin' : 'User' }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <span style="font-weight: 700; color: var(--primary);">
                                {{ $user->quiz_sessions_count }}
                            </span>
                        </td>
                        <td>{{ $user->created_at->format('M d, Y H:i') }}</td>
                        <td style="text-align: right;">
                            <div class="action-btns" style="justify-content: flex-end; align-items: center;">
                                <!-- Toggle admin status button (disable for own account) -->
                                @if($user->id !== Auth::id())
                                    <form action="{{ route('admin.users.toggle-admin', $user->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="secondary-btn" style="padding: 0.35rem 0.75rem; font-size: 0.8rem; border-color: {{ $user->is_admin ? 'var(--warning)' : 'var(--primary)' }}; color: {{ $user->is_admin ? 'var(--warning)' : 'var(--primary)' }};" onclick="if(window.QuizSound) window.QuizSound.playClick();">
                                            {{ $user->is_admin ? 'Demote' : 'Promote' }}
                                        </button>
                                    </form>

                                    <!-- Delete button -->
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this user account? All their quiz session history will be lost!');" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn delete" title="Delete User" onclick="if(window.QuizSound) window.QuizSound.playClick();">
                                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                @else
                                    <span style="font-size: 0.8rem; color: var(--text-muted); padding: 0.35rem;">Locked</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-muted);">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div style="margin-top: 1.5rem; display: flex; justify-content: center; font-size: 0.9rem;">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
