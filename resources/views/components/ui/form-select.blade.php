@props([
    'name', 'label', 'options' => [], 'value' => null,
    'placeholder' => null, 'required' => false, 'span2' => false, 'disabled' => false,
])
{{-- $options: [nilai => label] --}}
<div class="field {{ $span2 ? 'span-2' : '' }}">
    <label for="{{ $name }}">{{ $label }} @if ($required) <span class="req">*</span> @endif</label>
    <select id="{{ $name }}" name="{{ $name }}" class="{{ $errors->has($name) ? 'is-invalid' : '' }}" @required($required) @disabled($disabled)>
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old($name, $value) === (string) $optionValue)>
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>
    @error($name)
        <span class="error-text">{{ $message }}</span>
    @enderror
</div>
