<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use App\Models\Student;
use App\Models\Teacher;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', [
            'stats' => [
                'Students' => Student::count(),
                'Teachers' => Teacher::count(),
                'Courses' => Course::count(),
                'Departments' => Department::count(),
            ],
            'departments' => Department::withCount('students')->orderByDesc('students_count')->get(),
            'recentStudents' => Student::with('department')->latest()->take(5)->get(),
        ]);
    }
}
