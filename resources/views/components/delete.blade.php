@props(['action', 'label' => 'Delete'])
@if (auth()->user()->isAdmin())
    <form method="POST" action="{{ $action }}" class="inline" onsubmit="return confirm('Are you sure?')">
        @csrf
        @method('DELETE')
        <button class="btn danger small">{{ $label }}</button>
    </form>
@endif
