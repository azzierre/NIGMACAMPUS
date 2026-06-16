<form action="{{ route('FAQ.update', $FAQ->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="modal-body">
        <div class="row">
            <!-- Question -->
            <div class="form-group col-md-12">
                <label for="question" class="form-label">{{ __('Question') }}</label>
                <input type="text" 
                       name="question" 
                       id="question" 
                       class="form-control" 
                       placeholder="{{ __('Enter Question') }}" 
                       value="{{ old('question', $FAQ->question) }}">
            </div>

            <!-- Description -->
            <div class="form-group col-md-12">
                <label for="description" class="form-label">{{ __('Description') }}</label>
                <textarea name="description" 
                          id="description" 
                          rows="5" 
                          class="form-control">{{ old('description', $FAQ->description) }}</textarea>
            </div>

            <!-- Enabled Switch -->
            <div class="form-group col-md-12">
                <label class="form-label">{{ __('Enabled FAQ') }}</label>
                <input type="hidden" name="enabled" value="0">
                <div class="form-check form-switch">
                    <input class="form-check-input" 
                           type="checkbox" 
                           name="enabled" 
                           value="1" 
                           id="enabledSwitch"
                           {{ old('enabled', $FAQ->enabled) ? 'checked' : '' }}>
                    <label class="form-check-label" for="enabledSwitch"></label>
                </div>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Update') }}</button>
    </div>
</form>
