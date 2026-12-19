
<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    {{-- Student Search --}}
    <div class="form-group">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    {{-- Student Table --}}
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    {{-- Pagination --}}
    <div id="student-pagination">

        <button type="button" id="student-previous" disabled>
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button type="button" id="student-next" disabled>
            Next
        </button>

    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        // Load students using Fetch API
        async function loadStudents(page = 1) {

            const search = document.querySelector('#student-search').value;

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = `{{ route('students.data') }}?${params}`;

            // Cancel previous request
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            try {

                const response = await fetch(url, {
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error('Failed to load students');
                }

                const data = await response.json();

                document.querySelector('#student-table-body').innerHTML =
                    renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student loading error:', error);

                document.querySelector('#student-table-body').innerHTML = `
                    <tr>
                        <td colspan="5">
                            Something went wrong. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Render student rows
        function renderStudents(data) {

            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            return data.students.map(student => `
                <tr>
                    <td>${student.id}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone ?? '')}</td>
                    <td>
                        <a href="/students/${student.id}">View</a>
                        <a href="/students/${student.id}/edit">Edit</a>
                    </td>
                </tr>
            `).join('');
        }

        // Escape text before inserting into HTML
        function escapeHtml(value) {
            return String(value).replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }

        // Update pagination buttons
        function updateStudentPagination(currentPage, lastPage) {

            document.querySelector('#student-previous').disabled =
                currentPage === 1;

            document.querySelector('#student-next').disabled =
                currentPage >= lastPage;

            document.querySelector('#student-page').textContent =
                `Page ${currentPage} of ${lastPage}`;
        }

        // Load first page when the page opens
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        // Next page
        document.querySelector('#student-next').addEventListener('click', function () {

            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        // Previous page
        document.querySelector('#student-previous').addEventListener('click', function () {

            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Debounced student search
        document.querySelector('#student-search').addEventListener('input', function () {

            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);
        });
    </script>

</x-layouts.app>
