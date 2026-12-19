
<x-layouts.app title="Students">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                Students
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Manage and view all registered students.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
            class="inline-block text-center bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 transition">
            + Create Student
        </a>

    </div>

    {{-- Student Search --}}
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 mb-6">

        <label for="student-search" class="block text-sm font-medium text-gray-700 mb-2">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
        >

    </div>

    {{-- Student Table --}}
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[650px] text-sm text-left">

                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">

                    <tr>
                        <th class="px-6 py-4 font-semibold">ID</th>
                        <th class="px-6 py-4 font-semibold">Name</th>
                        <th class="px-6 py-4 font-semibold">Email</th>
                        <th class="px-6 py-4 font-semibold">Phone</th>
                        <th class="px-6 py-4 font-semibold">Actions</th>
                    </tr>

                </thead>

                <tbody id="student-table-body" class="divide-y divide-gray-200">

                    {{-- Students will be loaded using Fetch API --}}

                </tbody>

            </table>

        </div>

    </div>

    {{-- Pagination --}}
    <div id="student-pagination"
        class="flex flex-wrap items-center justify-center gap-4 mt-6">

        <button
            type="button"
            id="student-previous"
            disabled
            class="px-4 py-2 rounded-md bg-gray-200 text-gray-700 hover:bg-gray-300 disabled:opacity-40 disabled:cursor-not-allowed">
            Previous
        </button>

        <span id="student-page" class="text-sm font-medium text-gray-700">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
            disabled
            class="px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-40 disabled:cursor-not-allowed">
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
                        <td colspan="5" class="px-6 py-6 text-center text-red-600">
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
                        <td colspan="5" class="px-6 py-6 text-center text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;
            }

            return data.students.map(student => `
                <tr class="hover:bg-gray-50 transition">

                    <td class="px-6 py-4">${student.id}</td>

                    <td class="px-6 py-4 font-medium text-gray-900">
                        ${escapeHtml(student.name)}
                    </td>

                    <td class="px-6 py-4">
                        ${escapeHtml(student.email)}
                    </td>

                    <td class="px-6 py-4">
                        ${escapeHtml(student.phone ?? '')}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">

                        <a href="/students/${student.id}"
                            class="text-blue-600 hover:text-blue-800 mr-2">
                            View
                        </a>

                        <a href="/students/${student.id}/edit"
                            class="text-green-600 hover:text-green-800">
                            Edit
                        </a>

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
