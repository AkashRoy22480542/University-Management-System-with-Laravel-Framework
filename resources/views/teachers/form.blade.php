<x-layout :title="$teacher->exists ? 'Edit teacher' : 'Add teacher'">
    <form method="POST" action="{{ $teacher->exists ? route('teachers.update', $teacher) : route('teachers.store') }}" class="card form">
        @csrf
        @if ($teacher->exists)
            @method('PUT')
        @endif

        <x-field name="name" label="Full name" :value="$teacher->name" />
        <x-field name="email" label="Email" type="email" :value="$teacher->email" />
        <x-field name="designation" label="Designation" :value="$teacher->designation" />
        <x-field name="department_id" label="Department" :options="$departments" :value="$teacher->department_id" />

        <div class="form-actions">
            <a class="btn ghost" href="{{ route('teachers.index') }}">Cancel</a>
            <button class="btn">Save</button>
        </div>
    </form>
</x-layout>
