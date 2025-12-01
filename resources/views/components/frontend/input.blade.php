@if ($type === 'text')
    <div class="fp__login_imput">
        <label for="{{ $name }}"
            class=" text-capitalize">{{ ucfirst(str_replace('_', ' ', $label ? $label : $name)) }}</label>
        <input type="{{ $type }}" name="{{ $name }}" {{ $attributes->merge(['class' => 'is-invalid']) }}
            id="{{ $name }}" value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder ? $placeholder : str_replace('_', ' ', $name) }}">
        @error($name)
            <span class=" text-danger">{{ $message }}</span>
        @enderror
    </div>
@elseif($type === 'email')
    <div class="fp__login_imput">
        <label for="{{ $name }}" class=" text-capitalize">{{ ucfirst($label ? $label : $name) }}</label>
        <input type="{{ $type }}" name="{{ $name }}"
            {{ $attributes->merge(['class' => 'is-invalid']) }} id="{{ $name }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder ? $placeholder : str_replace('_', ' ', $name) }}">
        @error($name)
            <span class=" text-danger">{{ $message }}</span>
        @enderror
    </div>
@elseif($type === 'password')
    <div class="fp__login_imput">
        <label for="{{ $name }}" class=" text-capitalize">{{ ucfirst($label ? $label : $name) }}</label>
        <input type="{{ $type }}" name="{{ $name }}"
            {{ $attributes->merge(['class' => 'is-invalid']) }} id="{{ $name }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder ? $placeholder : str_replace('_', ' ', $name) }}">
        @error($name)
            <span class=" text-danger">{{ $message }}</span>
        @enderror
    </div>
@elseif($type === 'checkbox')
    <div class="form-check">
        <label for="{{ $name }}"
            class="form-check-label text-capitalize">{{ ucfirst($label ? $label : $name) }}</label>
        <input type="{{ $type }}" name="{{ $name }}"
            {{ $attributes->merge(['class' => 'is-invalid']) }} id="{{ $name }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder ? $placeholder : str_replace('_', ' ', $name) }}">
        @error($name)
            <span class=" text-danger">{{ $message }}</span>
        @enderror
    </div>
@elseif($type === 'radio')
    <div class="form-check">
        <label for="{{ $name }}"
            class="form-check-label text-capitalize">{{ ucfirst($label ? $label : $name) }}</label>
        <input type="{{ $type }}" name="{{ $name }}"
            {{ $attributes->merge(['class' => 'is-invalid']) }} id="{{ $name }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder ? $placeholder : str_replace('_', ' ', $name) }}">
        @error($name)
            <span class=" text-danger">{{ $message }}</span>
        @enderror
    </div>
@elseif($type === 'select')
    <div class="fp__login_imput">
        <label for="{{ $name }}" class=" text-capitalize">{{ ucfirst($label ? $label : $name) }}</label>
        <select id="{{ $id ? $id : $name }}" name="{{ $name }}"
            {{ $attributes->merge(['class' => 'is-invalid']) }}>
            {{ $slot }}
        </select>
        @error($name)
            <span class=" text-danger">{{ $message }}</span>
        @enderror
    </div>
@elseif($type === 'textarea')
    <div class="fp__login_imput">
        <label for="{{ $name }}" class=" text-capitalize">{{ ucfirst($label ? $label : $name) }}</label>
        <textarea type="{{ $type }}" name="{{ $name }}" id="{{ $id ? $id : $name }}"
            {{ $attributes->merge(['class' => 'is-invalid']) }}
            placeholder="{{ $placeholder ? $placeholder : str_replace('_', ' ', $name) }}">{{ old($name, $value) }}</textarea>
        @error($name)
            <span class=" text-danger">{{ $message }}</span>
        @enderror
    </div>
@else
@endif
