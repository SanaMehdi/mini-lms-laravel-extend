<x-app-layout>
<x-slot name="header"><h2>{{ $course->title }}</h2></x-slot>
<div class="p-6">
<p>{{ $course->description }}</p>
<a href="{{ route('courses.index') }}">Back</a>
</div>
</x-app-layout>
