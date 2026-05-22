<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Question;
use App\Models\Option;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminQuestionController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $query = Question::with(['category', 'options']);

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by difficulty
        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }

        // Search text
        if ($request->filled('search')) {
            $query->where('question_text', 'like', '%' . $request->search . '%');
        }

        $questions = $query->latest()->paginate(15)->withQueryString();

        return view('admin.questions.index', compact('questions', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.questions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'difficulty' => 'required|string|in:easy,medium,hard',
            'question_text' => 'required|string',
            'explanation' => 'nullable|string',
            'options' => 'required|array|min:4|max:4',
            'options.*' => 'required|string|max:255',
            'correct_option' => 'required|integer|min:0|max:3'
        ]);

        DB::transaction(function () use ($request) {
            $question = Question::create([
                'category_id' => $request->category_id,
                'question_text' => $request->question_text,
                'explanation' => $request->explanation,
                'difficulty' => $request->difficulty
            ]);

            foreach ($request->options as $index => $optionText) {
                Option::create([
                    'question_id' => $question->id,
                    'option_text' => $optionText,
                    'is_correct' => $index == $request->correct_option
                ]);
            }
        });

        return redirect()->route('admin.questions.index')->with('success', 'Question created successfully!');
    }

    public function edit(Question $question)
    {
        $question->load('options');
        $categories = Category::all();
        return view('admin.questions.edit', compact('question', 'categories'));
    }

    public function update(Request $request, Question $question)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'difficulty' => 'required|string|in:easy,medium,hard',
            'question_text' => 'required|string',
            'explanation' => 'nullable|string',
            'options' => 'required|array|min:4|max:4',
            'options.*' => 'required|string|max:255',
            'correct_option' => 'required|integer|min:0|max:3'
        ]);

        DB::transaction(function () use ($request, $question) {
            $question->update([
                'category_id' => $request->category_id,
                'question_text' => $request->question_text,
                'explanation' => $request->explanation,
                'difficulty' => $request->difficulty
            ]);

            // Recreate options cleanly
            $question->options()->delete();

            foreach ($request->options as $index => $optionText) {
                Option::create([
                    'question_id' => $question->id,
                    'option_text' => $optionText,
                    'is_correct' => $index == $request->correct_option
                ]);
            }
        });

        return redirect()->route('admin.questions.index')->with('success', 'Question updated successfully!');
    }

    public function destroy(Question $question)
    {
        $question->delete();
        return redirect()->route('admin.questions.index')->with('success', 'Question deleted successfully!');
    }
}
