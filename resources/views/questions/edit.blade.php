@extends('layouts.app')
@section('page-title', 'Edit Question')
@section('content')
<div class="container">
    <h2>Edit Question</h2>
    <form action="{{ route('questions.update', $question->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="quiz_survey_id" class="form-label">Quiz/Survey</label>
            <select name="quiz_survey_id" class="form-control" required>
                @foreach($quizzes as $quiz)
                    <option value="{{ $quiz->id }}" @if($question->quiz_survey_id == $quiz->id) selected @endif>{{ $quiz->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="text" class="form-label">Question Text</label>
            <input type="text" name="text" class="form-control" value="{{ $question->text }}" required>
        </div>
        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <select name="type" class="form-control" required>
                <option value="multiple_choice" @if($question->type=='multiple_choice') selected @endif>Multiple Choice</option>
                <option value="text" @if($question->type=='text') selected @endif>Text</option>
                <option value="boolean" @if($question->type=='boolean') selected @endif>True/False</option>
                <option value="rating" @if($question->type=='rating') selected @endif>Rating</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="options" class="form-label">Options (comma separated)</label>
            <input type="text" name="options" class="form-control" value="{{ $question->options }}">
        </div>
        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
@endsection