<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Question;
use App\Models\QuizSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('questions')->get();
        $user = Auth::user();

        // Get user's recent sessions
        $recentSessions = QuizSession::with('category')
            ->where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        // Compute global leaderboard (Top 10 users by total score)
        $leaderboard = QuizSession::with('user', 'category')
            ->select('user_id', 'category_id', 'difficulty', \DB::raw('MAX(score) as max_score'), \DB::raw('MAX(completed_at) as completed_at'))
            ->groupBy('user_id', 'category_id', 'difficulty')
            ->orderBy('max_score', 'desc')
            ->limit(10)
            ->get();

        return view('home', compact('categories', 'recentSessions', 'leaderboard'));
    }

    public function startQuiz(Category $category, $difficulty)
    {
        return view('quiz', compact('category', 'difficulty'));
    }

    public function getQuestions(Category $category, $difficulty)
    {
        $questions = Question::with(['options' => function($query) {
                // Shuffle options for better interactivity
                $query->inRandomOrder();
            }])
            ->where('category_id', $category->id)
            ->where('difficulty', $difficulty)
            ->inRandomOrder() // Randomize questions order
            ->get();

        return response()->json([
            'category' => $category,
            'difficulty' => $difficulty,
            'questions' => $questions
        ]);
    }

    public function submitQuiz(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'difficulty' => 'required|string',
            'score' => 'required|integer',
            'total_questions' => 'required|integer',
        ]);

        $session = QuizSession::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'difficulty' => $request->difficulty,
            'score' => $request->score,
            'total_questions' => $request->total_questions,
            'completed_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'session_id' => $session->id
        ]);
    }

    public function showResult(QuizSession $session)
    {
        // Prevent users from viewing other users' results
        if ($session->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $session->load(['category', 'category.questions.options']);

        // Calculate statistics
        $accuracy = $session->total_questions > 0 
            ? round(($session->score / $session->total_questions) * 100) 
            : 0;

        return view('quiz.result', compact('session', 'accuracy'));
    }
}
