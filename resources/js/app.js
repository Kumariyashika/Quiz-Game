/**
 * Antigravity Premium Quiz App Client Scripts
 */

// --- 1. Sound Synthesis Engine (Web Audio API) ---
class SoundEngine {
    constructor() {
        this.ctx = null;
        this.isMuted = localStorage.getItem('quiz_muted') === 'true';
        this.updateBtnState();
    }

    init() {
        if (!this.ctx) {
            this.ctx = new (window.AudioContext || window.webkitAudioContext)();
        }
        if (this.ctx.state === 'suspended') {
            this.ctx.resume();
        }
    }

    toggleMute() {
        this.isMuted = !this.isMuted;
        localStorage.setItem('quiz_muted', this.isMuted);
        this.updateBtnState();
        this.playClick();
    }

    updateBtnState() {
        const btn = document.getElementById('audio-toggle-btn');
        if (btn) {
            btn.innerHTML = this.isMuted 
                ? `<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 5L6 9H2v6h4l5 4V5zM23 9l-6 6M17 9l6 6"/></svg>` 
                : `<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 5L6 9H2v6h4l5 4V5zM19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>`;
        }
    }

    playTone(frequency, type, duration, gainStart, gainEnd = 0.001) {
        if (this.isMuted) return;
        this.init();

        const osc = this.ctx.createOscillator();
        const gainNode = this.ctx.createGain();

        osc.type = type;
        osc.frequency.setValueAtTime(frequency, this.ctx.currentTime);
        
        gainNode.gain.setValueAtTime(gainStart, this.ctx.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(gainEnd, this.ctx.currentTime + duration);

        osc.connect(gainNode);
        gainNode.connect(this.ctx.destination);

        osc.start();
        osc.stop(this.ctx.currentTime + duration);
    }

    playClick() {
        this.playTone(800, 'sine', 0.08, 0.2);
    }

    playCorrect() {
        // Harmonies
        setTimeout(() => this.playTone(523.25, 'sine', 0.15, 0.2), 0); // C5
        setTimeout(() => this.playTone(659.25, 'sine', 0.25, 0.2), 80); // E5
    }

    playIncorrect() {
        // Double detuned low wave
        setTimeout(() => this.playTone(180, 'triangle', 0.3, 0.3), 0);
        setTimeout(() => this.playTone(176, 'triangle', 0.3, 0.3), 10);
    }

    playLogin() {
        setTimeout(() => this.playTone(392.00, 'sine', 0.12, 0.15), 0);   // G4
        setTimeout(() => this.playTone(523.25, 'sine', 0.12, 0.15), 100); // C5
        setTimeout(() => this.playTone(659.25, 'sine', 0.12, 0.15), 200); // E5
        setTimeout(() => this.playTone(783.99, 'sine', 0.30, 0.2), 300);  // G5
    }

    playVictory() {
        const chord = [261.63, 329.63, 392.00, 523.25]; // C major chord
        chord.forEach((freq, idx) => {
            setTimeout(() => this.playTone(freq, 'sine', 0.8, 0.15), idx * 80);
        });
        setTimeout(() => {
            this.playTone(523.25, 'sine', 0.6, 0.2);
            this.playTone(659.25, 'sine', 0.6, 0.2);
        }, 320);
    }
}

const sound = new SoundEngine();
window.QuizSound = sound;

// --- 2. Canvas Confetti System ---
class ConfettiEffect {
    constructor() {
        this.canvas = document.getElementById('confetti-canvas');
        if (!this.canvas) return;
        
        this.ctx = this.canvas.getContext('2d');
        this.particles = [];
        this.colors = ['#818cf8', '#d946ef', '#34d399', '#fbbf24', '#f87171', '#38bdf8'];
        this.isActive = false;

        window.addEventListener('resize', () => this.resizeCanvas());
        this.resizeCanvas();
    }

    resizeCanvas() {
        if (!this.canvas) return;
        this.canvas.width = window.innerWidth;
        this.canvas.height = window.innerHeight;
    }

    spawn(count = 150) {
        if (!this.canvas) return;
        this.resizeCanvas();
        this.particles = [];
        
        for (let i = 0; i < count; i++) {
            this.particles.push({
                x: Math.random() * this.canvas.width,
                y: Math.random() * -this.canvas.height - 20,
                size: Math.random() * 8 + 6,
                color: this.colors[Math.floor(Math.random() * this.colors.length)],
                speedX: Math.random() * 4 - 2,
                speedY: Math.random() * 5 + 4,
                rotation: Math.random() * 360,
                rotationSpeed: Math.random() * 4 - 2
            });
        }

        if (!this.isActive) {
            this.isActive = true;
            this.tick();
        }
    }

    tick() {
        if (!this.isActive || !this.canvas) return;

        this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);

