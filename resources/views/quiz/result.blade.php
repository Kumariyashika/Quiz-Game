@extends('layouts.app')

@section('title', 'Quiz Results - QuizVibe')

@if($accuracy >= 70)
    @section('play_confetti', 'true')
@endif

@section('content')
<!-- High-performance Confetti Canvas Overlay -->
<canvas id="confetti-canvas"></canvas>

<div class="results-container glass-panel">
    <div class="results-emoji">
        @if($accuracy == 100)
            🏆
        @elseif($accuracy >= 70)
            🎉
        @elseif($accuracy >= 40)
            👏
        @else
            😢
        @endif
    </div>

    <h1 class="form-title" style="margin-bottom: 0.5rem;">Quiz Completed!</h1>
    <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
        You completed the <strong>{{ $session->category->name }}</strong> quiz on <strong>{{ ucfirst($session->difficulty) }}</strong> difficulty.
    </p>

    <div class="score-highlight">
        {{ $session->score }} / {{ $session->total_questions }}
    </div>

    <!-- Metrics Grid -->
    <div class="result-metrics-grid">
        <div class="metric-box">
            <div class="metric-val">{{ $session->total_questions }}</div>
            <div class="metric-lbl">Total Questions</div>
        </div>
        <div class="metric-box">
            <div class="metric-val" style="color: var(--success);">{{ $session->score }}</div>
            <div class="metric-lbl">Correct Answers</div>
        </div>
        <div class="metric-box">
            <div class="metric-val" style="color: var(--danger);">{{ $session->total_questions - $session->score }}</div>
            <div class="metric-lbl">Wrong Answers</div>
        </div>
    </div>

    <div class="result-metrics-grid" style="margin-top: -1rem; margin-bottom: 2.5rem;">
        <div class="metric-box" style="grid-column: span 3;">
            <div class="metric-val" style="color: var(--primary);">{{ $accuracy }}%</div>
            <div class="metric-lbl">Final Score Accuracy</div>
        </div>
    </div>

    <!-- Condition-based Result UI -->
    @if($accuracy >= 70)
        <!-- High Score UI: Spin Reward Wheel -->
        <div class="reward-section-banner">
            <h3 style="font-size: 1.35rem; font-weight: 700; margin-bottom: 0.5rem; color: #fff;">
                Congratulations! You unlocked the Spin Reward 🎉
            </h3>
            <p style="color: var(--text-secondary); font-size: 0.95rem; margin-bottom: 1.5rem;">
                You scored 70% or higher. Spin the lucky wheel below to claim your bonus reward!
            </p>

            <div class="reward-spinner-container">
                <div class="spinner-pointer"></div>
                <div class="spinner-wrapper">
                    <div class="spinner-center">🎁</div>
                    <div class="spinner-wheel" id="spin-wheel">
                        <!-- 6 Sector Text Labels -->
                        <div class="spinner-sector-label">100 Gold 🪙</div>
                        <div class="spinner-sector-label">Double XP ⚡</div>
                        <div class="spinner-sector-label">Try Again 🍀</div>
                        <div class="spinner-sector-label">Jackpot 💎</div>
                        <div class="spinner-sector-label">Mystery Box 🎁</div>
                        <div class="spinner-sector-label">Lucky Badge 🏅</div>
                    </div>
                </div>

                <button class="primary-btn" id="spin-btn" style="max-width: 250px; margin-top: 0.5rem;" onclick="startLuckySpin()">
                    Spin & Claim Reward
                </button>
            </div>
        </div>
    @else
        <!-- Low Score UI: Try Again Alert -->
        <div class="low-score-card">
            <div style="font-size: 2.5rem;">🔒</div>
            <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--danger);">
                Your score is low. Try Again to improve your performance.
            </h3>
            <p style="color: var(--text-secondary); font-size: 0.92rem; max-width: 450px;">
                You need a score of 70% or higher to unlock the lucky spin reward. Keep studying and give it another shot!
            </p>
            <div style="display: flex; gap: 1rem; width: 100%; justify-content: center; margin-top: 1rem;">
                <a href="{{ route('quiz.play', [$session->category->slug, $session->difficulty]) }}" class="primary-btn" style="max-width: 200px; margin-top: 0;" onclick="if(window.QuizSound) window.QuizSound.playClick();">
                    Play Again
                </a>
                <a href="{{ route('home') }}" class="secondary-btn" style="max-width: 200px;" onclick="if(window.QuizSound) window.QuizSound.playClick();">
                    Dashboard
                </a>
            </div>
        </div>
    @endif

    @if($accuracy >= 70)
        <!-- Dashboard / Actions for High Score (Hidden during spin) -->
        <div class="results-action-row" id="high-score-actions" style="margin-top: 2rem;">
            <a href="{{ route('quiz.play', [$session->category->slug, $session->difficulty]) }}" class="secondary-btn" onclick="if(window.QuizSound) window.QuizSound.playClick();">
                Play Again
            </a>
            <a href="{{ route('home') }}" class="secondary-btn" onclick="if(window.QuizSound) window.QuizSound.playClick();">
                Dashboard
            </a>
        </div>
    @endif
</div>

