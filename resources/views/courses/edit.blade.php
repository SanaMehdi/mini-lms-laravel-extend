<x-app-layout>
<x-slot name="header"><h2>Edit Course</h2></x-slot>
<form method="POST" action="{{ route('courses.update',$course) }}" class="p-6">
@csrf @method('PUT')
@include('courses._form')

<div class="mt-6">
    <button
        type="submit"
        class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-6 py-2 rounded shadow"
    >
        Update Course
    </button>
</div>

</form>
</x-app-layout>
