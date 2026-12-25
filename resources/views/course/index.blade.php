@extends('layouts.app')

@section('title', 'Course Management')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Course Management</h1>
            <p class="mt-1 text-sm text-gray-500">Manage all available courses.</p>
        </div>

        <a href="/courses/create"
           class="inline-flex items-center justify-center rounded-md bg-blue-600 px-5 py-2.5 font-medium text-white hover:bg-blue-700">
            + Add New Course
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-md border border-green-200 bg-green-50 px-4 py-3 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                    <tr>
                        <th class="px-5 py-4">ID</th>
                        <th class="px-5 py-4">Name</th>
                        <th class="px-5 py-4">Duration</th>
                        <th class="px-5 py-4">Fee</th>
                        <th class="px-5 py-4">Difficulty</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4 text-gray-600">{{ $course->id }}</td>
                            <td class="px-5 py-4 font-medium text-gray-800">{{ $course->name }}</td>
                            <td class="px-5 py-4 text-gray-600">{{ $course->duration }} weeks</td>
                            <td class="px-5 py-4 text-gray-600">{{ $course->fee }}</td>
                            <td class="px-5 py-4 text-gray-600">{{ $course->difficulty }}</td>

                            <td class="px-5 py-4">
                                @if ($course->is_active)
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <a href="/courses/{{ $course->id }}"
                                       class="font-medium text-blue-600 hover:text-blue-800">
                                        View
                                    </a>

                                    <a href="/courses/{{ $course->id }}/edit"
                                       class="font-medium text-indigo-600 hover:text-indigo-800">
                                        Edit
                                    </a>

                                    <form action="/courses/{{ $course->id }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this course?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="font-medium text-red-600 hover:text-red-800">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection