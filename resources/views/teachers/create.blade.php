<x-app-layout>
<x-slot name="header">
    <h2 class="text-xl font-semibold">Add Teacher</h2>
</x-slot>

<div class="p-6 max-w-xl">
<form method="POST" action="{{ route('teachers.store') }}">
@csrf

<div class="mb-4">
    <label>Name</label>
    <input type="text" name="name" class="border w-full p-2" required>
</div>

<div class="mb-4">
    <label>Email</label>
    <input type="email" name="email" class="border w-full p-2" required>
</div>

<div class="mb-4">
    <label>Phone</label>
    <input type="text" name="phone" class="border w-full p-2" required>
</div>

<div class="mb-4">
    <label>Department</label>
    <input type="text" name="department" class="border w-full p-2" required>
</div>

<button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
    Save Teacher
</button>

<a href="{{ route('teachers.index') }}" class="ml-4 text-gray-600">Cancel</a>
</form>
</div>
</x-app-layout>

