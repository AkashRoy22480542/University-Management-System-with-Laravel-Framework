<x-layout title="Dashboard">
    <section class="stats">
        @foreach ($stats as $label => $count)
            <div class="card stat">
                <span class="muted">{{ $label }}</span>
                <strong>{{ $count }}</strong>
            </div>
        @endforeach
    </section>

    <section class="grid-2">
        <div class="card">
            <h2>Students by department</h2>
            @forelse ($departments as $department)
                <div class="bar-row">
                    <span>{{ $department->code }}</span>
                    <div class="bar"><i style="width: {{ $stats['Students'] ? round($department->students_count / $stats['Students'] * 100) : 0 }}%"></i></div>
                    <b>{{ $department->students_count }}</b>
                </div>
            @empty
                <p class="muted">No departments yet.</p>
            @endforelse
        </div>

        <div class="card">
            <h2>Recent admissions</h2>
            <table>
                @forelse ($recentStudents as $student)
                    <tr>
                        <td><a href="{{ route('students.show', $student) }}">{{ $student->name }}</a></td>
                        <td><span class="badge">{{ $student->department->code }}</span></td>
                        <td class="muted">{{ $student->admission_date->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td class="muted">No students yet.</td></tr>
                @endforelse
            </table>
        </div>
    </section>
</x-layout>
