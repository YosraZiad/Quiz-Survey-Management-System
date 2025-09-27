@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Edit Quiz/Survey</h2>
    <form action="{{ route('quizzes-surveys.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ $item->title }}" required>
        </div>
        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <select name="type" class="form-control" required>
                <option value="quiz" @if($item->type=='quiz') selected @endif>Quiz</option>
                <option value="survey" @if($item->type=='survey') selected @endif>Survey</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ $item->description }}</textarea>
        </div>
        <div class="mb-3">
            <label for="publish_at" class="form-label">Publish At</label>
            <input type="datetime-local" name="publish_at" class="form-control" value="{{ $item->publish_at }}">
        </div>
        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
@endsection