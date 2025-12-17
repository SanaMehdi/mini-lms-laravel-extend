<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Students</h2>
    </x-slot>

    <div class="p-6">
        <a href="{{ route('students.create') }}"
           class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded shadow">
            + Add Student
        </a>

        <table class="mt-6 w-full border">
            <tr class="bg-gray-100">
                <th class="border px-3 py-2">Name</th>
                <th class="border px-3 py-2">Email</th>
                <th class="border px-3 py-2">Roll No</th>
                <th class="border px-3 py-2">Program</th>
                <th class="border px-3 py-2">Action</th>
            </tr>

            @foreach($students as $student)
            <tr>
                <td class="border px-3 py-2">{{ $student->name }}</td>
                <td class="border px-3 py-2">{{ $student->email }}</td>
                <td class="border px-3 py-2">{{ $student->roll_number }}</td>
                <td class="border px-3 py-2">{{ $student->program }}</td>
                <td class="border px-3 py-2">
                    <form method="POST" action="{{ route('students.destroy', $student) }}">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</x-app-layout>
