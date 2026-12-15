@props([
    'name', 'label', 'type' => 'text', 'value' => null, 'placeholder' => null,
    'required' => false, 'autocomplete' => null, 'span2' => false,
    'min' => null, 'max' => null, 'step' => null, 'accept' => null, 'inputmode' => null,
])
<div class="field {{ $span2 ? 'span-2' : '' }}">
    <label for="{{ $name }}">{{ $label }} @if ($required) <span class="req">*</span> @endif</label>
    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="3"
                  placeholder="{{ $placeholder }}"
                  class="{{ $errors->has($name) ? 'is-invalid' : '' }}"
                  @required($required)>{{ old($name, $value) }}</textarea>
    @else
        <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}"
               value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}"
               autocomplete="{{ $autocomplete }}"
               @if ($min !== null) min="{{ $min }}" @endif
               @if ($max !== null) max="{{ $max }}" @endif
               @if ($step !== null) step="{{ $step }}" @endif
               @if ($accept) accept="{{ $accept }}" @endif
               @if ($inputmode) inputmode="{{ $inputmode }}" @endif
               {{ $attributes }}
               class="{{ $errors->has($name) ? 'is-invalid' : '' }}"
               @required($required)>
    @endif
    @error($name)
        <span class="error-text">{{ $message }}</span>
    @enderror
</div>
