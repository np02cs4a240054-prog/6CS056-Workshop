
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<div class="mx-auto max-w-3xl">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Edit Course</h1>
        <p class="mt-2 text-sm text-gray-500">
            Update the course information using the form below.
        </p>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-700">
                Course Information
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Make the necessary changes to the course details.
            </p>
        </div>

        <div class="p-6">

            <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <x-form-input
                    label="Course Name"
                    name="name"
                    :value="$course->name"
                    required
                />

                <x-form-textarea
                    label="Description"
                    name="description"
                    rows="4"
                    :value="$course->description"
                />

                <x-form-input
                    label="Duration"
                    name="duration"
                    type="number"
                    :value="$course->duration"
                    min="1"
                    required
                />

                <x-form-input
                    label="Fee"
                    name="fee"
                    type="number"
                    :value="$course->fee"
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
                    <option value="Easy" {{ old('difficulty', $course->difficulty) == 'Easy' ? 'selected' : '' }}>Easy</option>
                    <option value="Medium" {{ old('difficulty', $course->difficulty) == 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="Hard" {{ old('difficulty', $course->difficulty) == 'Hard' ? 'selected' : '' }}>Hard</option>
                </x-form-select>

                <div class="flex flex-wrap gap-3 border-t border-gray-200 pt-5">
                    <button type="submit"
                        class="rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700">
                        Update Course
                    </button>

                    <a href="{{ route('courses.index') }}"
                        class="rounded-lg border border-gray-300 bg-white px-6 py-3 font-semibold text-gray-700 transition hover:bg-gray-100">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
