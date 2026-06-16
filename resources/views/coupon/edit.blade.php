<form action="{{ route('coupons.update', $coupon->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="modal-body">
        <div class="row">
            <div class="form-group col-md-6">
                <label for="name" class="form-label">{{ __('Coupon Name') }}</label>
                <input type="text" name="name" id="name" value="{{ old('name', $coupon->name) }}" class="form-control" placeholder="{{ __('Enter coupon name') }}">
            </div>

            <div class="form-group col-md-6">
                <label for="type" class="form-label">{{ __('Coupon Type') }}</label>
                <select name="type" id="type" class="form-control basic-select">
                    @foreach($type as $key => $label)
                        <option value="{{ $key }}" {{ old('type', $coupon->type) == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-6">
                <label for="code" class="form-label">{{ __('Coupon Code') }}</label>
                <input type="text" name="code" id="code" value="{{ old('code', $coupon->code) }}" class="form-control" placeholder="{{ __('Enter coupon code') }}">
            </div>

            <div class="form-group col-md-6">
                <label for="rate" class="form-label">{{ __('Discount Rate') }}</label>
                <input type="number" name="rate" id="rate" value="{{ old('rate', $coupon->rate) }}" class="form-control" placeholder="{{ __('Enter coupon discount rate') }}">
            </div>

            <div class="form-group col-md-6">
                <label for="valid_for" class="form-label">{{ __('Valid For') }}</label>
                <input type="date" name="valid_for" id="valid_for" value="{{ old('valid_for', $coupon->valid_for) }}" class="form-control">
            </div>

            <div class="form-group col-md-6">
                <label for="use_limit" class="form-label">{{ __('Number Of Times This Coupon Can Be Used') }}</label>
                <input type="number" name="use_limit" id="use_limit" value="{{ old('use_limit', $coupon->use_limit) }}" class="form-control" placeholder="{{ __('Enter coupon use limit') }}">
            </div>

            <div class="form-group col-md-6">
                <label for="applicable_packages" class="form-label">{{ __('Applicable Packages') }}</label>
                <select name="applicable_packages[]" id="applicable_packages" class="form-control hidesearch" multiple>
                    @foreach($packages as $key => $label)
                        <option value="{{ $key }}" {{ in_array($key, old('applicable_packages', explode(',', $coupon->applicable_packages))) ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-6">
                <label for="status" class="form-label">{{ __('Status') }}</label>
                <select name="status" id="status" class="form-control basic-select">
                    @foreach($status as $key => $label)
                        <option value="{{ $key }}" {{ old('status', $coupon->status) == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Update') }}</button>
    </div>
</form>
