<form method="POST" action="{{ route('pages.store') }}">
    @csrf
    <div class="modal-body">
        <div class="row">
            <div class="form-group col-md-12">
                <label for="title" class="form-label">{{ __('Title') }}</label>
                <input type="text" name="title" id="title" class="form-control" placeholder="{{ __('Enter Title') }}" value="{{ old('title') }}">
            </div>
            <div class="form-group col-md-12">
                <label class="form-label">{{ __('Enabled Page') }}</label>
                <input type="hidden" name="enabled" value="0">
                <div class="form-check form-switch">
                    <input type="checkbox" name="enabled" value="1" class="form-check-input" role="switch" 
                           id="flexSwitchCheckChecked" @checked(old('enabled', true))>
                    <label class="form-check-label" for="flexSwitchCheckChecked"></label>
                </div>
            </div>
            <div class="form-group col-md-12">
                <label for="content" class="form-label">{{ __('Content') }}</label>
                <textarea name="content" id="classic-editor" class="form-control">{{ old('content') }}</textarea>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Create') }}</button>
    </div>
</form>