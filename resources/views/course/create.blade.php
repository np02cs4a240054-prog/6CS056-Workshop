
@extends('layouts.app')

@section('title', 'Create Course')

@section('content')

<div class="mx-auto max-w-3xl">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Create New Course
        </h1>
        <p class="mt-2 text-sm text-gray-500">
            Enter the details below to create a new course.
        </p>
    </div>

    <div class="rounded-lg bg-white p-6 shadow">

        <form action="{{ route('courses.store') }}" method="POST" class="space-y-5">
            @csrf

            <x-form-input
                label="Course Name"
                name="name"
                placeholder="Enter course name"
                required
            />

            <x-form-textarea
                label="Description"
                name="description"
                rows="4"
                placeholder="Enter course description"
            />

            <x-form-input
                label="Duration"
                name="duration"
                type="number"
                placeholder="Enter duration"
                min="1"
                required
            />

            <x-form-input
                label="Fee"
                name="fee"
                type="number"
                placeholder="Enter course fee"
                min="0"
                max="99999999.99"
                step="0.01"
                required
            />

            <x-form-select
                label="Difficulty"
                name="difficulty"
                required
            >
                <option value="">Select Difficulty</option>
                <option value="Easy" {{ old('difficulty') == 'Easy' ? 'selected' : '' }}>Easy</option>
                <option value="Medium" {{ old('difficulty') == 'Medium' ? 'selected' : '' }}>Medium</option>
                <option value="Hard" {{ old('difficulty') == 'Hard' ? 'selected' : '' }}>Hard</option>
            </x-form-select>

            <div>
                <label class="flex items-center gap-2 text-gray-700">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active') ? 'checked' : '' }}
                        class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    >
                    Active
                </label>
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button
                    type="submit"
                    class="rounded-md bg-blue-600 px-5 py-2 text-white hover:bg-blue-700"
                >
                    Create Course
                </button>

                <a
                    href="{{ route('courses.index') }}"
                    class="rounded-md bg-gray-200 px-5 py-2 text-gray-700 hover:bg-gray-300"
                >
                    Cancel
                </a>
            </div>

        </form>

    </div>

</div>

@endsection