        let activeCount = 0;
        this.particles.forEach(p => {
            p.y += p.speedY;
            p.x += p.speedX;
            p.rotation += p.rotationSpeed;

            if (p.y < this.canvas.height + 20) {
                activeCount++;
                this.ctx.save();
                this.ctx.translate(p.x, p.y);
                this.ctx.rotate((p.rotation * Math.PI) / 180);
                this.ctx.fillStyle = p.color;
                
                // Draw square confetti
                this.ctx.fillRect(-p.size / 2, -p.size / 2, p.size, p.size);
                this.ctx.restore();
            }
        });

        if (activeCount > 0) {
            requestAnimationFrame(() => this.tick());
        } else {
            this.isActive = false;
        }
    }
}

// --- 3. Client State & Routing Logic ---
document.addEventListener('DOMContentLoaded', () => {
    // A. Theme Switcher initialization
    const themeToggle = document.getElementById('theme-toggle-btn');
    const getSavedTheme = () => localStorage.getItem('quiz_theme') || 'dark';
    
    const applyTheme = (theme) => {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('quiz_theme', theme);
        
        if (themeToggle) {
            themeToggle.innerHTML = theme === 'light'
                ? `<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>`
                : `<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-11.314l.707.707m11.314 11.314l.707-.707M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10z"/></svg>`;
        }
    };

    applyTheme(getSavedTheme());

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const nextTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            applyTheme(nextTheme);
            sound.playClick();
        });
    }

    // B. Sound Button Toggle
    const soundToggle = document.getElementById('audio-toggle-btn');
    if (soundToggle) {
        soundToggle.addEventListener('click', () => sound.toggleMute());
    }

    // C. Auto-play startup/welcome chime
    if (document.body.dataset.loginSound === 'true') {
        setTimeout(() => sound.playLogin(), 400);
    }

    // D. Confetti activation on results
    if (document.body.dataset.playConfetti === 'true') {
        const confetti = new ConfettiEffect();
        setTimeout(() => {
            sound.playVictory();
            confetti.spawn();
        }, 500);
    }

    // E. Tab switcher for Quiz Creator Dashboard
    const tabBtns = document.querySelectorAll('.tab-btn');
    const creatorPanels = document.querySelectorAll('.creator-panel');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            sound.playClick();
            tabBtns.forEach(b => b.classList.remove('active'));
            creatorPanels.forEach(p => p.classList.remove('active'));

            btn.classList.add('active');
            const targetId = btn.dataset.tab;
            const targetPanel = document.getElementById(`${targetId}-panel`);
            if (targetPanel) {
                targetPanel.classList.add('active');
            }
        });
    });

    // F. Quiz Player Engine
    const quizBoard = document.getElementById('interactive-quiz-board');
    if (quizBoard) {
        const categorySlug = quizBoard.dataset.category;
        const difficulty = quizBoard.dataset.difficulty;

        let questions = [];
        let currentIndex = 0;
        let score = 0;
        let timer = null;
        let timeLeft = 20; // 20 seconds per question
        const totalDuration = 20;

        const loadQuestions = async () => {
            try {
                const response = await fetch(`/api/quiz/${categorySlug}/${difficulty}/questions`);
                const data = await response.json();
                questions = data.questions;

                if (questions.length === 0) {
                    renderEmptyState();
                } else {
                    renderQuestion();
                }
            } catch (err) {
                console.error("Error loading questions:", err);
                quizBoard.innerHTML = `<div class="question-area glass-panel text-center">
                    <h2>Failed to load questions</h2>
                    <p style="margin: 1rem 0;">Please check your server settings or try reloading.</p>
                    <a href="/" class="primary-btn" style="display:inline-block; max-width:200px;">Back to Home</a>
                </div>`;
            }
        };

        const renderEmptyState = () => {
            quizBoard.innerHTML = `<div class="question-area glass-panel text-center" style="text-align:center;">
                <h2>No Questions Found</h2>
                <p style="margin: 1rem 0; color: var(--text-secondary);">This category does not have questions for <strong>${difficulty}</strong> difficulty yet.</p>
                <div style="display:flex; justify-content:center; gap: 1rem; margin-top:2rem;">
                    <a href="/creator" class="primary-btn" style="max-width:200px;">Create Questions</a>
                    <a href="/" class="secondary-btn" style="max-width:200px;">Back to Home</a>
                </div>
            </div>`;
        };

        const renderQuestion = () => {
            const question = questions[currentIndex];
            
            // 1. Reset timer variables
            clearInterval(timer);
            timeLeft = totalDuration;
            updateTimerUI();

            // 2. Start progress fill
            const progressPercent = (currentIndex / questions.length) * 100;
            document.getElementById('progress-bar').style.width = `${progressPercent}%`;
            document.getElementById('progress-text').innerText = `Question ${currentIndex + 1} of ${questions.length}`;

            // 3. Question panel template
            let optionsHTML = '';
            const badges = ['A', 'B', 'C', 'D'];
            question.options.forEach((opt, idx) => {
                optionsHTML += `
                    <div class="option-card" data-index="${idx}" data-correct="${opt.is_correct ? 'true' : 'false'}">
                        <div class="option-badge">${badges[idx]}</div>
                        <div class="option-text">${escapeHtml(opt.option_text)}</div>
                    </div>
                `;
            });

            quizBoard.innerHTML = `
                <div class="question-area glass-panel">
                    <h2 class="question-text">${escapeHtml(question.question_text)}</h2>
                    <div class="options-container">
                        ${optionsHTML}
                    </div>
                    <div id="explanation-container"></div>
                    <div class="action-row" style="margin-top: 2rem; display:none;" id="next-action-row">
                        <button class="primary-btn" id="next-question-btn">
                            ${currentIndex === questions.length - 1 ? 'Finish Quiz' : 'Next Question'}
                        </button>
                    </div>
                </div>
            `;

            // 4. Attach option select handlers
            const optionCards = quizBoard.querySelectorAll('.option-card');
            optionCards.forEach(card => {
                card.addEventListener('click', () => selectAnswer(card, optionCards));
            });

            // 5. Start timer ticking
            startTimer(optionCards);
        };

        const startTimer = (optionCards) => {
            timer = setInterval(() => {
                timeLeft--;
                updateTimerUI();

                if (timeLeft <= 0) {
                    clearInterval(timer);
                    // Time out - show answer but no score update
                    handleTimeout(optionCards);
                }
            }, 1000);
        };

        const updateTimerUI = () => {
            const circle = document.getElementById('timer-circle');
            const label = document.getElementById('timer-value');
            if (!circle || !label) return;

            label.innerText = timeLeft;

            // Calculate SVG dashoffset (perimeter is 2 * pi * r = 2 * 3.14159 * 28 = 176)
            const circumference = 176;
            const offset = circumference - (timeLeft / totalDuration) * circumference;
            circle.style.strokeDashoffset = offset;

            // Warn if under 5 seconds
            if (timeLeft <= 5) {
                circle.classList.add('timer-urgent');
                label.style.color = 'var(--danger)';
            } else {
                circle.classList.remove('timer-urgent');
                label.style.color = 'var(--text-primary)';
            }
        };

        const selectAnswer = (selectedCard, allCards) => {
            // Lock further selections
            clearInterval(timer);
            allCards.forEach(c => c.style.pointerEvents = 'none');

            const isCorrect = selectedCard.dataset.correct === 'true';
            
            if (isCorrect) {
                selectedCard.classList.add('correct');
                sound.playCorrect();
                score++;
            } else {
                selectedCard.classList.add('incorrect');
                sound.playIncorrect();
                // Highlight correct one
                allCards.forEach(c => {
                    if (c.dataset.correct === 'true') {
                        c.classList.add('correct');
                    }
                });
            }

            revealExplanation();
        };

        const handleTimeout = (allCards) => {
            allCards.forEach(c => c.style.pointerEvents = 'none');
            sound.playIncorrect();
            
            // Highlight the correct option
            allCards.forEach(c => {
                if (c.dataset.correct === 'true') {
                    c.classList.add('correct');
                }
            });

            revealExplanation();
        };

        const revealExplanation = () => {
            const question = questions[currentIndex];
            if (question.explanation) {
                const expBox = document.getElementById('explanation-container');
                if (expBox) {
                    expBox.innerHTML = `
                        <div class="explanation-card">
                            <strong>Explanation:</strong>
                            <p style="margin-top: 0.5rem; line-height: 1.5; color: var(--text-secondary);">${escapeHtml(question.explanation)}</p>
                        </div>
                    `;
                }
            }

            const nextRow = document.getElementById('next-action-row');
            if (nextRow) {
                nextRow.style.display = 'flex';
                const nextBtn = document.getElementById('next-question-btn');
                nextBtn.addEventListener('click', () => {
                    sound.playClick();
                    nextQuestion();
                });
            }
        };

        const nextQuestion = () => {
            currentIndex++;
            if (currentIndex < questions.length) {
                renderQuestion();
            } else {
                submitFinalResults();
            }
        };

        const submitFinalResults = async () => {
            quizBoard.innerHTML = `<div class="question-area glass-panel text-center" style="text-align:center;">
                <h2 class="form-title">Calculating Score...</h2>
                <div class="progress-track" style="max-width:300px; margin: 1.5rem auto;">
                    <div class="progress-fill" style="width:100%; animation: pulse 1s infinite alternate;"></div>
                </div>
            </div>`;

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const response = await fetch('/api/quiz/submit', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        category_id: quizBoard.dataset.categoryId,
                        difficulty: difficulty,
                        score: score,
                        total_questions: questions.length
                    })
                });

                const data = await response.json();
                if (data.success) {
                    // Redirect to results view
                    window.location.href = `/quiz/result/${data.session_id}`;
                }
            } catch (err) {
                console.error("Error submitting quiz:", err);
            }
        };

        const escapeHtml = (unsafe) => {
            if (!unsafe) return '';
            return unsafe
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        };

        // Initialize quiz load
        loadQuestions();
    }
});
