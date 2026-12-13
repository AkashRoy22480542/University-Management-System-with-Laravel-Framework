<x-layout title="Departments">
    <x-slot:actions>
        <a class="btn" href="{{ route('departments.create') }}">+ Add department</a>
    </x-slot:actions>

    <div class="card table-card">
        <table>
            <thead><tr><th>Code</th><th>Name</th><th>Students</th><th>Teachers</th><th>Courses</th><th></th></tr></thead>
            <tbody>
            @forelse ($departments as $department)
                <tr>
                    <td><span class="badge">{{ $department->code }}</span></td>
                    <td><strong>{{ $department->name }}</strong></td>
                    <td>{{ $department->students_count }}</td>
                    <td>{{ $department->teachers_count }}</td>
                    <td>{{ $department->courses_count }}</td>
                    <td class="actions">
                        <a class="btn ghost small" href="{{ route('departments.edit', $department) }}">Edit</a>
                        <x-delete :action="route('departments.destroy', $department)" />
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">No departments found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $departments->links('partials.pagination') }}
</x-layout>
