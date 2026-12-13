<x-layout :title="$student->name">
    <x-slot:actions>
        <a class="btn ghost" href="{{ route('students.edit', $student) }}">Edit profile</a>
    </x-slot:actions>

    <section class="stats">
        <div class="card stat"><span class="muted">Student ID</span><strong>{{ $student->student_id }}</strong></div>
        <div class="card stat"><span class="muted">Department</span><strong>{{ $student->department->code }}</strong></div>
        <div class="card stat"><span class="muted">Courses</span><strong>{{ $student->enrollments->count() }}</strong></div>
        <div class="card stat"><span class="muted">CGPA</span><strong>{{ $student->cgpa() !== null ? number_format($student->cgpa(), 2) : '—' }}</strong></div>
    </section>

    <p class="muted">{{ $student->email }} · {{ $student->phone ?? 'No phone' }} · Admitted {{ $student->admission_date->format('d M Y') }}</p>

    <form method="POST" action="{{ route('enrollments.store', $student) }}" class="filters">
        @csrf
        <select name="course_id" required>
            <option value="">Choose a course to enroll…</option>
            @foreach ($availableCourses as $course)
                <option value="{{ $course->id }}">{{ $course->code }} — {{ $course->title }}</option>
            @endforeach
        </select>
        <button class="btn">Enroll</button>
    </form>

    <div class="card table-card">
        <table>
            <thead><tr><th>Course</th><th>Credit</th><th>Marks</th><th>Grade</th><th></th></tr></thead>
            <tbody>
            @forelse ($student->enrollments as $enrollment)
                <tr>
                    <td><strong>{{ $enrollment->course->code }}</strong><br><small class="muted">{{ $enrollment->course->title }}</small></td>
                    <td>{{ $enrollment->course->credit }}</td>
                    <td>
                        <form method="POST" action="{{ route('enrollments.update', $enrollment) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <input class="marks" type="number" name="marks" min="0" max="100" value="{{ $enrollment->marks }}">
                            <button class="btn ghost small">Save</button>
                        </form>
                    </td>
                    <td><span class="badge">{{ $enrollment->letterGrade() ?? 'Pending' }}</span></td>
                    <td class="actions"><x-delete :action="route('enrollments.destroy', $enrollment)" label="Drop" /></td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">Not enrolled in any course yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-layout>
