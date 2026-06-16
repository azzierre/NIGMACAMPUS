<form method="POST" action="{{ route('subscriptions.update', $subscription->id) }}">
    @csrf
    @method('PUT')
    <div class="modal-body">
        <div class="row">
            <div class="form-group">
                <label for="title" class="form-label">{{ __('Title') }}</label>
                <input type="text" name="title" class="form-control" placeholder="{{ __('Enter subscription title') }}" 
                       value="{{ $subscription->title }}" required>
            </div>
            <div class="form-group">
                <label for="interval" class="form-label">{{ __('Interval') }}</label>
                <select name="interval" class="form-control hidesearch" required>
                    @foreach($intervals as $key => $value)
                        <option value="{{ $key }}" {{ $subscription->interval == $key ? 'selected' : '' }}>{{ $value }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="package_amount" class="form-label">{{ __('Package Amount') }}</label>
                <input type="number" name="package_amount" class="form-control" placeholder="{{ __('Enter package amount') }}" 
                       value="{{ $subscription->package_amount }}" step="0.01">
            </div>
            <div class="form-group">
                <label for="user_limit" class="form-label">{{ __('User Limit') }}</label>
                <input type="number" name="user_limit" class="form-control" placeholder="{{ __('Enter user limit') }}" 
                       value="{{ $subscription->user_limit }}" required>
            </div>
            <div class="form-group col-md-12">
                <label for="document_limit" class="form-label">{{ __('Document Limit') }}</label>
                <input type="number" name="document_limit" class="form-control" placeholder="{{ __('Enter document limit') }}" 
                       value="{{ $subscription->document_limit }}" required>
            </div>

            <div class="form-group col-md-6">
                <div class="form-check form-switch custom-switch-v1 mb-2">
                    <input class="form-check-input input-secondary" type="checkbox" name="enabled_document_history" 
                           id="enabled_document_history" {{ $subscription->enabled_document_history == 1 ? 'checked' : '' }}>
                    <label for="enabled_document_history" class="form-label">{{ __('Show Document History') }}</label>
                </div>
            </div>
            <div class="form-group col-md-6">
                <div class="form-check form-switch custom-switch-v1 mb-2">
                    <input type="checkbox" class="form-check-input input-secondary" name="enabled_logged_history" 
                           id="enabled_logged_history" {{ $subscription->enabled_logged_history == 1 ? 'checked' : '' }}>
                    <label for="enabled_logged_history" class="form-label">{{ __('Show User Logged History') }}</label>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Update') }}</button>
    </div>
</form>