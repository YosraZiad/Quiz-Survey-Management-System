<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\QuizSurvey;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
           $questions = Question::with('quizSurvey')->get();
           return view('questions.index', compact('questions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
           $quizzes = QuizSurvey::all();
           return view('questions.create', compact('quizzes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
           $data = $request->validate([
              'quiz_survey_id' => 'required|exists:quizzes_surveys,id',
              'text' => 'required|string|max:255',
              'type' => 'required|string',
              'options' => 'nullable|string',
           ]);
           Question::create($data);
           return redirect()->route('questions.index')->with('success', 'Question created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
           $question = Question::with('quizSurvey')->findOrFail($id);
           return view('questions.show', compact('question'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
           $question = Question::findOrFail($id);
           $quizzes = QuizSurvey::all();
           return view('questions.edit', compact('question', 'quizzes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
           $data = $request->validate([
              'quiz_survey_id' => 'required|exists:quizzes_surveys,id',
              'text' => 'required|string|max:255',
              'type' => 'required|string',
              'options' => 'nullable|string',
           ]);
           $question = Question::findOrFail($id);
           $question->update($data);
           return redirect()->route('questions.index')->with('success', 'Question updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
           $question = Question::findOrFail($id);
           $question->delete();
           return redirect()->route('questions.index')->with('success', 'Question deleted successfully');
    }
}
