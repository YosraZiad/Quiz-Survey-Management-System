@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Add New Quiz/Survey</h2>
    <form action="{{ route('quizzes-surveys.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <select name="type" class="form-control" required>
                <option value="quiz">Quiz</option>
                <option value="survey">Survey</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label for="publish_at" class="form-label">Publish At</label>
            <input type="datetime-local" name="publish_at" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>
@endsection