<x-layout :title="$course->exists ? 'Edit course' : 'Add course'">
    <form method="POST" action="{{ $course->exists ? route('courses.update', $course) : route('courses.store') }}" class="card form">
        @csrf
        @if ($course->exists)
            @method('PUT')
        @endif

        <x-field name="code" label="Course code" :value="$course->code" />
        <x-field name="title" label="Title" :value="$course->title" />
        <x-field name="credit" label="Credit" type="number" :value="$course->credit" />
        <x-field name="department_id" label="Department" :options="$departments" :value="$course->department_id" />
        <x-field name="teacher_id" label="Teacher" :options="$teachers" :value="$course->teacher_id" :required="false" />

        <div class="form-actions">
            <a class="btn ghost" href="{{ route('courses.index') }}">Cancel</a>
            <button class="btn">Save</button>
        </div>
    </form>
</x-layout>
