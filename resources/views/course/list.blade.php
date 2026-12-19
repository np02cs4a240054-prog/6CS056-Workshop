<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Courses</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-7xl mx-auto p-6">

    <h1 class="text-3xl font-bold mb-6">Courses</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('courses.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded inline-block mb-5">
        Create Course
    </a>

    <!-- Workshop 5: Search input -->
    <div class="mb-5">
        <label for="course-search" class="block font-semibold mb-2">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="border border-gray-300 rounded p-3 w-full"
        >
    </div>

    <div id="course-error"
         class="text-red-600 mb-4"
         role="alert"
         hidden>
    </div>

    <div class="overflow-x-auto bg-white rounded shadow">

        <table class="w-full text-left">

            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3">ID</th>
                    <th class="p-3">Name</th>
                    <th class="p-3">Duration</th>
                    <th class="p-3">Fee</th>
                    <th class="p-3">Difficulty</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results">

                @forelse($courses as $course)
                    <tr class="border-b">
                        <td class="p-3">{{ $course->id }}</td>
                        <td class="p-3">{{ $course->name }}</td>
                        <td class="p-3">{{ $course->duration }}</td>
                        <td class="p-3">Rs. {{ number_format($course->fee, 2) }}</td>
                        <td class="p-3">{{ $course->difficulty }}</td>

                        <td class="p-3">
                            <a href="{{ route('courses.show', $course) }}"
                               class="text-blue-600">View</a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="text-green-600 ml-2">Edit</a>

                            <form action="{{ route('courses.destroy', $course) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-red-600 ml-2">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center">
                            No courses found.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

</div>

<script>
const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');
const courseError = document.querySelector('#course-error');

let searchTimeout;
let courseController = null;

// Search courses using Fetch API
async function searchCourses(search) {

    // Cancel the previous request
    if (courseController) {
        courseController.abort();
    }

    // Create a new controller
    courseController = new AbortController();

    const params = new URLSearchParams({
        search: search
    });

    const url = `{{ route('courses.search') }}?${params.toString()}`;

    courseError.hidden = true;

    try {
        const response = await fetch(url, {
            headers: {
                'Accept': 'application/json'
            },
            signal: courseController.signal
        });

        if (!response.ok) {
            throw new Error('Unable to load courses. Server error.');
        }

        const courses = await response.json();

        courseResults.innerHTML = '';

        if (courses.length === 0) {
            courseResults.innerHTML = `
                <tr>
                    <td colspan="6" class="p-4 text-center">
                        No courses found.
                    </td>
                </tr>
            `;
            return;
        }

        courses.forEach(course => {
            courseResults.appendChild(buildTableRow(course));
        });

    } catch (error) {

        if (error.name === 'AbortError') {
            return;
        }

        courseError.textContent =
            'Something went wrong while searching courses. Please try again.';

        courseError.hidden = false;
    }
}

// Build a course table row
function buildTableRow(course) {

    const row = document.createElement('tr');
    row.className = 'border-b';

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).getAttribute('content');

    const values = [
        course.id,
        course.name,
        course.duration,
        'Rs. ' + Number(course.fee).toFixed(2),
        course.difficulty
    ];

    values.forEach(value => {
        const cell = document.createElement('td');
        cell.className = 'p-3';
        cell.textContent = value ?? '';
        row.appendChild(cell);
    });

    const actionCell = document.createElement('td');
    actionCell.className = 'p-3';

    const viewLink = document.createElement('a');
    viewLink.href = `/courses/${course.id}`;
    viewLink.textContent = 'View';
    viewLink.className = 'text-blue-600 mr-2';

    const editLink = document.createElement('a');
    editLink.href = `/courses/${course.id}/edit`;
    editLink.textContent = 'Edit';
    editLink.className = 'text-green-600 mr-2';

    const form = document.createElement('form');
    form.action = `/courses/${course.id}`;
    form.method = 'POST';
    form.className = 'inline';

    form.addEventListener('submit', function(event) {
        if (!confirm('Are you sure you want to delete this record?')) {
            event.preventDefault();
        }
    });

    const token = document.createElement('input');
    token.type = 'hidden';
    token.name = '_token';
    token.value = csrfToken;

    const method = document.createElement('input');
    method.type = 'hidden';
    method.name = '_method';
    method.value = 'DELETE';

    const deleteButton = document.createElement('button');
    deleteButton.type = 'submit';
    deleteButton.textContent = 'Delete';
    deleteButton.className = 'text-red-600';

    form.append(token, method, deleteButton);

    actionCell.append(viewLink, editLink, form);
    row.appendChild(actionCell);

    return row;
}

// Debounced search
searchInput.addEventListener('input', function() {

    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() => {
        searchCourses(this.value);
    }, 400);

});

</script>

</body>
</html>
