@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">Student Details</h1>
        <p class="mt-1 text-sm text-gray-500">View complete information about this student.</p>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
            <h2 class="font-semibold text-gray-800">Student Information</h2>
        </div>

        <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">

            <div>
                <p class="text-sm font-medium text-gray-500">Full Name</p>
                <p class="mt-1 font-semibold text-gray-800">{{ $student->name }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Email Address</p>
                <p class="mt-1 break-all text-gray-800">{{ $student->email }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Phone</p>
                <p class="mt-1 text-gray-800">{{ $student->phone ?: 'Not provided' }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Date of Birth</p>
                <p class="mt-1 text-gray-800">{{ $student->date_of_birth ?: 'Not provided' }}</p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-sm font-medium text-gray-500">Address</p>
                <p class="mt-1 whitespace-pre-line text-gray-800">{{ $student->address ?: 'Not provided' }}</p>
            </div>

        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4 sm:flex-row sm:justify-end">

            <a href="{{ route('students.index') }}"
               class="rounded-md border border-gray-300 bg-white px-5 py-2 text-center font-medium text-gray-700 hover:bg-gray-100">
                Back to Students
            </a>

            <a href="{{ route('students.edit', $student) }}"
               class="rounded-md bg-blue-600 px-5 py-2 text-center font-medium text-white hover:bg-blue-700">
                Edit Student
            </a>

        </div>
    </div>
</div>
@endsection