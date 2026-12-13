<?php

namespace App\Http\Controllers;

use App\Http\Requests\TeacherRequest;
use App\Models\Department;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->value();

        $teachers = Teacher::with('department')
            ->withCount('courses')
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->orderBy('name')
            ->paginate(config('university.per_page'))
            ->withQueryString();

        return view('teachers.index', compact('teachers', 'search'));
    }

    public function create()
    {
        return $this->form(new Teacher);
    }

    public function store(TeacherRequest $request)
    {
        Teacher::create($request->validated());

        return redirect()->route('teachers.index')->with('success', 'Teacher added.');
    }

    public function edit(Teacher $teacher)
    {
        return $this->form($teacher);
    }

    public function update(TeacherRequest $request, Teacher $teacher)
    {
        $teacher->update($request->validated());

        return redirect()->route('teachers.index')->with('success', 'Teacher updated.');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return back()->with('success', 'Teacher deleted.');
    }

    private function form(Teacher $teacher)
    {
        return view('teachers.form', [
            'teacher' => $teacher,
            'departments' => Department::orderBy('name')->pluck('name', 'id'),
        ]);
    }
}
