<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourseRequest;
use App\Models\Course;
use App\Models\Department;
use App\Models\Teacher;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->value();

        $courses = Course::with(['department', 'teacher'])
            ->withCount('enrollments')
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('title', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%")))
            ->orderBy('code')
            ->paginate(config('university.per_page'))
            ->withQueryString();

        return view('courses.index', compact('courses', 'search'));
    }

    public function create()
    {
        return $this->form(new Course);
    }

    public function store(CourseRequest $request)
    {
        Course::create($request->validated());

        return redirect()->route('courses.index')->with('success', 'Course added.');
    }

    public function edit(Course $course)
    {
        return $this->form($course);
    }

    public function update(CourseRequest $request, Course $course)
    {
        $course->update($request->validated());

        return redirect()->route('courses.index')->with('success', 'Course updated.');
    }

    public function destroy(Course $course)
    {
        if ($course->enrollments()->exists()) {
            return back()->with('error', 'Students are enrolled in this course.');
        }

        $course->delete();

        return back()->with('success', 'Course deleted.');
    }

    private function form(Course $course)
    {
        return view('courses.form', [
            'course' => $course,
            'departments' => Department::orderBy('name')->pluck('name', 'id'),
            'teachers' => Teacher::orderBy('name')->pluck('name', 'id'),
        ]);
    }
}
