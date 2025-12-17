<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <p class="mb-6 font-semibold">
                        You're logged in!
                    </p>

                    <div class="flex gap-4">
                        <a href="{{ route('courses.index') }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded shadow">
                            Courses
                        </a>

                        <a href="{{ route('teachers.index') }}"
                           class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow">
                            Teachers
                        </a>

                        <a href="{{ route('students.index') }}"
                           class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded shadow">
                            Students
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

