
@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

<div class="mx-auto max-w-3xl">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Edit Student</h1>
        <p class="mt-2 text-sm text-gray-500">
            Update the student's information using the form below.
        </p>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-700">
                Student Information
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Make the necessary changes to the details.
            </p>
        </div>

        <div class="p-6">

            <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <x-form-input
                    label="Name"
                    name="name"
                    :value="$student->name"
                    required
                />

                <x-form-input
                    label="Email"
                    name="email"
                    type="email"
                    :value="$student->email"
                    required
                />

                <x-form-input
                    label="Phone"
                    name="phone"
                    :value="$student->phone"
                />

                <x-form-textarea
                    label="Address"
                    name="address"
                    rows="3"
                    :value="$student->address"
                />

                <x-form-input
                    label="Date of Birth"
                    name="date_of_birth"
                    type="date"
                    :value="$student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('Y-m-d') : ''"
                />

                <div class="flex flex-wrap gap-3 border-t border-gray-200 pt-5">
                    <button type="submit"
                        class="rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700">
                        Update Student
                    </button>

                    <a href="{{ route('students.index') }}"
                        class="rounded-lg border border-gray-300 bg-white px-6 py-3 font-semibold text-gray-700 transition hover:bg-gray-100">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
