
@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <h1>Add New Course</h1>

    @include('partials.errors')

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <label>Course Name</label>
        <input type="text" name="name" value="{{ old('name') }}">
        <br><br>

        <label>Description</label>
        <textarea name="description">{{ old('description') }}</textarea>
        <br><br>

        <label>Duration (weeks)</label>
        <input type="number" name="duration" value="{{ old('duration') }}">
        <br><br>

        <label>Fee</label>
        <input type="number" step="0.01" name="fee" value="{{ old('fee') }}">
        <br><br>

        <label>Difficulty</label>
        <select name="difficulty">
            <option value="">Select Difficulty</option>
            @foreach(['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}"
                    {{ old('difficulty') == $level ? 'selected' : '' }}>
                    {{ $level }}
                </option>
            @endforeach
        </select>
        <br><br>

        <input type="hidden" name="is_active" value="0">

        <label>
            <input type="checkbox" name="is_active" value="1"
                {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
            Active
        </label>

        <br><br>

        <button type="submit">Save Course</button>
        <a href="{{ route('courses.index') }}">Cancel</a>
    </form>
@endsection
