<x-layout title="Students">
    <x-slot:actions>
        <a class="btn" href="{{ route('students.create') }}">+ Add student</a>
    </x-slot:actions>

    <form class="filters">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search name, ID or email">
        <select name="department">
            <option value="">All departments</option>
            @foreach ($departments as $id => $name)
                <option value="{{ $id }}" @selected($departmentId === $id)>{{ $name }}</option>
            @endforeach
        </select>
        <button class="btn ghost">Filter</button>
    </form>

    <div class="card table-card">
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Department</th><th>Phone</th><th></th></tr></thead>
            <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->student_id }}</td>
                    <td><strong>{{ $student->name }}</strong><br><small class="muted">{{ $student->email }}</small></td>
                    <td><span class="badge">{{ $student->department->code }}</span></td>
                    <td>{{ $student->phone ?? '—' }}</td>
                    <td class="actions">
                        <a class="btn ghost small" href="{{ route('students.show', $student) }}">View</a>
                        <a class="btn ghost small" href="{{ route('students.edit', $student) }}">Edit</a>
                        <x-delete :action="route('students.destroy', $student)" />
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">No students found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $students->links('partials.pagination') }}
</x-layout>
