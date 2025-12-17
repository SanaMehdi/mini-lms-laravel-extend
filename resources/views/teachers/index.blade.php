<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Teachers</h2>
    </x-slot>

    <div class="p-6">
        <a href="{{ route('teachers.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow">
            + Add Teacher
        </a>

        <table class="mt-6 w-full border">
            <tr class="bg-gray-100">
                <th class="border px-3 py-2">Name</th>
                <th class="border px-3 py-2">Email</th>
                <th class="border px-3 py-2">Phone</th>
                <th class="border px-3 py-2">Department</th>
                <th class="border px-3 py-2">Action</th>
            </tr>

            @foreach($teachers as $teacher)
            <tr>
                <td class="border px-3 py-2">{{ $teacher->name }}</td>
                <td class="border px-3 py-2">{{ $teacher->email }}</td>
                <td class="border px-3 py-2">{{ $teacher->phone }}</td>
                <td class="border px-3 py-2">{{ $teacher->department }}</td>
                <td class="border px-3 py-2">
                    <form method="POST" action="{{ route('teachers.destroy', $teacher) }}">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</x-app-layout>

