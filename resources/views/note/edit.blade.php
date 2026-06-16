<form method="POST" action="{{ route('note.update', $note->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="modal-body">
        <div class="row">
            <div class="form-group col-md-12">
                <label for="title" class="form-label">{{ __('Title') }}</label>
                <input type="text" name="title" id="title" class="form-control" 
                       placeholder="{{ __('Enter note title') }}" value="{{ old('title', $note->title) }}">
                @error('title')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group col-md-12">
                <label for="attachment" class="form-label">{{ __('Attachment') }}</label>
                <input type="file" name="attachment" id="attachment" class="form-control">
                @if($note->attachment)
                    <div class="mt-2">
                        <small>{{ __('Current file:') }} {{ basename($note->attachment) }}</small>
                    </div>
                @endif
                @error('attachment')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group col-md-12">
                <label for="description" class="form-label">{{ __('Description') }}</label>
                <textarea name="description" id="description" class="form-control" rows="5">{{ old('description', $note->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Update') }}</button>
    </div>
</form>