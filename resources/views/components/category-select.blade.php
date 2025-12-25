@props(['selected' => null,
        'name' => 'category',
        'placeholder' => 'Select Category',
        'options' => ['Business','Crime','Fantasy','History','Islamic','Programming','Romance','Science','War'],
])
@php
    $value = old($name, $selected);
@endphp

<select name="{{ $name }}" class="form-select @error($name) is-invalid @enderror">
    <option value="" disabled {{ blank($value) ? 'selected' : '' }}>{{ $placeholder }}</option>

    @foreach ($options as $option)
        <option value="{{ $option }}" {{ (string)$value === (string)$option ? 'selected' : '' }}>
            {{ $option }}
        </option>
    @endforeach
</select>

@error($name)
<div class="invalid-feedback">{{ $message }}</div>
@enderror
