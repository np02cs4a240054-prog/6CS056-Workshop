
@extends('layouts.app')

@section('title', 'Students')

@section('content')

    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Students</h1>

        <a href="{{ route('students.create') }}"
           class="inline-block rounded-md bg-blue-600 px-4 py-2 text-center text-white hover:bg-blue-700">
            Create New Student
        </a>
    </div>

    @include('partials.errors')

    <!-- Search -->
    <div class="mb-6 rounded-lg border border-gray-200 bg-white p-4 shadow-sm">

        <label for="student-search" class="mb-2 block font-medium text-gray-700">
            Search Students
        </label>

        <div class="flex flex-col gap-3 sm:flex-row">
            <input
                type="text"
                id="student-search"
                placeholder="Search by name or email"
                class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            >

            <button type="button" id="clear-search"
                    class="rounded-md bg-gray-200 px-4 py-2 text-gray-700 hover:bg-gray-300">
                Clear Search
            </button>
        </div>
    </div>

    <div id="student-error"
         class="mb-4 text-sm text-red-600"
         role="alert"></div>

    <!-- Students table -->
    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">

        <table class="w-full min-w-[900px] text-left text-sm">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="border-b px-4 py-3 font-semibold">ID</th>
                    <th class="border-b px-4 py-3 font-semibold">Name</th>
                    <th class="border-b px-4 py-3 font-semibold">Email</th>
                    <th class="border-b px-4 py-3 font-semibold">Phone</th>
                    <th class="border-b px-4 py-3 font-semibold">Address</th>
                    <th class="border-b px-4 py-3 font-semibold">Date of Birth</th>
                    <th class="border-b px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>

            <tbody id="student-results" class="text-gray-700">
                <!-- Student records are loaded using Fetch API -->
            </tbody>

        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-5 flex flex-wrap items-center justify-center gap-4">

        <button type="button" id="previous-page" disabled
                class="rounded-md bg-gray-200 px-4 py-2 text-gray-700 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50">
            Previous
        </button>

        <span id="page-info" class="text-sm font-medium text-gray-700">
            Page 1 of 1
        </span>

        <button type="button" id="next-page" disabled
                class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">
            Next
        </button>

    </div>

    <script>
        const searchInput = document.getElementById('student-search');
        const clearSearchButton = document.getElementById('clear-search');
        const studentResults = document.getElementById('student-results');
        const studentError = document.getElementById('student-error');

        const previousButton = document.getElementById('previous-page');
        const nextButton = document.getElementById('next-page');
        const pageInfo = document.getElementById('page-info');

        const dataUrl = @json(route('students.data'));
        const csrfToken = @json(csrf_token());

        let currentPage = 1;
        let lastPage = 1;
        let searchTimeout = null;
        let controller = null;

        // Fetch student data from Laravel
        async function loadStudents(page = 1) {

            if (controller) {
                controller.abort();
            }

            controller = new AbortController();

            const params = new URLSearchParams({
                search: searchInput.value,
                page: page
            });

            studentError.textContent = '';

            try {
                const response = await fetch(
                    `${dataUrl}?${params.toString()}`,
                    {
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: controller.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to load student data.');
                }

                const data = await response.json();

                currentPage = data.current_page;
                lastPage = data.last_page;

                renderStudents(data.students);
                updateStudentPagination();

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                studentError.textContent =
                    'Error loading students. Please try again.';
            }
        }

        // Display student records
        function renderStudents(students) {

            studentResults.innerHTML = '';

            if (students.length === 0) {

                const row = document.createElement('tr');
                const cell = document.createElement('td');

                cell.colSpan = 7;
                cell.textContent = 'No students found.';
                cell.className = 'px-4 py-4 text-center text-gray-500';

                row.appendChild(cell);
                studentResults.appendChild(row);

                return;
            }

            students.forEach(student => {

                const row = document.createElement('tr');
                row.className = 'border-b border-gray-200 hover:bg-gray-50';

                // Format date of birth
                const formattedDate = student.date_of_birth
                    ? student.date_of_birth.substring(0, 10)
                    : '';

                const values = [
                    student.id,
                    student.name,
                    student.email,
                    student.phone,
                    student.address,
                    formattedDate
                ];

                values.forEach(value => {

                    const cell = document.createElement('td');

                    cell.textContent = value ?? '';
                    cell.className = 'px-4 py-3 whitespace-nowrap';

                    row.appendChild(cell);
                });

                // Action column
                const actionCell = document.createElement('td');
                actionCell.className = 'px-4 py-3 whitespace-nowrap';

                const viewLink = document.createElement('a');
                viewLink.href = `/students/${student.id}`;
                viewLink.textContent = 'View';
                viewLink.className = 'text-blue-600 hover:underline';

                const editLink = document.createElement('a');
                editLink.href = `/students/${student.id}/edit`;
                editLink.textContent = 'Edit';
                editLink.className = 'text-green-600 hover:underline';

                const deleteForm = document.createElement('form');
                deleteForm.action = `/students/${student.id}`;
                deleteForm.method = 'POST';
                deleteForm.className = 'inline';

                deleteForm.addEventListener('submit', function(event) {
                    if (!confirm('Are you sure you want to delete this student?')) {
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
                deleteButton.className = 'text-red-600 hover:underline cursor-pointer';

                deleteForm.append(token, method, deleteButton);

                actionCell.append(
                    viewLink,
                    document.createTextNode(' | '),
                    editLink,
                    document.createTextNode(' | '),
                    deleteForm
                );

                row.appendChild(actionCell);
                studentResults.appendChild(row);
            });
        }

        // Update pagination controls
        function updateStudentPagination() {

            pageInfo.textContent =
                `Page ${currentPage} of ${lastPage}`;

            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;
        }

        // Search with debounce
        searchInput.addEventListener('input', function() {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 400);
        });

        // Clear search
        clearSearchButton.addEventListener('click', function() {

            searchInput.value = '';
            clearTimeout(searchTimeout);

            loadStudents(1);
        });

        // Previous page
        previousButton.addEventListener('click', function() {

            if (currentPage > 1) {
                loadStudents(currentPage - 1);
            }
        });

        // Next page
        nextButton.addEventListener('click', function() {

            if (currentPage < lastPage) {
                loadStudents(currentPage + 1);
            }
        });

        // Load first page when the page opens
        document.addEventListener('DOMContentLoaded', function() {
            loadStudents(1);
        });

    </script>

@endsection
