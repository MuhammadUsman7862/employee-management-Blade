@props(['name', 'label', 'options' => [], 'value' => ''])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->merge(['class' => 'form-control' . ($errors->has($name) ? ' is-invalid' : '')]) }}
    >
        <option value="">-- Select --</option>
        @foreach($options as $option)
            <option value="{{ $option }}" @selected(old($name, $value) === $option)>{{ $option }}</option>
        @endforeach
    </select>
    @error($name)
        <span class="error-text">{{ $message }}</span>
    @enderror
</div>