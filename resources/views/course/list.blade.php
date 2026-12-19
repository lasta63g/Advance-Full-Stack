
<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">
        Create Course
    </a>

    {{-- Course Search --}}
    <div class="form-group">
        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    {{-- Course Table --}}
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        let courseSearchTimeout;
        let courseController = null;

        async function searchCourses(search) {

            const params = new URLSearchParams({
                search: search
            });

            const url = `{{ route('courses.search') }}?${params}`;

            // Cancel previous request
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
                        <td colspan="7">Something went wrong. Please try again.</td>
                    </tr>
                `;
            }
        }

        function buildCourseRows(courses) {

            if (courses.length === 0) {
                return `
                    <tr>
                        <td colspan="7">No courses found.</td>
                    </tr>
                `;
            }

            return courses.map(course => `
                <tr>
                    <td>${course.id}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${course.duration} weeks</td>
                    <td>${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty ?? '')}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="/courses/${course.id}">View</a>
                        <a href="/courses/${course.id}/edit">Edit</a>
                        <form method="POST" action="/courses/${course.id}" style="display:inline">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" onclick="return confirm('Delete this course?')">Delete</button>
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
