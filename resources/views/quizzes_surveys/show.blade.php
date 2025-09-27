@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Quiz/Survey Details</h2>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $item->title }}</h5>
            <p class="card-text"><strong>Type:</strong> {{ $item->type }}</p>
            <p class="card-text"><strong>Description:</strong> {{ $item->description }}</p>
            <p class="card-text"><strong>Publish At:</strong> {{ $item->publish_at }}</p>
        </div>
    </div>
    <a href="{{ route('quizzes-surveys.index') }}" class="btn btn-secondary mt-3">Back to List</a>
</div>
@endsection