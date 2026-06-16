@extends('layouts.auth')

@php
    $settings = settings();
@endphp

@section('tab-title', __('Reset Password'))

@push('script-page')
    @if (!empty($settings['google_recaptcha']) && $settings['google_recaptcha'] === 'on')
        {!! NoCaptcha::renderJs() !!}
    @endif
@endpush

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="d-flex justify-content-center">
                <div class="auth-header text-center">
                    <h2 class="text-secondary fw-bold">{{ __('Forgot Password ?') }}</h2>
                    <p class="f-16 mt-2">{{ __('Enter your email and we’ll send you a link to reset your password.') }}</p>
                </div>
            </div>
        </div>

        {{-- Alerts --}}
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif
        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('status'))
            <div class="alert alert-success" role="alert">{{ session('status') }}</div>
        @endif

        {{-- Form --}}
        <form action="{{ route('password.email') }}" method="POST" id="forgotpasswordForm">
            @csrf

            <div class="form-floating mb-3">
                <input 
                    type="email" 
                    class="form-control @error('email') is-invalid @enderror" 
                    id="email" 
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="{{ __('Email address') }}" 
                    required 
                    autofocus
                >
                <label for="email">{{ __('Email address') }}</label>
                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            @if (!empty($settings['google_recaptcha']) && $settings['google_recaptcha'] === 'on')
                <div class="mb-3">
                    {!! NoCaptcha::display() !!}
                    @error('g-recaptcha-response')
                        <span class="small text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            @endif

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-secondary p-2">
                    {{ __('Send Reset Link') }}
                </button>
            </div>

            <hr>

            <h5 class="d-flex justify-content-center">
                {{ __('Back to') }}
                <a class="ms-1 text-secondary" href="{{ route('login') }}">{{ __('Log In') }}</a>
            </h5>
        </form>
    </div>
</div>
@endsection
