@extends('layouts.auth')

@php
    $settings = settings();
@endphp

@section('tab-title', __('Register'))

@push('script-page')
    @if ($settings['google_recaptcha'] == 'on')
        {!! NoCaptcha::renderJs() !!}
    @endif
@endpush

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="d-flex justify-content-center">
                <div class="auth-header text-center">
                    <h2 class="text-secondary"><b>{{ __('Sign up') }}</b></h2>
                    <p class="f-16 mt-2">{{ __('Enter your details and create account') }}</p>
                </div>
            </div>
        </div>

        {{-- Pesan Error & Sukses --}}
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Form Register --}}
        <form action="{{ route('register') }}" method="POST" id="register-form">
            @csrf

            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="name" name="name" placeholder="{{ __('Name') }}" value="{{ old('name') }}">
                <label for="name">{{ __('Name') }}</label>
                @error('name')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-floating mb-3">
                <input type="email" class="form-control" id="email" name="email" placeholder="{{ __('Email address') }}" value="{{ old('email') }}">
                <label for="email">{{ __('Email address') }}</label>
                @error('email')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="password" name="password" placeholder="{{ __('Password') }}">
                <label for="password">{{ __('Password') }}</label>
                @error('password')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="{{ __('Password Confirmation') }}">
                <label for="password_confirmation">{{ __('Password Confirmation') }}</label>
                @error('password_confirmation')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-check mt-3">
                <input class="form-check-input input-primary" type="checkbox" id="agree" name="agree" {{ old('agree') ? 'checked' : '' }}>
                <label class="form-check-label" for="agree">
                    <span class="h6 mb-0">
                        {{ __('Agree with') }}
                        <a href="{{ !empty($menu->slug) ? route('page', $menu->slug) : '#' }}">{{ __('Terms and conditions') }}</a>.
                    </span>
                </label>
            </div>

            @if ($settings['google_recaptcha'] == 'on')
                <div class="form-group mt-3">
                    {!! NoCaptcha::display() !!}
                    @error('g-recaptcha-response')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
            @endif

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-secondary p-2">{{ __('Sign Up') }}</button>
            </div>

            <hr>
            <h5 class="d-flex justify-content-center">
                {{ __('Already have an account?') }}
                <a class="ms-1 text-secondary" href="{{ route('login') }}">{{ __('Login in here') }}</a>
            </h5>
        </form>
    </div>
</div>
@endsection
