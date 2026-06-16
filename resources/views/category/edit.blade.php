<form action="{{ route('category.update', $category->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="modal-body">
        <div class="row">
            <div class="form-group col-md-12">
                <label for="title" class="form-label">{{ __('Title') }}</label>
                <input type="text" name="title" id="title" class="form-control"
                       value="{{ old('title', $category->title) }}"
                       placeholder="{{ __('Enter category title') }}">
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Update') }}</button>
    </div>
</form>
