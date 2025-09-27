@extends('layouts.app')
@section('page-title', 'Answer Details')
@section('content')
<div class="container">
    <h2>Answer Details</h2>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $answer->answer_text }}</h5>
            <p class="card-text"><strong>Question:</strong> {{ $answer->question->text ?? '-' }}</p>
            <p class="card-text"><strong>User ID:</strong> {{ $answer->user_id }}</p>
        </div>
    </div>
    <a href="{{ route('answers.index') }}" class="btn btn-secondary mt-3">Back to List</a>
</div>
@endsection