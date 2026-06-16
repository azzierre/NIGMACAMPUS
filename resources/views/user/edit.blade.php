<form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="modal-body">
        <div class="row">
            @if(\Auth::user()->type != 'super admin')
                <div class="form-group col-md-6">
                    <label for="role" class="form-label">{{ __('Assign Role') }}</label>
                    <select name="role" class="form-control hidesearch" required>
                        @foreach($userRoles as $value => $label)
                            <option value="{{ $value }}" {{ !empty($user->roles) && $user->roles[0]->id == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
            
            @if(\Auth::user()->type == 'super admin')
                <div class="form-group col-md-6">
                    <label for="name" class="form-label">{{ __('Name') }}</label>
                    <input type="text" name="name" class="form-control" 
                        value="{{ old('name', $user->name) }}" 
                        placeholder="{{ __('Enter Name') }}" required>
                </div>
            @else
                <div class="form-group col-md-6">
                    <label for="first_name" class="form-label">{{ __('First Name') }}</label>
                    <input type="text" name="first_name" class="form-control" 
                        value="{{ old('first_name', $user->first_name) }}" 
                        placeholder="{{ __('Enter First Name') }}" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="last_name" class="form-label">{{ __('Last Name') }}</label>
                    <input type="text" name="last_name" class="form-control" 
                        value="{{ old('last_name', $user->last_name) }}" 
                        placeholder="{{ __('Enter Name') }}" required>
                </div>
            @endif
            
            <div class="form-group col-md-6">
                <label for="email" class="form-label">{{ __('User Email') }}</label>
                <input type="email" name="email" class="form-control" 
                    value="{{ old('email', $user->email) }}" 
                    placeholder="{{ __('Enter User Email') }}" required>
            </div>
            
            <div class="form-group col-md-6">
                <label for="phone_number" class="form-label">{{ __('User Phone Number') }}</label>
                <input type="text" name="phone_number" class="form-control" 
                    value="{{ old('phone_number', $user->phone_number) }}" 
                    placeholder="{{ __('Enter Phone Number') }}">
            </div>
        </div>
    </div>
    
    <div class="modal-footer">
        <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Update') }}</button>
    </div>
</form>