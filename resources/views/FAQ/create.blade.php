<form action="{{ route('faq.store') }}" method="POST">
    @csrf
    <div class="modal-body">
        <div class="row">

            <!-- Question -->
            <div class="form-group col-md-12">
                <label for="question" class="form-label">{{ __('Question') }}</label>
                <input type="text" name="question" id="question" class="form-control" placeholder="{{ __('Enter Question') }}" value="{{ old('question') }}">
            </div>

            <!-- Description -->
            <div class="form-group col-md-12">
                <label for="description" class="form-label">{{ __('Description') }}</label>
                <textarea name="description" id="description" rows="5" class="form-control">{{ old('description') }}</textarea>
            </div>

            <!-- Enabled Switch -->
            <div class="form-group col-md-12">
                <label class="form-label">{{ __('Enabled FAQ') }}</label>
                <input type="hidden" name="enabled" value="0">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="enabled" value="1" id="enabledSwitch" checked>
                    <label class="form-check-label" for="enabledSwitch"></label>
                </div>
            </div>

        </div>
    </div>

    <div class="modal-footer">
        <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Create') }}</button>
    </div>
</form>
