<?php

namespace App\Http\Controllers;

use App\Http\Requests\DepartmentRequest;
use App\Models\Department;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount(['students', 'teachers', 'courses'])
            ->orderBy('name')
            ->paginate(config('university.per_page'));

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.form', ['department' => new Department]);
    }

    public function store(DepartmentRequest $request)
    {
        Department::create($request->validated());

        return redirect()->route('departments.index')->with('success', 'Department added.');
    }

    public function edit(Department $department)
    {
        return view('departments.form', compact('department'));
    }

    public function update(DepartmentRequest $request, Department $department)
    {
        $department->update($request->validated());

        return redirect()->route('departments.index')->with('success', 'Department updated.');
    }

    public function destroy(Department $department)
    {
        if ($department->students()->exists() || $department->teachers()->exists() || $department->courses()->exists()) {
            return back()->with('error', 'This department still has students, teachers or courses.');
        }

        $department->delete();

        return back()->with('success', 'Department deleted.');
    }
}
