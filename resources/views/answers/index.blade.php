@extends('layouts.app')
@section('page-title', 'Answers')
@section('content')
<div class="container">
    <h2>Answers List</h2>
    <a href="{{ route('answers.create') }}" class="btn btn-primary mb-3">Add New Answer</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Question</th>
                <th>Answer Text</th>
                <th>User ID</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($answers as $answer)
            <tr>
                <td>{{ $answer->id }}</td>
                <td>{{ $answer->question->text ?? '-' }}</td>
                <td>{{ $answer->answer_text }}</td>
                <td>{{ $answer->user_id }}</td>
                <td>
                    <a href="{{ route('answers.show', $answer->id) }}" class="btn btn-info btn-sm">Show</a>
                    <a href="{{ route('answers.edit', $answer->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('answers.destroy', $answer->id) }}" method="POST" style="display:inline-block;">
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