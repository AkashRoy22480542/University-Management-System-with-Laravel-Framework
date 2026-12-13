<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    public function store(Request $request, Student $student)
    {
        $data = $request->validate([
            'course_id' => [
                'required',
                'exists:courses,id',
                Rule::unique('enrollments')->where('student_id', $student->id),
            ],
        ]);

        $student->enrollments()->create($data);

        return back()->with('success', 'Course enrolled.');
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $data = $request->validate([
            'marks' => ['nullable', 'integer', 'between:0,100'],
        ]);

        $enrollment->update($data);

        return back()->with('success', 'Marks saved.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return back()->with('success', 'Course dropped.');
    }
}
