<x-layout title="Courses">
    <x-slot:actions>
        <a class="btn" href="{{ route('courses.create') }}">+ Add course</a>
    </x-slot:actions>

    <form class="filters">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search…">
        <button class="btn ghost">Search</button>
    </form>

    <div class="card table-card">
        <table>
            <thead><tr><th>Code</th><th>Title</th><th>Teacher</th><th>Credit</th><th>Students</th><th></th></tr></thead>
            <tbody>
            @forelse ($courses as $course)
                <tr>
                    <td><span class="badge">{{ $course->code }}</span></td>
                    <td><strong>{{ $course->title }}</strong><br><small class="muted">{{ $course->department->name }}</small></td>
                    <td>{{ $course->teacher?->name ?? 'Not assigned' }}</td>
                    <td>{{ $course->credit }}</td>
                    <td>{{ $course->enrollments_count }}</td>
                    <td class="actions">
                        <a class="btn ghost small" href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">No courses found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $courses->links('partials.pagination') }}
</x-layout>
