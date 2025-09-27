@extends('layouts.app')
@section('page-title', 'Add Question')
@section('content')
<div class="container">
    <h2>Add New Question</h2>
    <form action="{{ route('questions.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="quiz_survey_id" class="form-label">Quiz/Survey</label>
            <select name="quiz_survey_id" class="form-control" required>
                <option value="">Select...</option>
                @foreach($quizzes as $quiz)
                    <option value="{{ $quiz->id }}">{{ $quiz->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="text" class="form-label">Question Text</label>
            <input type="text" name="text" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <select name="type" class="form-control" required>
                <option value="multiple_choice">Multiple Choice</option>
                <option value="text">Text</option>
                <option value="boolean">True/False</option>
                <option value="rating">Rating</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="options" class="form-label">Options (comma separated)</label>
            <input type="text" name="options" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>
@endsection