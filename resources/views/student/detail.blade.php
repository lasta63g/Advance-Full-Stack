
<x-layouts.app title="Student Details">

    <div class="max-w-3xl mx-auto">

        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">
                Student Details
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                View information about this student.
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">

            <div class="divide-y divide-gray-200">

                <div class="py-4 flex flex-col sm:flex-row">
                    <strong class="w-40 text-gray-600">ID</strong>
                    <span class="text-gray-900">{{ $student->id }}</span>
                </div>

                <div class="py-4 flex flex-col sm:flex-row">
                    <strong class="w-40 text-gray-600">Name</strong>
                    <span class="text-gray-900">{{ $student->name }}</span>
                </div>

                <div class="py-4 flex flex-col sm:flex-row">
                    <strong class="w-40 text-gray-600">Email</strong>
                    <span class="text-gray-900">{{ $student->email }}</span>
                </div>

                <div class="py-4 flex flex-col sm:flex-row">
                    <strong class="w-40 text-gray-600">Phone</strong>
                    <span class="text-gray-900">{{ $student->phone }}</span>
                </div>

                <div class="py-4 flex flex-col sm:flex-row">
                    <strong class="w-40 text-gray-600">Address</strong>
                    <span class="text-gray-900">{{ $student->address }}</span>
                </div>

                <div class="py-4 flex flex-col sm:flex-row">
                    <strong class="w-40 text-gray-600">Date of Birth</strong>
                    <span class="text-gray-900">
                        {{ $student->date_of_birth?->format('d M Y') }}
                    </span>
                </div>

                <div class="py-4 flex flex-col sm:flex-row">
                    <strong class="w-40 text-gray-600">Age</strong>
                    <span class="text-gray-900">
                        {{ $student->age ?? 'Not available' }}
                    </span>
                </div>

            </div>

            <div class="flex flex-col sm:flex-row gap-3 mt-6">

                <a href="{{ route('students.edit', $student) }}"
                    class="text-center bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 transition">
                    Edit Student
                </a>

                <a href="{{ route('students.index') }}"
                    class="text-center bg-gray-200 text-gray-800 px-5 py-2 rounded-md hover:bg-gray-300 transition">
                    Back to Students
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
