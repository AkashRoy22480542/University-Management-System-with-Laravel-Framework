@props(['name', 'label', 'value' => '', 'type' => 'text', 'options' => null, 'required' => true])
<label class="field">
    <span>{{ $label }}</span>
    @if ($options !== null)
        <select name="{{ $name }}" @required($required)>
            <option value="">Select…</option>
            @foreach ($options as $key => $text)
                <option value="{{ $key }}" @selected((string) old($name, $value) === (string) $key)>{{ $text }}</option>
            @endforeach
        </select>
    @else
        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" @required($required)>
    @endif
</label>
