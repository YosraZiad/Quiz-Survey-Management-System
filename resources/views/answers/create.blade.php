@extends('layouts.app')
@section('page-title', 'Add Answer')
@section('content')
<div class="container">
    <h2>Add New Answer</h2>
    <form action="{{ route('answers.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="question_id" class="form-label">Question</label>
            <select name="question_id" class="form-control" required>
                <option value="">Select...</option>
                @foreach($questions as $question)
                    <option value="{{ $question->id }}">{{ $question->text }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="user_id" class="form-label">User ID (optional)</label>
            <input type="number" name="user_id" class="form-control">
        </div>
        <div class="mb-3">
            <label for="answer_text" class="form-label">Answer Text</label>
            <input type="text" name="answer_text" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>
@endsection