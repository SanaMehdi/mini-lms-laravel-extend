<div class="mb-4">
    <label class="block font-medium">Code</label>
    <input class="border rounded w-full p-2" type="text" name="code" value="{{ old('code', $course->code ?? '') }}">
</div>

<div class="mb-4">
    <label class="block font-medium">Title</label>
    <input class="border rounded w-full p-2" type="text" name="title" value="{{ old('title', $course->title ?? '') }}" required>
</div>

<div class="mb-4">
    <label class="block font-medium">Credits</label>
    <input class="border rounded w-32 p-2" type="number" name="credits" value="{{ old('credits', $course->credits ?? 3) }}">
</div>

<div class="mb-4">
    <label class="block font-medium">Description</label>
    <textarea class="border rounded w-full p-2" name="description">{{ old('description', $course->description ?? '') }}</textarea>
</div>

<div class="mb-4">
    <label>
        <input type="checkbox" name="active" value="1" {{ old('active', $course->active ?? true) ? 'checked' : '' }}>
        Active
    </label>
</div>
