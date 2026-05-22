<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuizCreatorController;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Auth-Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/', [QuizController::class, 'index'])->name('home');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/quiz/{category:slug}/{difficulty}', [QuizController::class, 'startQuiz'])->name('quiz.play');
    Route::get('/quiz/result/{session}', [QuizController::class, 'showResult'])->name('quiz.result');

    // API Routes for Gameplay
    Route::get('/api/quiz/{category:slug}/{difficulty}/questions', [QuizController::class, 'getQuestions']);
    Route::post('/api/quiz/submit', [QuizController::class, 'submitQuiz']);

    // Creator Routes
    Route::get('/creator', [QuizCreatorController::class, 'showCreator'])->name('creator');
    Route::post('/creator/category', [QuizCreatorController::class, 'storeCategory'])->name('category.store');
    Route::post('/creator/question', [QuizCreatorController::class, 'storeQuestion'])->name('question.store');

    // Admin Group
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('dashboard');
        
        // Categories CRUD
        Route::resource('categories', \App\Http\Controllers\Admin\AdminCategoryController::class)->except(['show']);
        
        // Questions CRUD
        Route::resource('questions', \App\Http\Controllers\Admin\AdminQuestionController::class)->except(['show']);
        
        // Users Management
        Route::get('users', [\App\Http\Controllers\Admin\AdminUserController::class, 'index'])->name('users.index');
        Route::post('users/{user}/toggle-admin', [\App\Http\Controllers\Admin\AdminUserController::class, 'toggleAdmin'])->name('users.toggle-admin');
        Route::delete('users/{user}', [\App\Http\Controllers\Admin\AdminUserController::class, 'destroy'])->name('users.destroy');
        
        // Play Sessions History
        Route::get('sessions', [\App\Http\Controllers\Admin\AdminSessionController::class, 'index'])->name('sessions.index');
    });
});
