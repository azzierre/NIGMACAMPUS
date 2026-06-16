<form action="{{ url('document') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <div class="row">

            {{-- Name --}}
            <div class="form-group col-md-12">
                <label for="name" class="form-label">{{ __('Name') }}</label>
                <input type="text" name="name" id="name" 
                    class="form-control" 
                    placeholder="{{ __('Enter document name') }}"
                    value="{{ old('name') }}">
            </div>

            {{-- Category --}}
            <div class="form-group col-md-12">
                <label for="category_id" class="form-label">{{ __('Category') }}</label>
                <select name="category_id" id="category" class="form-control hidesearch">
                    @foreach($category as $key => $value)
                        <option value="{{ $key }}" {{ old('category_id') == $key ? 'selected' : '' }}>
                            {{ $value }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Sub Category --}}
            <div class="form-group col-md-12">
                <label for="sub_category_id" class="form-label">{{ __('Sub Category') }}</label>
                <div class="sc_div">
                    <select class="form-control hidesearch sub_category_id" 
                            id="sub_category_id" name="sub_category_id">
                        <option value="">{{ __('Select Sub Category') }}</option>
                    </select>
                </div>
            </div>

            {{-- Document --}}
            <div class="form-group col-md-12">
                <label for="document" class="form-label">{{ __('Document') }}</label>
                <input type="file" name="document" id="document" class="form-control">
            </div>

            {{-- Tags --}}
            <div class="form-group col-md-12">
                <label for="tages" class="form-label">{{ __('Tags') }}</label>
                <select name="tages[]" id="tages" class="form-control hidesearch" multiple>
                    @foreach($tages as $key => $value)
                        <option value="{{ $key }}" {{ (collect(old('tages'))->contains($key)) ? 'selected' : '' }}>
                            {{ $value }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Description --}}
            <div class="form-group col-md-12">
                <label for="description" class="form-label">{{ __('Description') }}</label>
                <textarea name="description" id="description" 
                          class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>

        </div>
    </div>

    <div class="modal-footer">
        <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Create') }}</button>
    </div>
</form>

<script>
    var baseUrl = "{{ route('category.sub-category', ':id') }}";
</script>
<script src="{{ asset('js/custom/document.js') }}"></script>
