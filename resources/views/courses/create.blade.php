<x-app-layout>
<x-slot name="header"><h2>Create Course</h2></x-slot>
<form method="POST" action="{{ route('courses.store') }}" class="p-6">
@csrf
@include('courses._form')
<div class="mt-6">
    <button
        type="submit"
        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded shadow"
    >
        Save Course
    </button>
</div>
</form>
</x-app-layout>








