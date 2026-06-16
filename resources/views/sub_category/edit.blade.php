<form action="{{ route('sub-category.update', $subCategory->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="modal-body">
        <div class="row">
            <div class="form-group col-md-12">
                <label for="title" class="form-label">{{ __('Title') }}</label>
                <input type="text" name="title" id="title" class="form-control" 
                    placeholder="{{ __('Enter sub category title') }}" 
                    value="{{ old('title', $subCategory->title) }}" required>
            </div>
            <div class="form-group col-md-12">
                <label for="category_id" class="form-label">{{ __('Category') }}</label>
                <select name="category_id" id="category_id" class="form-control hidesearch" required>
                    <option value="">{{ __('Select Category') }}</option>
                    @foreach($categories as $id => $name)
                        <option value="{{ $id }}" {{ $subCategory->category_id == $id ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="submit" class="btn btn-secondary btn-rounded">
            {{ __('Update') }}
        </button>
    </div>
</form>