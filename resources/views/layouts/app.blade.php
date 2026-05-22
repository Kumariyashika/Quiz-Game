<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Interactive Quiz App')</title>

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS and JS Resources compiled by Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-login-sound="{{ session('play_login_sound') ? 'true' : 'false' }}" data-play-confetti="@yield('play_confetti', 'false')">

    <!-- Premium Navigation Header -->
    <header>
        <div class="nav-container glass-panel">
            <a href="{{ route('home') }}" class="logo">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" style="color:var(--primary);">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 21l8.904-4.43m-8.904-.666L8.5 21M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>QuizVibe</span>
            </a>

            <div class="nav-controls">
                <!-- Theme Switcher -->
                <button id="theme-toggle-btn" class="theme-btn" title="Toggle Theme" aria-label="Toggle Theme">
                    <!-- Dynamic SVG inserted via Javascript -->
                </button>

                <!-- Audio Controller -->
                <button id="audio-toggle-btn" class="audio-btn" title="Toggle Sound" aria-label="Toggle Sound">
                    <!-- Dynamic SVG inserted via Javascript -->
                </button>

                @auth
                    <!-- Profile metadata -->
                    <div class="nav-user glass-panel">
                        <div class="avatar">{{ substr(Auth::user()->name, 0, 2) }}</div>
                        <span style="font-weight:600; display:none; @media(min-width:600px){display:inline;}">{{ Auth::user()->name }}</span>
                    </div>

                    @if(Auth::user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="secondary-btn" style="padding: 0.5rem 1rem; font-size: 0.9rem; border-color: var(--primary); color: var(--primary);" title="Admin Dashboard">
                            Admin Panel
                        </a>
                    @endif

                    <a href="{{ route('creator') }}" class="secondary-btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;" title="Create Custom Questions">
                        + Create
                    </a>

                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Wrapper -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; {{ date('Y') }} QuizVibe. Designed with excellence by Antigravity.</p>
    </footer>

</body>
</html>
