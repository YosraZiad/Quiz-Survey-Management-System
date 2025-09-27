<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Answer;
use App\Models\Question;

class AnswerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
           $answers = Answer::with('question')->get();
           return view('answers.index', compact('answers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
           $questions = Question::all();
           return view('answers.create', compact('questions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
           $data = $request->validate([
              'question_id' => 'required|exists:questions,id',
              'user_id' => 'nullable|integer',
              'answer_text' => 'required|string',
           ]);
           Answer::create($data);
           return redirect()->route('answers.index')->with('success', 'Answer created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
           $answer = Answer::with('question')->findOrFail($id);
           return view('answers.show', compact('answer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
           $answer = Answer::findOrFail($id);
           $questions = Question::all();
           return view('answers.edit', compact('answer', 'questions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
           $data = $request->validate([
              'question_id' => 'required|exists:questions,id',
              'user_id' => 'nullable|integer',
              'answer_text' => 'required|string',
           ]);
           $answer = Answer::findOrFail($id);
           $answer->update($data);
           return redirect()->route('answers.index')->with('success', 'Answer updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
           $answer = Answer::findOrFail($id);
           $answer->delete();
           return redirect()->route('answers.index')->with('success', 'Answer deleted successfully');
    }
}
