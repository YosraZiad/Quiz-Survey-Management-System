@extends('layouts.app')
@section('page-title', 'Questions')
@section('content')
<div class="container">
    <h2>Questions List</h2>
    <a href="{{ route('questions.create') }}" class="btn btn-primary mb-3">Add New Question</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Quiz/Survey</th>
                <th>Text</th>
                <th>Type</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($questions as $question)
            <tr>
                <td>{{ $question->id }}</td>
                <td>{{ $question->quizSurvey->title ?? '-' }}</td>
                <td>{{ $question->text }}</td>
                <td>{{ $question->type }}</td>
                <td>
                    <a href="{{ route('questions.show', $question->id) }}" class="btn btn-info btn-sm">Show</a>
                    <a href="{{ route('questions.edit', $question->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('questions.destroy', $question->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection