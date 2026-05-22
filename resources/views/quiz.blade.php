@extends('layouts.app')

@section('title', 'Playing Quiz - QuizVibe')

@section('content')
<div style="max-width: 800px; width:100%; margin: 0 auto;">
    
    <!-- Quiz Interface Header (Timer + Progress) -->
    <div class="quiz-header glass-panel" style="padding: 1.5rem 2rem; border-radius:15px; margin-bottom: 2rem;">
        <div class="quiz-progress-container">
            <div class="progress-info">
                <span style="font-weight:600; color:var(--text-primary);">{{ $category->name }}</span>
                <span id="progress-text" style="font-weight:500;">Loading Questions...</span>
            </div>
            <div class="progress-track">
                <div class="progress-fill" id="progress-bar"></div>
            </div>
        </div>

        <div class="quiz-timer-container" title="Time remaining for this question">
            <svg class="timer-svg" viewBox="0 0 60 60">
                <circle class="timer-circle-bg" cx="30" cy="30" r="28" />
                <circle class="timer-circle-fill" id="timer-circle" cx="30" cy="30" r="28" />
            </svg>
            <span class="timer-text" id="timer-value">20</span>
        </div>
    </div>

    <!-- Interactive Game Root -->
    <div id="interactive-quiz-board" 
         data-category="{{ $category->slug }}" 
         data-difficulty="{{ $difficulty }}" 
         data-category-id="{{ $category->id }}">
         
         <div class="question-area glass-panel" style="text-align: center; padding: 3rem;">
             <h2 class="form-title">Preparing Arena...</h2>
             <p style="margin-top: 1rem; color:var(--text-secondary);">Spinning up query nodes, loading dynamic media assets, and calibrating synthesized sound cards...</p>
         </div>
    </div>
</div>
@endsection
