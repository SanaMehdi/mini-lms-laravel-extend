<x-app-layout>
<x-slot name="header"><h2 class="text-xl font-semibold">Courses</h2></x-slot>

<div class="p-6">
<a
    href="{{ route('courses.create') }}"
    class="inline-block mb-4 bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded shadow"
>
    + Create Course
</a>


@if($courses->count()==0)
<p class="mt-4">No courses yet.</p>
@else
<table class="mt-4 w-full border">
<tr><th>ID</th><th>Title</th><th>Actions</th></tr>
@foreach($courses as $course)
<tr>
<td>{{ $course->id }}</td>
<td>{{ $course->title }}</td>
<td>
<a
    href="{{ route('courses.show', $course) }}"
    class="text-blue-600 hover:underline font-medium"
>View</a>

<a
    href="{{ route('courses.edit', $course) }}"
    class="ml-2 text-yellow-600 hover:underline font-medium"
>Edit</a>

<form
    action="{{ route('courses.destroy', $course) }}"
    method="POST"
    style="display:inline"
    onsubmit="return confirm('Delete this course?')"
>
    @csrf
    @method('DELETE')
    <button class="ml-2 text-red-600 hover:underline font-medium">
        Delete
    </button>
</form>

</td>
</tr>
@endforeach
</table>
@endif
</div>
</x-app-layout>
