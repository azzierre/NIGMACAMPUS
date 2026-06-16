<form action="{{ route('contact.update', $contact->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="modal-body">
        <div class="row">
            <div class="form-group col-md-12">
                <label for="name" class="form-label">{{ __('Name') }}</label>
                <input type="text" name="name" id="name"
                       class="form-control"
                       placeholder="{{ __('Enter contact name') }}"
                       value="{{ old('name', $contact->name) }}">
            </div>

            <div class="form-group col-md-12">
                <label for="email" class="form-label">{{ __('Email') }}</label>
                <input type="text" name="email" id="email"
                       class="form-control"
                       placeholder="{{ __('Enter contact email') }}"
                       value="{{ old('email', $contact->email) }}">
            </div>

            <div class="form-group col-md-12">
                <label for="contact_number" class="form-label">{{ __('Contact Number') }}</label>
                <input type="number" name="contact_number" id="contact_number"
                       class="form-control"
                       placeholder="{{ __('Enter contact number') }}"
                       value="{{ old('contact_number', $contact->contact_number) }}">
            </div>

            <div class="form-group col-md-12">
                <label for="subject" class="form-label">{{ __('Subject') }}</label>
                <input type="text" name="subject" id="subject"
                       class="form-control"
                       placeholder="{{ __('Enter contact subject') }}"
                       value="{{ old('subject', $contact->subject) }}">
            </div>

            <div class="form-group col-md-12">
                <label for="message" class="form-label">{{ __('Message') }}</label>
                <textarea name="message" id="message"
                          class="form-control" rows="5">{{ old('message', $contact->message) }}</textarea>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Update') }}</button>
    </div>
</form>
