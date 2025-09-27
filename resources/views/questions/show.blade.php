@extends('layouts.app')
@section('page-title', 'Question Details')
@section('content')
<div class="container">
    <h2>Question Details</h2>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $question->text }}</h5>
            <p class="card-text"><strong>Quiz/Survey:</strong> {{ $question->quizSurvey->title ?? '-' }}</p>
            <p class="card-text"><strong>Type:</strong> {{ $question->type }}</p>
            <p class="card-text"><strong>Options:</strong> {{ $question->options }}</p>
        </div>
    </div>
    <a href="{{ route('questions.index') }}" class="btn btn-secondary mt-3">Back to List</a>
</div>
@endsection