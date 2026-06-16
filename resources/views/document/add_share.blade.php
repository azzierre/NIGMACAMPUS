<form action="{{ route('document.share', \Illuminate\Support\Facades\Crypt::encrypt($document->id)) }}" method="POST">
    @csrf

    <input type="hidden" name="document_id" value="{{ $document->id }}">

    <div class="modal-body">
        <div class="row g-3">
            <div class="col-md-12">
                <label for="assign_user" class="form-label">{{ __('Assign Users') }}</label>
                <select name="assign_user[]" id="assign_user" class="form-control hidesearch" multiple>
                    @foreach($users as $id => $name)
                        <option value="{{ $id }}" @selected(collect(old('assign_user'))->contains($id))>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-12">
                <div class="form-check custom-chek">
                    <input class="form-check-input" type="checkbox" name="time_duration" value="1" id="time_duration" @checked(old('time_duration'))>
                    <label class="form-check-label" for="time_duration">{{ __('Time Duration') }} ?</label>
                </div>
            </div>

            <div class="col-md-12 time_duration @if(!old('time_duration')) d-none @endif">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="start_date" class="form-label">{{ __('Start Date') }}</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" value="{{ old('start_date') }}">
                    </div>
                    <div class="col-md-6">
                        <label for="end_date" class="form-label">{{ __('End Date') }}</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date') }}">
                    </div>
                </div>
            </div>

            <div class="col-md-12 text-end">
                <button type="submit" class="btn btn-secondary btn-rounded">
                    {{ __('Share') }}
                </button>
            </div>
        </div>
    </div>
</form>

<script>
"use strict";
$(document).on('click', '#time_duration', function() {
    $(".time_duration").toggleClass('d-none', !$(this).is(':checked'));
});
</script>
