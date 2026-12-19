
<x-layouts.app title="Course Details">

    <div class="max-w-3xl mx-auto">

        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">
                Course Details
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                View information about this course.
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">

            <div class="divide-y divide-gray-200">

                <div class="py-4 flex flex-col sm:flex-row">
                    <strong class="w-40 text-gray-600">ID</strong>
                    <span class="text-gray-900">{{ $course->id }}</span>
                </div>

                <div class="py-4 flex flex-col sm:flex-row">
                    <strong class="w-40 text-gray-600">Name</strong>
                    <span class="text-gray-900">{{ $course->name }}</span>
                </div>

                <div class="py-4 flex flex-col sm:flex-row">
                    <strong class="w-40 text-gray-600">Description</strong>
                    <span class="text-gray-900">{{ $course->description }}</span>
                </div>

                <div class="py-4 flex flex-col sm:flex-row">
                    <strong class="w-40 text-gray-600">Duration</strong>
                    <span class="text-gray-900">{{ $course->duration }} weeks</span>
                </div>

                <div class="py-4 flex flex-col sm:flex-row">
                    <strong class="w-40 text-gray-600">Fee</strong>
                    <span class="text-gray-900">{{ number_format($course->fee, 2) }}</span>
                </div>

                <div class="py-4 flex flex-col sm:flex-row">
                    <strong class="w-40 text-gray-600">Difficulty</strong>
                    <span class="text-gray-900">{{ $course->difficulty }}</span>
                </div>

                <div class="py-4 flex flex-col sm:flex-row">
                    <strong class="w-40 text-gray-600">Active</strong>
                    <span class="{{ $course->is_active ? 'text-green-600' : 'text-red-600' }} font-medium">
                        {{ $course->is_active ? 'Yes' : 'No' }}
                    </span>
                </div>

            </div>

            <div class="flex flex-col sm:flex-row gap-3 mt-6">

                <a href="{{ route('courses.edit', $course) }}"
                    class="text-center bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 transition">
                    Edit Course
                </a>

                <a href="{{ route('courses.index') }}"
                    class="text-center bg-gray-200 text-gray-800 px-5 py-2 rounded-md hover:bg-gray-300 transition">
                    Back to Courses
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
