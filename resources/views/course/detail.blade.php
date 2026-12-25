@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">Course Details</h1>
        <p class="mt-1 text-sm text-gray-500">View complete information about this course.</p>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
            <h2 class="font-semibold text-gray-800">Course Information</h2>
        </div>

        <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">

            <div>
                <p class="text-sm font-medium text-gray-500">Course Name</p>
                <p class="mt-1 font-semibold text-gray-800">{{ $course->name }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Duration</p>
                <p class="mt-1 text-gray-800">{{ $course->duration }} weeks</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Fee</p>
                <p class="mt-1 text-gray-800">{{ number_format($course->fee, 2) }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Difficulty</p>
                <p class="mt-1 text-gray-800">{{ $course->difficulty }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Status</p>
                <p class="mt-1">
                    @if ($course->is_active)
                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                            Active
                        </span>
                    @else
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                            Inactive
                        </span>
                    @endif
                </p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-sm font-medium text-gray-500">Description</p>
                <p class="mt-1 whitespace-pre-line text-gray-800">{{ $course->description ?: 'No description available.' }}</p>
            </div>

        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4 sm:flex-row sm:justify-end">

            <a href="{{ route('courses.index') }}"
               class="rounded-md border border-gray-300 bg-white px-5 py-2 text-center font-medium text-gray-700 hover:bg-gray-100">
                Back to Courses
            </a>

            <a href="{{ route('courses.edit', $course) }}"
               class="rounded-md bg-blue-600 px-5 py-2 text-center font-medium text-white hover:bg-blue-700">
                Edit Course
            </a>

        </div>
    </div>
</div>
@endsection