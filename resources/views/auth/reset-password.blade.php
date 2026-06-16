@extends('layouts.auth')

@section('tab-title', __('Reset Password'))

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="d-flex justify-content-center">
                <div class="auth-header text-center">
                    <h2 class="text-secondary"><b>{{ __('Reset your password') }}</b></h2>
                    <p class="f-16 mt-2">
                        {{ __('You have successfully verified your account. Enter') }}<br>
                        {{ __('new password below.') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Form Reset Password --}}
        <form action="{{ route('password.update') }}" method="POST" id="loginForm">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            {{-- Status Message --}}
            @if (session('status'))
                <div class="alert alert-secondary">{{ session('status') }}</div>
            @endif

            {{-- Email --}}
            <div class="form-floating mb-3">
                <input type="email" class="form-control" id="email" name="email" placeholder="{{ __('Email address') }}" value="{{ $request->get('email') }}">
                <label for="email">{{ __('Email address') }}</label>
                @error('email')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            {{-- Password --}}
            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="password" name="password" placeholder="{{ __('Password') }}">
                <label for="password">{{ __('Password') }}</label>
                @error('password')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            {{-- Password Confirmation --}}
            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="{{ __('Password Confirmation') }}">
                <label for="password_confirmation">{{ __('Password Confirmation') }}</label>
                @error('password_confirmation')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            {{-- Submit Button --}}
            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-secondary p-2">{{ __('Update Password') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
