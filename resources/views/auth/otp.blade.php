@extends('layouts.auth')
@php
    $settings = settings();
@endphp
@section('tab-title')
    {{ __('Login') }}
@endsection
@push('script-page')
@endpush
@section('content')
<style>
    /* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}
</style>

        <div class="card">
            <div class="card-body">
                {{-- Header --}}
                <div class="row">
                    <div class="d-flex justify-content-center">
                        <div class="auth-header text-center">
                            <h2 class="text-secondary fw-bold">
                                {{ __('Welcome to ') }}{{ config('app.name') }}!
                            </h2>
                            <h4 class="mx-2 fw-bold">
                                {{ __('Enter your 2FA Verification Code (OTP)') }}
                            </h4>
                        </div>
                    </div>
                </div>

                {{-- Alerts --}}
                @if (session('error'))
                    <div class="alert alert-danger mb-0" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success mb-0" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Form OTP --}}
                <form action="{{ route('otp.check') }}" method="POST" id="loginForm" class="login-form">
                    @csrf
                    <div class="row text-center">
                        <input 
                            type="number" 
                            name="otp" 
                            min="0" 
                            max="999999"
                            class="form-control w-100 mx-2 mt-3 text-center @error('otp') is-invalid @enderror" 
                            placeholder="{{ __('Enter OTP') }}"
                            value="{{ old('otp') }}"
                            required
                        >
                        @error('otp')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-secondary p-2">
                            {{ __('Continue') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>


@endsection
@section('content1')
    <div class="card">
        <!-- <div class="card-body">
            <div class="row">
                <div class="d-flex justify-content-center">
                    <div class="auth-header text-center">
                        <h2 class="text-secondary fw-bold">{{ __('Hi, Welcome Back') }}</h2>
                        <p class="f-16 mt-2">{{ __('Enter your credentials to continue') }}</p>
                    </div>
                </div>
            </div>

            @if (session('error'))
                <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
            @endif
            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            <form action="{{ route('login') }}" method="POST" id="loginForm" class="login-form">
                @csrf

                <div class="form-floating mb-3">
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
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

                <div class="form-floating mb-3">
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="{{ __('Password') }}" 
                        required
                    >
                    <label for="password">{{ __('Password') }}</label>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="d-flex mt-1 justify-content-between align-items-center">
                    <div class="form-check">
                        <input 
                            class="form-check-input input-primary" 
                            type="checkbox" 
                            name="remember"
                            id="remember"
                            {{ old('remember') ? 'checked' : '' }}
                        >
                        <label class="form-check-label text-muted" for="remember">
                            {{ __('Remember me') }}
                        </label>
                    </div>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-secondary">
                            {{ __('Forgot Password?') }}
                        </a>
                    @endif
                </div>

                @if (!empty($settings['google_recaptcha']) && $settings['google_recaptcha'] === 'on')
                    <div class="form-group mt-3">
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
                        {{ __('Sign In') }}
                    </button>
                </div>

                @if (!empty($registerPage) && $registerPage === 'on')
                    <hr>
                    <h5 class="d-flex justify-content-center">
                        {{ __("Don't Have An Account?") }}
                        <a class="ms-1 text-secondary" href="{{ route('register') }}">
                            {{ __('Create an account') }}
                        </a>
                    </h5>
                @endif
            </form>
        </div>
    </div> -->
@endsection
