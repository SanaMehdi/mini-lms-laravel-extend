<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $courses = Course::orderBy('id','desc')->paginate(12);
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create', ['course' => new Course()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'nullable|string|unique:courses,code',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:0',
            'active' => 'sometimes|boolean',
        ]);
        $data['active'] = $request->has('active') ? 1 : 0;
        Course::create($data);
        return redirect()->route('courses.index')->with('success','Course created.');
    }

    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'code' => 'nullable|string|unique:courses,code,'.$course->id,
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:0',
            'active' => 'sometimes|boolean',
        ]);
        $data['active'] = $request->has('active') ? 1 : 0;
        $course->update($data);
        return redirect()->route('courses.index')->with('success','Course updated.');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index')->with('success','Course deleted.');
    }
}
