@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Quiz & Survey List</h2>
    <a href="{{ route('quizzes-surveys.create') }}" class="btn btn-primary mb-3">Add New</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Type</th>
                <th>Publish At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->title }}</td>
                <td>{{ $item->type }}</td>
                <td>{{ $item->publish_at }}</td>
                <td>
                    <a href="{{ route('quizzes-surveys.show', $item->id) }}" class="btn btn-info btn-sm">Show</a>
                    <a href="{{ route('quizzes-surveys.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('quizzes-surveys.destroy', $item->id) }}" method="POST" style="display:inline-block;">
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