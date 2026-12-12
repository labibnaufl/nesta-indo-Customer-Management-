@props(['label', 'field', 'required' => false])

<div>
    <label for="field-{{ $field }}" class="mb-1.5 block text-sm font-medium">
        {{ $label }}@if ($required) * @endif
    </label>
    {{ $slot }}
    <p id="error-{{ $field }}" class="mt-1 hidden text-xs text-red-600"></p>
</div>