<!-- Detailed Question Review Section -->
<div class="review-section">
    <h2 class="dashboard-title" style="margin-bottom: 1.5rem;">
        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
        Question Review
    </h2>

    @foreach($session->category->questions as $index => $question)
        @if($question->difficulty === $session->difficulty)
            <div class="review-card glass-panel">
                <div class="review-q-header">
                    <h3 style="font-size: 1.15rem; font-weight:700; flex:1; margin-right:1rem;">
                        Q{{ $index + 1 }}. {{ $question->question_text }}
                    </h3>
                    <span class="review-difficulty {{ $question->difficulty }}">{{ $question->difficulty }}</span>
                </div>

                <div class="options-container" style="pointer-events: none; margin-bottom:1rem;">
                    @foreach($question->options as $optIdx => $option)
                        @php
                            $optBadges = ['A', 'B', 'C', 'D'];
                        @endphp
                        <div class="option-card {{ $option->is_correct ? 'correct' : '' }}">
                            <div class="option-badge">{{ $optBadges[$optIdx] }}</div>
                            <div class="option-text">{{ $option->option_text }}</div>
                        </div>
                    @endforeach
                </div>

                @if($question->explanation)
                    <div class="explanation-card" style="margin-top: 1.5rem; background: rgba(255,255,255,0.01);">
                        <strong>Explanation:</strong>
                        <p style="margin-top:0.4rem; color:var(--text-secondary); font-size:0.92rem; line-height:1.4;">{{ $question->explanation }}</p>
                    </div>
                @endif
            </div>
        @endif
    @endforeach
</div>

@if($accuracy >= 70)
    <!-- Lucky Spin Reward Modal -->
    <div class="reward-modal-overlay" id="reward-modal">
        <div class="reward-modal glass-panel">
            <div class="reward-prize-icon" id="modal-prize-icon">🏆</div>
            <h2 class="form-title" style="margin-bottom: 0.75rem;">Reward Claimed!</h2>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem; font-size: 1.05rem;">
                Congratulations! You successfully claimed: <strong id="modal-prize-text" style="color: var(--primary);">Something Awesome</strong>
            </p>
            <button class="primary-btn" onclick="closeRewardModal()">
                Awesome!
            </button>
        </div>
    </div>

    <!-- Script to handle Spin Wheel logic -->
    <script>
        const prizes = [
            { text: "100 Gold 🪙", icon: "🪙", color: "#818cf8" },
            { text: "Double XP ⚡", icon: "⚡", color: "#d946ef" },
            { text: "Try Again 🍀", icon: "🍀", color: "#4b5563" },
            { text: "Jackpot 💎", icon: "💎", color: "#fbbf24" },
            { text: "Mystery Box 🎁", icon: "🎁", color: "#ec4899" },
            { text: "Lucky Badge 🏅", icon: "🏅", color: "#10b981" }
        ];

        let hasSpun = false;

        function startLuckySpin() {
            if (hasSpun) return;
            hasSpun = true;

            const spinBtn = document.getElementById('spin-btn');
            const wheel = document.getElementById('spin-wheel');
            if (!spinBtn || !wheel) return;

            // Disable button
            spinBtn.disabled = true;
            spinBtn.innerText = "Spinning...";
            spinBtn.style.opacity = "0.6";

            // Random prize selection
            const prizeIdx = Math.floor(Math.random() * prizes.length);
            const selectedPrize = prizes[prizeIdx];

            // 5 full spins (1800 deg) + angle to target sector
            // Sector 1: 0-60, center 30. To reach top, needs to rotate 330 deg.
            // Formula: degrees = 1800 + (360 - (prizeIdx * 60 + 30))
            const targetRotation = 1800 + (360 - ((prizeIdx * 60) + 30));

            // Spin transition
            wheel.style.transform = `rotate(${targetRotation}deg)`;

            // Ticking sound during rotation
            let currentRotation = 0;
            const duration = 4000;
            const start = performance.now();

            function playTicks(now) {
                const elapsed = now - start;
                if (elapsed < duration) {
                    const progress = elapsed / duration;
                    const easedProgress = 1 - Math.pow(1 - progress, 3); // easeOutCubic
                    const currentAngle = easedProgress * targetRotation;

                    // Play tick on boundary cross (every 60 degrees)
                    if (Math.floor(currentAngle / 60) > Math.floor(currentRotation / 60)) {
                        if (window.QuizSound) {
                            window.QuizSound.playTone(800, 'sine', 0.03, 0.08);
                        }
                    }
                    currentRotation = currentAngle;
                    requestAnimationFrame(playTicks);
                }
            }
            requestAnimationFrame(playTicks);

            // Finish spin
            setTimeout(() => {
                // Play victory sound
                if (window.QuizSound) {
                    window.QuizSound.playVictory();
                }

                // Show reward modal
                document.getElementById('modal-prize-icon').innerText = selectedPrize.icon;
                document.getElementById('modal-prize-text').innerText = selectedPrize.text;
                
                const overlay = document.getElementById('reward-modal');
                overlay.classList.add('active');

                // Trigger confetti again!
                if (typeof ConfettiEffect !== 'undefined') {
                    const extraConfetti = new ConfettiEffect();
                    extraConfetti.spawn(100);
                } else {
                    // Fallback to reload/search element
                    const canvas = document.getElementById('confetti-canvas');
                    if (canvas && window.innerWidth) {
                        const ctx = canvas.getContext('2d');
                        ctx.clearRect(0,0, canvas.width, canvas.height);
                    }
                }

                spinBtn.innerText = `Claimed: ${selectedPrize.text}`;
            }, 4100);
        }

        function closeRewardModal() {
            const overlay = document.getElementById('reward-modal');
            if (overlay) {
                overlay.classList.remove('active');
            }
            if (window.QuizSound) {
                window.QuizSound.playTone(523.25, 'sine', 0.12, 0.15); // tap sound
            }
        }
    </script>
@endif
@endsection
