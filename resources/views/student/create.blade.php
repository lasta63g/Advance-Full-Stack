
<x-layouts.app title="Create Student">

    <div class="max-w-2xl mx-auto">

        <h1 class="text-2xl font-bold text-gray-900 mb-6">
            Create Student
        </h1>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">

            <form action="{{ route('students.store') }}" method="POST">

                @csrf

                <x-students.form :student="new \App\Models\Student()" />

                <div class="flex flex-col sm:flex-row gap-3 mt-6">

                    <button
                        type="submit"
                        class="w-full sm:w-auto bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 cursor-pointer transition">
                        Create Student
                    </button>

                    <a
                        href="{{ route('students.index') }}"
                        class="w-full sm:w-auto text-center bg-gray-200 text-gray-800 px-5 py-2 rounded-md hover:bg-gray-300 transition">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-layouts.app>
