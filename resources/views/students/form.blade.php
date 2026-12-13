<x-layout :title="$student->exists ? 'Edit student' : 'Add student'">
    <form method="POST" action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}" class="card form">
        @csrf
        @if ($student->exists)
            @method('PUT')
        @endif

        <x-field name="student_id" label="Student ID" :value="$student->student_id" />
        <x-field name="name" label="Full name" :value="$student->name" />
        <x-field name="email" label="Email" type="email" :value="$student->email" />
        <x-field name="phone" label="Phone" :value="$student->phone" :required="false" />
        <x-field name="department_id" label="Department" :options="$departments" :value="$student->department_id" />
        <x-field name="admission_date" label="Admission date" type="date" :value="$student->admission_date?->format('Y-m-d')" />

        <div class="form-actions">
            <a class="btn ghost" href="{{ route('students.index') }}">Cancel</a>
            <button class="btn">Save</button>
        </div>
    </form>
</x-layout>
