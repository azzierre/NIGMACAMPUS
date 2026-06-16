<form action="{{ route('reminder.update', $reminder->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="modal-body">
        <div class="row">
            <div class="form-group col-md-6">
                <label for="date" class="form-label">{{ __('Date') }}</label>
                <input type="date" name="date" id="date" class="form-control" 
                    value="{{ old('date', $reminder->date) }}" required>
            </div>
            <div class="form-group col-md-6">
                <label for="time" class="form-label">{{ __('Time') }}</label>
                <input type="time" name="time" id="time" class="form-control" 
                    value="{{ old('time', $reminder->time) }}" required>
            </div>
            <div class="form-group col-md-6">
                <label for="document_id" class="form-label">{{ __('Document') }}</label>
                <select name="document_id" id="document_id" class="form-control hidesearch" required>
                    <option value="">{{ __('Select Document') }}</option>
                    @foreach($documents as $id => $name)
                        <option value="{{ $id }}" {{ old('document_id', $reminder->document_id) == $id ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-6">
                <label for="assign_user" class="form-label">{{ __('Assign Users') }}</label>
                <select name="assign_user[]" id="assign_user" class="form-control hidesearch" multiple required>
                    @foreach($users as $id => $name)
                        <option value="{{ $id }}" 
                            @if(is_array(old('assign_user', explode(',', $reminder->assign_user ?? ''))))
                                {{ in_array($id, old('assign_user', explode(',', $reminder->assign_user ?? ''))) ? 'selected' : '' }}
                            @endif>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-12">
                <label for="subject" class="form-label">{{ __('Subject') }}</label>
                <input type="text" name="subject" id="subject" class="form-control" 
                    placeholder="{{ __('Enter reminder subject') }}" 
                    value="{{ old('subject', $reminder->subject) }}" required>
            </div>
            <div class="form-group col-md-12">
                <label for="message" class="form-label">{{ __('Message') }}</label>
                <textarea name="message" id="message" class="form-control" 
                    placeholder="{{ __('Enter reminder message') }}" rows="2" required>{{ old('message', $reminder->message) }}</textarea>
            </div>
            <div class="form-group col-md-12 text-end">
                <button type="submit" class="btn btn-secondary btn-rounded">
                    {{ __('Update') }}
                </button>
            </div>
        </div>
    </div>
</form>