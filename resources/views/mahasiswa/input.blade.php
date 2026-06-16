<div class="col-md-6">
    <div class="mb-3">
        <label for="{{ $name }}" class="form-label">{{ $label }}</label>
        
        @if(isset($options) && is_array($options))
            <select name="{{ $name }}" id="{{ $name }}" class="form-select">
                <option value="">Pilih {{ $label }}</option>
                @foreach($options as $option)
                    <option value="{{ $option }}" {{ old($name) == $option ? 'selected' : '' }}>
                        {{ $option }}
                    </option>
                @endforeach
            </select>
        @else
            <input 
                type="{{ $type ?? 'text' }}" 
                name="{{ $name }}" 
                id="{{ $name }}" 
                class="form-control" 
                value="{{ old($name) }}">
        @endif
    </div>
</div>
