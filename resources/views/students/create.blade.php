<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Add Student</h2>
    </x-slot>

    <form method="POST" action="{{ route('students.store') }}" class="p-6 max-w-xl">
        @csrf

        <input name="name" placeholder="Name" class="border w-full p-2 mb-3" required>
        <input name="email" placeholder="Email" class="border w-full p-2 mb-3" required>
        <input name="phone" placeholder="Phone" class="border w-full p-2 mb-3" required>
        <input name="roll_number" placeholder="Roll Number" class="border w-full p-2 mb-3" required>
        <input name="program" placeholder="Program" class="border w-full p-2 mb-3" required>

        <button class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded shadow">
            Save Student
        </button>
    </form>
</x-app-layout>
