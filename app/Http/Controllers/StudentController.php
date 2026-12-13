<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\Course;
use App\Models\Department;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->value();
        $departmentId = $request->integer('department');

        $students = Student::with('department')
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('student_id', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->when($departmentId, fn ($query) => $query->where('department_id', $departmentId))
            ->latest('id')
            ->paginate(config('university.per_page'))
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
            'search' => $search,
            'departmentId' => $departmentId,
            'departments' => Department::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function create()
    {
        return $this->form(new Student);
    }

    public function store(StudentRequest $request)
    {
        $student = Student::create($request->validated());

        return redirect()->route('students.show', $student)->with('success', 'Student admitted.');
    }

    public function show(Student $student)
    {
        $student->load(['department', 'enrollments.course']);

        $availableCourses = Course::whereNotIn('id', $student->enrollments->pluck('course_id'))
            ->orderBy('code')
            ->get();

        return view('students.show', compact('student', 'availableCourses'));
    }

    public function edit(Student $student)
    {
        return $this->form($student);
    }

    public function update(StudentRequest $request, Student $student)
    {
        $student->update($request->validated());

        return redirect()->route('students.show', $student)->with('success', 'Student updated.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted.');
    }

    private function form(Student $student)
    {
        return view('students.form', [
            'student' => $student,
            'departments' => Department::orderBy('name')->pluck('name', 'id'),
        ]);
    }
}
