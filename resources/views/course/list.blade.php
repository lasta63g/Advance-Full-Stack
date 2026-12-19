
<x-layouts.app title="Courses">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                Courses
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Manage and view all available courses.
            </p>
        </div>

        <a href="{{ route('courses.create') }}"
            class="inline-block text-center bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 transition">
            + Create Course
        </a>

    </div>

    {{-- Course Search --}}
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 mb-6">

        <label for="course-search" class="block text-sm font-medium text-gray-700 mb-2">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
        >

    </div>

    {{-- Course Table --}}
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[750px] text-sm text-left">

                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">

                    <tr>
                        <th class="px-6 py-4 font-semibold">ID</th>
                        <th class="px-6 py-4 font-semibold">Name</th>
                        <th class="px-6 py-4 font-semibold">Duration</th>
                        <th class="px-6 py-4 font-semibold">Fee</th>
                        <th class="px-6 py-4 font-semibold">Difficulty</th>
                        <th class="px-6 py-4 font-semibold">Active</th>
                        <th class="px-6 py-4 font-semibold">Actions</th>
                    </tr>

                </thead>

                <tbody id="course-results" class="divide-y divide-gray-200">

                    @forelse ($courses as $course)

                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-6 py-4">{{ $course->id }}</td>

                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $course->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $course->duration }} weeks
                            </td>

                            <td class="px-6 py-4">
                                {{ number_format($course->fee, 2) }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $course->difficulty }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $course->is_active ? 'Yes' : 'No' }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">

                                <a href="{{ route('courses.show', $course) }}"
                                    class="text-blue-600 hover:text-blue-800 mr-2">
                                    View
                                </a>

                                <a href="{{ route('courses.edit', $course) }}"
                                    class="text-green-600 hover:text-green-800 mr-2">
                                    Edit
                                </a>

                                <x-delete-form :action="route('courses.destroy', $course)" />

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-6 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <script>

        let courseSearchTimeout;
        let courseController = null;

        async function searchCourses(search) {

            const params = new URLSearchParams({
                search: search
            });

            const url = `{{ route('courses.search') }}?${params}`;

            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            try {

                const response = await fetch(url, {
                    signal: courseController.signal
                });

                if (!response.ok) {
                    throw new Error('Failed to search courses');
                }

                const courses = await response.json();

                document.querySelector('#course-results').innerHTML =
                    buildCourseRows(courses);

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search error:', error);

                document.querySelector('#course-results').innerHTML = `
                    <tr>
                        <td colspan="7" class="px-6 py-6 text-center text-red-600">
                            Something went wrong. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        function buildCourseRows(courses) {

            if (courses.length === 0) {
                return `
                    <tr>
                        <td colspan="7" class="px-6 py-6 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>
                `;
            }

            return courses.map(course => `
                <tr class="hover:bg-gray-50 transition">

                    <td class="px-6 py-4">${course.id}</td>

                    <td class="px-6 py-4 font-medium text-gray-900">
                        ${escapeHtml(course.name)}
                    </td>

                    <td class="px-6 py-4">${course.duration} weeks</td>

                    <td class="px-6 py-4">${Number(course.fee).toFixed(2)}</td>

                    <td class="px-6 py-4">
                        ${escapeHtml(course.difficulty ?? '')}
                    </td>

                    <td class="px-6 py-4">
                        ${course.is_active ? 'Yes' : 'No'}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">

                        <a href="/courses/${course.id}"
                            class="text-blue-600 hover:text-blue-800 mr-2">
                            View
                        </a>

                        <a href="/courses/${course.id}/edit"
                            class="text-green-600 hover:text-green-800 mr-2">
                            Edit
                        </a>

                        <form method="POST" action="/courses/${course.id}" class="inline">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit"
                                class="text-red-600 hover:text-red-800 cursor-pointer"
                                onclick="return confirm('Delete this course?')">
                                Delete
                            </button>
                        </form>

                    </td>

                </tr>
            `).join('');
        }

        function escapeHtml(value) {

            return String(value).replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);

        }

        document.querySelector('#course-search').addEventListener('input', function () {

            clearTimeout(courseSearchTimeout);

            courseSearchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);

        });

    </script>

</x-layouts.app>
