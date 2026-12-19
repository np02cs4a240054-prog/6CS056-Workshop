
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create New Course</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Course Name</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Duration</label>
            <input type="number" name="duration" class="form-control"
                   value="{{ old('duration') }}" min="1" required>
        </div>

        <div class="mb-3">
            <label>Fee</label>
            <input type="number" name="fee" class="form-control"
                   value="{{ old('fee') }}" min="0" max="99999999.99"
                   step="0.01" required>
        </div>

        <div class="mb-3">
            <label>Difficulty</label>
            <select name="difficulty" class="form-control" required>
                <option value="">Select Difficulty</option>
                <option value="Easy">Easy</option>
                <option value="Medium">Medium</option>
                <option value="Hard">Hard</option>
            </select>
        </div>

        <div class="mb-3">
            <label>
                <input type="checkbox" name="is_active" value="1">
                Active
            </label>
        </div>

        <button type="submit" class="btn btn-primary">
            Create Course
        </button>
    </form>
</div>
@endsection
