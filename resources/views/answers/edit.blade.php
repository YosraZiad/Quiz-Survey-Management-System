@extends('layouts.app')
@section('page-title', 'Edit Answer')
@section('content')
<div class="container">
    <h2>Edit Answer</h2>
    <form action="{{ route('answers.update', $answer->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="question_id" class="form-label">Question</label>
            <select name="question_id" class="form-control" required>
                @foreach($questions as $question)
                    <option value="{{ $question->id }}" @if($answer->question_id == $question->id) selected @endif>{{ $question->text }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="user_id" class="form-label">User ID (optional)</label>
            <input type="number" name="user_id" class="form-control" value="{{ $answer->user_id }}">
        </div>
        <div class="mb-3">
            <label for="answer_text" class="form-label">Answer Text</label>
            <input type="text" name="answer_text" class="form-control" value="{{ $answer->answer_text }}" required>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
@endsection