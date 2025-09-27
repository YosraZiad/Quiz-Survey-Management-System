<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QuizSurvey;

class QuizSurveyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
           $items = QuizSurvey::all();
           return view('quizzes_surveys.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
           return view('quizzes_surveys.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
           $data = $request->validate([
              'title' => 'required|string|max:255',
              'type' => 'required|in:quiz,survey',
              'description' => 'nullable|string',
              'publish_at' => 'nullable|date',
              'created_by' => 'nullable|integer',
           ]);
           QuizSurvey::create($data);
           return redirect()->route('quizzes-surveys.index')->with('success', 'Created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
           $item = QuizSurvey::findOrFail($id);
           return view('quizzes_surveys.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
           $item = QuizSurvey::findOrFail($id);
           return view('quizzes_surveys.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
           $data = $request->validate([
              'title' => 'required|string|max:255',
              'type' => 'required|in:quiz,survey',
              'description' => 'nullable|string',
              'publish_at' => 'nullable|date',
              'created_by' => 'nullable|integer',
           ]);
           $item = QuizSurvey::findOrFail($id);
           $item->update($data);
           return redirect()->route('quizzes-surveys.index')->with('success', 'Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
           $item = QuizSurvey::findOrFail($id);
           $item->delete();
           return redirect()->route('quizzes-surveys.index')->with('success', 'Deleted successfully');
    }
}
