@extends('layouts.app')

@section('title', 'Students')

@section('content')

    <h1>Students</h1>

    @include('partials.errors')

    <a href="{{ route('students.create') }}">Create New Student</a>

    <br><br>

    <!-- Search input -->
    <label for="student-search">Search Students:</label>

    <input
        type="text"
        id="student-search"
        placeholder="Search by name or email"
    >

    <button type="button" id="clear-search">Clear Search</button>

    <br><br>

    <div id="student-error" style="color:red;" role="alert"></div>

    <!-- Students table -->
    <table border="1" cellpadding="10" width="100%">

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Date of Birth</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-results">
            <!-- Student records are loaded using Fetch API -->
        </tbody>

    </table>

    <br>

    <!-- Pagination controls -->
    <button type="button" id="previous-page" disabled>
        Previous
    </button>

    <span id="page-info">Page 1 of 1</span>

    <button type="button" id="next-page" disabled>
        Next
    </button>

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

            // Cancel previous request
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

                row.appendChild(cell);
                studentResults.appendChild(row);

                return;
            }

            students.forEach(student => {

                const row = document.createElement('tr');

                const values = [
                    student.id,
                    student.name,
                    student.email,
                    student.phone,
                    student.address,
                    student.date_of_birth
                ];

                values.forEach(value => {

                    const cell = document.createElement('td');

                    cell.textContent = value ?? '';

                    row.appendChild(cell);
                });

                // Action column
                const actionCell = document.createElement('td');

                const viewLink = document.createElement('a');
                viewLink.href = `/students/${student.id}`;
                viewLink.textContent = 'View';

                const editLink = document.createElement('a');
                editLink.href = `/students/${student.id}/edit`;
                editLink.textContent = 'Edit';

                const deleteForm = document.createElement('form');
                deleteForm.action = `/students/${student.id}`;
                deleteForm.method = 'POST';
                deleteForm.style.display = 'inline';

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
