@if ($type === 'text')
    <div class="form-group">
        <label for="{{ $name }}"
            class=" text-capitalize">{{ str_replace('_', ' ', $label ? $label : $name) }}</label>
        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}"
            id="{{ $name }}" placeholder="{{ $placeholder }}"
            {{ $attributes->merge(['class' => $errors->has($name) ? 'is-invalid form-control' : 'form-control']) }}>
        @error($name)
            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
        @enderror
    </div>
@elseif($type === 'textarea')
    <div class="form-group">
        <label for="{{ $name }}"
            class=" text-capitalize">{{ str_replace('_', ' ', $label ? $label : $name) }}</label>
        <textarea type="{{ $type }}" name="{{ $name }}" id="{{ $id ? $id : $name }}"
            placeholder="{{ $placeholder }}"
            {{ $attributes->merge(['class' => $errors->has($name) ? 'is-invalid form-control' : 'form-control']) }}
            rows="5">{{ old($name, $value) }}</textarea>
        @error($name)
            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
        @enderror
    </div>
@elseif($type === 'email')
    <div class="form-group">
        <label for="{{ $name }}"
            class=" text-capitalize">{{ str_replace('_', ' ', $label ? $label : $name) }}</label>
        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}"
            id="{{ $name }}" placeholder="{{ $placeholder }}"
            {{ $attributes->merge(['class' => $errors->has($name) ? 'is-invalid form-control' : 'form-control']) }}>
        @error($name)
            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
        @enderror
    </div>
@elseif($type === 'password')
    <div class="form-group">
        <label for="{{ $name }}"
            class=" text-capitalize">{{ str_replace('_', ' ', $label ? $label : $name) }}</label>
        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}"
            id="{{ $name }}" placeholder="{{ $placeholder }}"
            {{ $attributes->merge(['class' => $errors->has($name) ? 'is-invalid form-control' : 'form-control']) }}>
        @error($name)
            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
        @enderror
    </div>
@elseif($type === 'file')
    <div class="form-group">
        <label for="{{ $name }}"
            class=" text-capitalize">{{ str_replace('_', ' ', $label ? $label : $name) }}</label>
        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}"
            id="{{ $name }}" placeholder="{{ $placeholder }}"
            {{ $attributes->merge(['class' => $errors->has($name) ? 'is-invalid form-control' : 'form-control']) }}>
        @error($name)
            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
        @enderror
    </div>
@elseif($type === 'checkbox')
    <div class="form-group">
        <label class="custom-switch mt-2">
            <input type="{{ $type }}" name="{{ $name }}"
                {{ $attributes->merge(['class' => $errors->has($name) ? 'is-invalid custom-switch-input' : 'custom-switch-input']) }}
                {{ $checked ?? '' }}>
            <span class="custom-switch-indicator"></span>
            <span class="custom-switch-description">{{ $label }}</span>
        </label>
        @error($name)
            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
        @enderror
    </div>
@elseif($type === 'select')
    <div class="form-group">
        <label for="{{ $name }}"
            class=" text-capitalize">{{ str_replace('_', ' ', $label ? $label : $name) }}</label>
        <select type="{{ $type }}" name="{{ $name }}" id="{{ $name }}"
            {{ $attributes->merge(['class' => $errors->has($name) ? 'is-invalid form-control' : 'form-control']) }}>
            {{ $slot }}
        </select>

        @error($name)
            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
        @enderror
    </div>
@elseif($type === 'date')
    <div class="form-group">
        <label for="{{ $name }}"
            class=" text-capitalize">{{ str_replace('_', ' ', $label ? $label : $name) }}</label>
        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}"
            min="{{ $min ? $min : '' }}" id="{{ $name }}" placeholder="{{ $placeholder }}"
            {{ $attributes->merge(['class' => $errors->has($name) ? 'is-invalid form-control' : 'form-control']) }}>
        @error($name)
            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
        @enderror
    </div>
@else
@endif
