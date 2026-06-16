<form action="{{ url('reminder') }}" method="POST">
    @csrf
    <input type="hidden" name="document_id" value="{{ $document->id }}">

    <div class="modal-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label for="date" class="form-label">{{ __('Date') }}</label>
                <input type="date" name="date" id="date" class="form-control" value="{{ old('date') }}">
            </div>

            <div class="col-md-6">
                <label for="time" class="form-label">{{ __('Time') }}</label>
                <input type="time" name="time" id="time" class="form-control" value="{{ old('time') }}">
            </div>

            <div class="col-md-6">
                <label for="assign_user" class="form-label">{{ __('Assign Users') }}</label>
                <select name="assign_user[]" id="assign_user" class="form-control hidesearch" multiple>
                    @foreach($users as $id => $name)
                        <option value="{{ $id }}" @selected(collect(old('assign_user'))->contains($id))>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label for="subject" class="form-label">{{ __('Subject') }}</label>
                <input type="text" name="subject" id="subject" class="form-control" placeholder="{{ __('Enter reminder subject') }}" value="{{ old('subject') }}">
            </div>

            <div class="col-md-12">
                <label for="message" class="form-label">{{ __('Message') }}</label>
                <textarea name="message" id="message" class="form-control" rows="2" placeholder="{{ __('Enter reminder message') }}">{{ old('message') }}</textarea>
            </div>

            <div class="col-md-12 text-end">
                <button type="submit" class="btn btn-secondary btn-rounded">
                    {{ __('Create') }}
                </button>
            </div>
        </div>
    </div>
</form>
