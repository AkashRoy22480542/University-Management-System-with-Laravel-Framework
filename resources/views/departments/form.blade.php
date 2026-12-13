<x-layout :title="$department->exists ? 'Edit department' : 'Add department'">
    <form method="POST" action="{{ $department->exists ? route('departments.update', $department) : route('departments.store') }}" class="card form">
        @csrf
        @if ($department->exists)
            @method('PUT')
        @endif

        <x-field name="name" label="Department name" :value="$department->name" />
        <x-field name="code" label="Short code" :value="$department->code" />

        <div class="form-actions">
            <a class="btn ghost" href="{{ route('departments.index') }}">Cancel</a>
            <button class="btn">Save</button>
        </div>
    </form>
</x-layout>
