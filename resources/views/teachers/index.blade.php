<x-layout title="Teachers">
    <x-slot:actions>
        <a class="btn" href="{{ route('teachers.create') }}">+ Add teacher</a>
    </x-slot:actions>

    <form class="filters">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search…">
        <button class="btn ghost">Search</button>
    </form>

    <div class="card table-card">
        <table>
            <thead><tr><th>Name</th><th>Designation</th><th>Department</th><th>Courses</th><th></th></tr></thead>
            <tbody>
            @forelse ($teachers as $teacher)
                <tr>
                    <td><strong>{{ $teacher->name }}</strong><br><small class="muted">{{ $teacher->email }}</small></td>
                    <td>{{ $teacher->designation }}</td>
                    <td><span class="badge">{{ $teacher->department->code }}</span></td>
                    <td>{{ $teacher->courses_count }}</td>
                    <td class="actions">
                        <a class="btn ghost small" href="{{ route('teachers.edit', $teacher) }}">Edit</a>
                        <x-delete :action="route('teachers.destroy', $teacher)" />
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">No teachers found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $teachers->links('partials.pagination') }}
</x-layout>
