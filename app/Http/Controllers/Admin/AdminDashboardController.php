<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Question;
use App\Models\User;
use App\Models\QuizSession;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'categories' => Category::count(),
            'questions' => Question::count(),
            'sessions' => QuizSession::count(),
        ];

        // Fetch recent users
        $recentUsers = User::latest()->limit(5)->get();

        // Fetch recent quiz sessions
        $recentSessions = QuizSession::with(['user', 'category'])->latest()->limit(5)->get();

        // Count of questions by difficulty
        $questionsByDifficulty = Question::selectRaw('difficulty, count(*) as count')
            ->groupBy('difficulty')
            ->get()
            ->pluck('count', 'difficulty')
            ->toArray();

        // Merge defaults for difficulty types
        $questionsByDifficulty = array_merge([
            'easy' => 0,
            'medium' => 0,
            'hard' => 0
        ], $questionsByDifficulty);

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentSessions', 'questionsByDifficulty'));
    }
}
