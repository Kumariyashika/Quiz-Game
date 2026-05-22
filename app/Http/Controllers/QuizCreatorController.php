<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Question;
use App\Models\Option;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QuizCreatorController extends Controller
{
    public function showCreator()
    {
        $categories = Category::all();
        return view('creator', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
            'icon' => 'required|string|in:code,planet,monument,popcorn,bulb,book,trophy'
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'icon' => $request->icon
        ]);

        return redirect()->back()->with('success', 'Category created successfully!');
    }

    public function storeQuestion(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'difficulty' => 'required|string|in:easy,medium,hard',
            'question_text' => 'required|string',
            'explanation' => 'nullable|string',
            'options' => 'required|array|min:2|max:4',
            'options.*' => 'required|string|max:255',
            'correct_option' => 'required|integer|min:0|max:3'
        ]);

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

        return redirect()->back()->with('success', 'Question created successfully!');
    }
}
