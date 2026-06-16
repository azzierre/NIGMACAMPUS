@extends('layouts.app')
@section('page-title')
    {{ __('System Settings') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item" aria-current="page"> {{ __('System Settings') }}</li>
@endsection
@php
    $admin_logo = getSettingsValByName('company_logo');
    $profile = asset(Storage::url('upload/profile'));
    $activeTab = session('tab', 'user_profile_settings');
@endphp
@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <ul class="nav flex-column nav-tabs account-tabs mb-3" id="myTab" role="tablist">
                                @if (Gate::check('manage account settings'))
                                    <li class="nav-item">
                                        <a class="nav-link {{ empty($activeTab) || $activeTab == 'user_profile_settings' ? ' active ' : '' }}"
                                            id="profile-tab-1" data-bs-toggle="tab" href="#user_profile_settings"
                                            role="tab" aria-selected="true">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="ti ti-user-check me-2 f-20"></i>
                                                </div>
                                                <div class="flex-grow-1 ms-2">
                                                    <h5 class="mb-0">{{ __('User Profile') }}</h5>
                                                    <small
                                                        class="text-muted">{{ __('User Account Profile Settings') }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @endif
                                @if (Gate::check('manage password settings'))
                                    <li class="nav-item">
                                        <a class="nav-link  {{ empty($activeTab) || $activeTab == 'password_settings' ? ' active ' : '' }}"
                                            id="profile-tab-2" data-bs-toggle="tab" href="#password_settings" role="tab"
                                            aria-selected="true">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="ti ti-key me-2 f-20"></i>
                                                </div>
                                                <div class="flex-grow-1 ms-2">
                                                    <h5 class="mb-0">{{ __('Password') }}</h5>
                                                    <small class="text-muted">{{ __('Password Settings') }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @endif
                                @if (Gate::check('manage general settings'))
                                    <li class="nav-item">
                                        <a class="nav-link {{ empty($activeTab) || $activeTab == 'general_settings' ? ' active ' : '' }}"
                                            id="profile-tab-3" data-bs-toggle="tab" href="#general_settings" role="tab"
                                            aria-selected="true">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="ti ti-settings me-2 f-20"></i>
                                                </div>
                                                <div class="flex-grow-1 ms-2">
                                                    <h5 class="mb-0">{{ __('General') }}</h5>
                                                    <small class="text-muted">{{ __('General Settings') }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @endif
                                @if (Gate::check('manage company settings'))
                                    <li class="nav-item">
                                        <a class="nav-link {{ empty($activeTab) || $activeTab == 'company_settings' ? ' active ' : '' }}"
                                            id="profile-tab-4" data-bs-toggle="tab" href="#company_settings" role="tab"
                                            aria-selected="true">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="ti ti-building me-2 f-20"></i>
                                                </div>
                                                <div class="flex-grow-1 ms-2">
                                                    <h5 class="mb-0">{{ __('Company') }}</h5>
                                                    <small class="text-muted">{{ __('Company Settings') }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @endif
                                @if (Gate::check('manage email settings'))
                                    <li class="nav-item">
                                        <a class="nav-link {{ empty($activeTab) || $activeTab == 'email_SMTP_settings' ? ' active ' : '' }} "
                                            id="profile-tab-5" data-bs-toggle="tab" href="#email_SMTP_settings"
                                            role="tab" aria-selected="true">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="ti ti-mail me-2 f-20"></i>
                                                </div>
                                                <div class="flex-grow-1 ms-2">
                                                    <h5 class="mb-0">{{ __('Email') }}</h5>
                                                    <small class="text-muted">{{ __('Email SMTP Settings') }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @endif
                                @if (Gate::check('manage payment settings'))
                                    <li class="nav-item">
                                        <a class="nav-link {{ empty($activeTab) || $activeTab == 'payment_settings' ? ' active ' : '' }}"
                                            id="profile-tab-6" data-bs-toggle="tab" href="#payment_settings" role="tab"
                                            aria-selected="true">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="ti ti-credit-card me-2 f-20"></i>
                                                </div>
                                                <div class="flex-grow-1 ms-2">
                                                    <h5 class="mb-0">{{ __('Payment') }}</h5>
                                                    <small class="text-muted">{{ __('Payment Settings') }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @endif
                                @if (Gate::check('manage seo settings'))
                                    <li class="nav-item">
                                        <a class="nav-link {{ empty($activeTab) || $activeTab == 'site_SEO_settings' ? ' active ' : '' }} "
                                            id="profile-tab-7" data-bs-toggle="tab" href="#site_SEO_settings" role="tab"
                                            aria-selected="true">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="ti ti-sitemap me-2 f-20"></i>
                                                </div>
                                                <div class="flex-grow-1 ms-2">
                                                    <h5 class="mb-0">{{ __('Site SEO') }}</h5>
                                                    <small class="text-muted">{{ __('Site SEO Settings') }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @endif
                                @if (Gate::check('manage google recaptcha settings'))
                                    <li class="nav-item">
                                        <a class="nav-link {{ empty($activeTab) || $activeTab == 'google_recaptcha_settings' ? ' active ' : '' }} "
                                            id="profile-tab-8" data-bs-toggle="tab" href="#google_recaptcha_settings"
                                            role="tab" aria-selected="true">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="ti ti-brand-google me-2 f-20"></i>
                                                </div>
                                                <div class="flex-grow-1 ms-2">
                                                    <h5 class="mb-0">{{ __('Google Recaptcha') }}</h5>
                                                    <small
                                                        class="text-muted">{{ __('Google Recaptcha Settings') }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @endif
                                @if (Gate::check('manage 2FA settings'))
                                    <li class="nav-item">
                                        <a class="nav-link {{ empty($activeTab) || $activeTab == '2FA' ? ' active ' : '' }} "
                                            id="profile-tab-9" data-bs-toggle="tab" href="#2FA" role="tab"
                                            aria-selected="true">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="ti ti-barcode me-2 f-20"></i>
                                                </div>
                                                <div class="flex-grow-1 ms-2">
                                                    <h5 class="mb-0">{{ __('2 Factors Authentication') }}</h5>
                                                    <small
                                                        class="text-muted">{{ __('2 Factors Authentication Settings') }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                        <div class="col-lg-8">
                            <div class="tab-content">
                                @if (Gate::check('manage account settings'))
                                    <div class="tab-pane {{ empty($activeTab) || $activeTab == 'user_profile_settings' ? ' active show ' : '' }}"
                                        id="user_profile_settings" role="tabpanel"
                                        aria-labelledby="user_profile_settings">
                                        <form action="{{ route('setting.account') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="flex-shrink-0">
                                                    <img src="{{ !empty($loginUser->profile) ? $profile . '/' . $loginUser->profile : $profile . '/avatar.png' }}"
                                                        alt="user-image" class="img-fluid rounded-circle wid-80" />
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="name" class="form-label">{{ __('Name') }}</label>
                                                        <input type="text" name="name" id="name" class="form-control" 
                                                               placeholder="{{ __('Enter your name') }}" required 
                                                               value="{{ old('name', $loginUser->name) }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="email" class="form-label">{{ __('Email Address') }}</label>
                                                        <input type="email" name="email" id="email" class="form-control" 
                                                               placeholder="{{ __('Enter your email') }}" required 
                                                               value="{{ old('email', $loginUser->email) }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="phone_number" class="form-label">{{ __('Phone Number') }}</label>
                                                        <input type="tel" name="phone_number" id="phone_number" class="form-control" 
                                                               placeholder="{{ __('Enter your Phone Number') }}" 
                                                               value="{{ old('phone_number', $loginUser->phone_number) }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="profile" class="form-label">{{ __('Profile') }}</label>
                                                        <input type="file" name="profile" id="profile" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-6"></div>
                                                <div class="col-6 text-end">
                                                    <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Save') }}</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                                @if (Gate::check('manage password settings'))
                                    <div class="tab-pane {{ !empty($activeTab) && $activeTab == 'password_settings' ? ' active show ' : '' }}"
                                        id="password_settings" role="tabpanel" aria-labelledby="password_settings">
                                        <form action="{{ route('setting.password') }}" method="POST">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="current_password" class="form-label">{{ __('Current Password') }}</label>
                                                        <input type="password" name="current_password" id="current_password" class="form-control" 
                                                               placeholder="{{ __('Enter your current password') }}" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="new_password" class="form-label">{{ __('New Password') }}</label>
                                                        <input type="password" name="new_password" id="new_password" class="form-control" 
                                                               placeholder="{{ __('Enter your new password') }}" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="confirm_password" class="form-label">{{ __('Confirm New Password') }}</label>
                                                        <input type="password" name="confirm_password" id="confirm_password" class="form-control" 
                                                               placeholder="{{ __('Enter your confirm new password') }}" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-6"></div>
                                                <div class="col-6 text-end">
                                                    <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Save') }}</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                                @if (Gate::check('manage general settings'))
                                    <div class="tab-pane {{ !empty($activeTab) && $activeTab == 'general_settings' ? ' active show ' : '' }}"
                                        id="general_settings" role="tabpanel" aria-labelledby="general_settings">
                                        <form action="{{ route('setting.general') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="application_name" class="form-label">{{ __('Application Name') }}</label>
                                                        <input type="text" name="application_name" id="application_name" class="form-control" 
                                                               placeholder="{{ __('Enter your application name') }}" required 
                                                               value="{{ old('application_name', $settings['app_name'] ?? env('APP_NAME')) }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="copyright" class="form-label">{{ __('Copyright') }}</label>
                                                        <input type="text" name="copyright" id="copyright" class="form-control" 
                                                               placeholder="{{ __('Enter copyright ') }}" 
                                                               value="{{ old('copyright', $settings['copyright'] ?? '') }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="logo" class="form-label">{{ __('Logo') }}</label>
                                                        <a href="{{ asset(Storage::url('upload/logo/')) . '/' . (isset($admin_logo) && !empty($admin_logo) ? $admin_logo : 'logo.png') }}"
                                                            target="_blank"><i class="ti ti-eye ms-2 f-15"></i></a>
                                                        <input type="file" name="logo" id="logo" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="favicon" class="form-label">{{ __('Favicon') }}</label>
                                                        <a href="{{ asset(Storage::url('upload/logo')) . '/' . ($settings['company_favicon'] ?? '') }}"
                                                            target="_blank"><i class="ti ti-eye ms-2 f-15"></i></a>
                                                        <input type="file" name="favicon" id="favicon" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="light_logo" class="form-label">{{ __('Light Logo') }}</label>
                                                        <a href="{{ asset(Storage::url('upload/logo')) . '/' . ($settings['light_logo'] ?? '') }}"
                                                            target="_blank"><i class="ti ti-eye ms-2 f-15"></i></a>
                                                        <input type="file" name="light_logo" id="light_logo" class="form-control">
                                                    </div>
                                                </div>
                                                @if (\Auth::user()->type == 'super admin')
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="landing_logo" class="form-label">{{ __('Landing Page Logo') }}</label>
                                                            <a href="{{ asset(Storage::url('upload/logo/landing_logo.png')) }}"
                                                                target="_blank"><i class="ti ti-eye ms-2 f-15"></i></a>
                                                            <input type="file" name="landing_logo" id="landing_logo" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="owner_email_verification" class="form-label">{{ __('Owner Email Verification') }}</label>
                                                            <div class="form-check form-switch">
                                                                <input class="form-check-input" type="checkbox"
                                                                    id="owner_email_verification"
                                                                    name="owner_email_verification"
                                                                    {{ ($settings['owner_email_verification'] ?? '') == 'on' ? 'checked' : '' }}>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="register_page" class="form-label">{{ __('Registration Page') }}</label>
                                                            <div class="form-check form-switch">
                                                                <input class="form-check-input" type="checkbox"
                                                                    id="register_page" name="register_page"
                                                                    {{ ($settings['register_page'] ?? '') == 'on' ? 'checked' : '' }}>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="landing_page" class="form-label">{{ __('Landing Page') }}</label>
                                                            <div class="form-check form-switch">
                                                                <input class="form-check-input" type="checkbox"
                                                                    id="landing_page" name="landing_page"
                                                                    {{ ($settings['landing_page'] ?? '') == 'on' ? 'checked' : '' }}>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="pricing_feature" class="form-label">{{ __('Pricing Feature') }}</label>
                                                            <div class="form-check form-switch">
                                                                <input type="hidden" name="pricing_feature" value="off">
                                                                <input class="form-check-input" type="checkbox"
                                                                    id="pricing_feature" name="pricing_feature"
                                                                    value="on"
                                                                    {{ ($settings['pricing_feature'] ?? '') == 'on' ? 'checked' : '' }}>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-6"></div>
                                                <div class="col-6 text-end">
                                                    <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Save') }}</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                                @if (Gate::check('manage company settings'))
                                    <div class="tab-pane {{ !empty($activeTab) && $activeTab == 'company_settings' ? ' active show ' : '' }}"
                                        id="company_settings" role="tabpanel" aria-labelledby="company_settings">
                                        <form action="{{ route('setting.company') }}" method="POST">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label for="company_name" class="form-label">{{ __('Name') }}</label>
                                                    <input type="text" name="company_name" id="company_name" class="form-control" 
                                                           placeholder="{{ __('Enter company name') }}" 
                                                           value="{{ old('company_name', $settings['company_name'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="company_email" class="form-label">{{ __('Email') }}</label>
                                                    <input type="email" name="company_email" id="company_email" class="form-control" 
                                                           placeholder="{{ __('Enter company email') }}" 
                                                           value="{{ old('company_email', $settings['company_email'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="company_phone" class="form-label">{{ __('Phone Number') }}</label>
                                                    <input type="tel" name="company_phone" id="company_phone" class="form-control" 
                                                           placeholder="{{ __('Enter company phone') }}" 
                                                           value="{{ old('company_phone', $settings['company_phone'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="company_address" class="form-label">{{ __('Address') }}</label>
                                                    <textarea name="company_address" id="company_address" class="form-control" rows="2">{{ old('company_address', $settings['company_address'] ?? '') }}</textarea>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="CURRENCY_SYMBOL" class="form-label">{{ __('Currency Icon') }}</label>
                                                    <input type="text" name="CURRENCY_SYMBOL" id="CURRENCY_SYMBOL" class="form-control" 
                                                           placeholder="{{ __('Enter currency symbol') }}" 
                                                           value="{{ old('CURRENCY_SYMBOL', $settings['CURRENCY_SYMBOL'] ?? '') }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="timezone" class="form-label text-dark">{{ __('Timezone') }}</label>
                                                    <select type="text" name="timezone" class="form-control basic-select" id="timezone">
                                                        <option value="">{{ __('Select Timezone') }}</option>
                                                        @foreach ($timezones as $k => $timezone)
                                                            <option value="{{ $k }}"
                                                                {{ ($settings['timezone'] ?? '') == $k ? 'selected' : '' }}>
                                                                {{ $timezone }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="form-group col-md-3">
                                                    <label for="company_date_format" class="form-label">{{ __('System Date Format') }}</label>
                                                    <div>
                                                        <div class="custom-control custom-radio">
                                                            <input type="radio" id="company_date_format1"
                                                                name="company_date_format" class="custom-control-input"
                                                                value="M j, Y"
                                                                {{ ($settings['company_date_format'] ?? '') == 'M j, Y' ? 'checked' : '' }}>
                                                            <label class="custom-control-label"
                                                                for="company_date_format1">{{ date('M d,Y') }}</label>
                                                        </div>
                                                        <div class="custom-control custom-radio">
                                                            <input type="radio" id="company_date_format2"
                                                                name="company_date_format" class="custom-control-input"
                                                                value="y-m-d"
                                                                {{ ($settings['company_date_format'] ?? '') == 'y-m-d' ? 'checked' : '' }}>
                                                            <label class="custom-control-label"
                                                                for="company_date_format2">{{ date('y-m-d') }}</label>
                                                        </div>
                                                        <div class="custom-control custom-radio">
                                                            <input type="radio" id="company_date_format3"
                                                                name="company_date_format" class="custom-control-input"
                                                                value="d-m-y"
                                                                {{ ($settings['company_date_format'] ?? '') == 'd-m-y' ? 'checked' : '' }}>
                                                            <label class="custom-control-label"
                                                                for="company_date_format3">{{ date('d-m-y') }}</label>
                                                        </div>
                                                        <div class="custom-control custom-radio">
                                                            <input type="radio" id="company_date_format4"
                                                                name="company_date_format" class="custom-control-input"
                                                                value="m-d-y"
                                                                {{ ($settings['company_date_format'] ?? '') == 'm-d-y' ? 'checked' : '' }}>
                                                            <label class="custom-control-label"
                                                                for="company_date_format4">{{ date('m-d-y') }}</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <label for="company_time_format" class="form-label">{{ __('System Time Format') }}</label>
                                                    <div>
                                                        <div class="custom-control custom-radio">
                                                            <input type="radio" id="company_time_format1"
                                                                name="company_time_format" class="custom-control-input"
                                                                value="H:i"
                                                                {{ ($settings['company_time_format'] ?? '') == 'H:i' ? 'checked' : '' }}>
                                                            <label class="custom-control-label"
                                                                for="company_time_format1">{{ date('H:i') }}</label>
                                                        </div>
                                                        <div class="custom-control custom-radio">
                                                            <input type="radio" id="company_time_format2"
                                                                name="company_time_format" class="custom-control-input"
                                                                value="g:i A"
                                                                {{ ($settings['company_time_format'] ?? '') == 'g:i A' ? 'checked' : '' }}>
                                                            <label class="custom-control-label"
                                                                for="company_time_format2">{{ date('g:i A') }}</label>
                                                        </div>
                                                        <div class="custom-control custom-radio">
                                                            <input type="radio" id="company_time_format3"
                                                                name="company_time_format" class="custom-control-input"
                                                                value="g:i a"
                                                                {{ ($settings['company_time_format'] ?? '') == 'g:i a' ? 'checked' : '' }}>
                                                            <label class="custom-control-label"
                                                                for="company_time_format3">{{ date('g:i a') }}</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-6"></div>
                                                <div class="col-6 text-end">
                                                    <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Save') }}</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                                @if (Gate::check('manage email settings'))
                                    <div class="tab-pane {{ !empty($activeTab) && $activeTab == 'email_SMTP_settings' ? ' active show ' : '' }}"
                                        id="email_SMTP_settings" role="tabpanel" aria-labelledby="email_SMTP_settings">
                                        <form action="{{ route('setting.smtp') }}" method="POST">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label for="sender_name" class="form-label">{{ __('Sender Name') }}</label>
                                                    <input type="text" name="sender_name" id="sender_name" class="form-control" 
                                                           placeholder="{{ __('Enter sender name') }}" 
                                                           value="{{ old('sender_name', $settings['FROM_NAME'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="sender_email" class="form-label">{{ __('Sender Email') }}</label>
                                                    <input type="email" name="sender_email" id="sender_email" class="form-control" 
                                                           placeholder="{{ __('Enter sender email') }}" 
                                                           value="{{ old('sender_email', $settings['FROM_EMAIL'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="server_driver" class="form-label">{{ __('SMTP Driver') }}</label>
                                                    <input type="text" name="server_driver" id="server_driver" class="form-control" 
                                                           placeholder="{{ __('Enter smtp driver') }}" 
                                                           value="{{ old('server_driver', $settings['SERVER_DRIVER'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="server_host" class="form-label">{{ __('SMTP Host') }}</label>
                                                    <input type="text" name="server_host" id="server_host" class="form-control" 
                                                           placeholder="{{ __('Enter smtp host') }}" 
                                                           value="{{ old('server_host', $settings['SERVER_HOST'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="server_username" class="form-label">{{ __('SMTP Username') }}</label>
                                                    <input type="text" name="server_username" id="server_username" class="form-control" 
                                                           placeholder="{{ __('Enter smtp username') }}" 
                                                           value="{{ old('server_username', $settings['SERVER_USERNAME'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="server_password" class="form-label">{{ __('SMTP Password') }}</label>
                                                    <input type="password" name="server_password" id="server_password" class="form-control" 
                                                           placeholder="{{ __('Enter smtp password') }}" 
                                                           value="{{ old('server_password', $settings['SERVER_PASSWORD'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="server_encryption" class="form-label">{{ __('SMTP Encryption') }}</label>
                                                    <input type="text" name="server_encryption" id="server_encryption" class="form-control" 
                                                           placeholder="{{ __('Enter smtp encryption') }}" 
                                                           value="{{ old('server_encryption', $settings['SERVER_ENCRYPTION'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="server_port" class="form-label">{{ __('SMTP Port') }}</label>
                                                    <input type="text" name="server_port" id="server_port" class="form-control" 
                                                           placeholder="{{ __('Enter smtp port') }}" 
                                                           value="{{ old('server_port', $settings['SERVER_PORT'] ?? '') }}">
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-6"></div>
                                                <div class="col-6  text-end">
                                                    <a href="#" data-size="md"
                                                        data-url="{{ route('setting.smtp.test') }}"
                                                        data-title="{{ __('Add Email') }}"
                                                        class='btn btn-primary btn-rounded customModal me-1'>
                                                        {{ __('Test Mail') }} </a>
                                                    <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Save') }}</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                                @if (Gate::check('manage payment settings'))
                                    <div class="tab-pane {{ !empty($activeTab) && $activeTab == 'payment_settings' ? ' active show ' : '' }}"
                                        id="payment_settings" role="tabpanel" aria-labelledby="payment_settings">
                                        <form action="{{ route('setting.payment') }}" method="POST">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label for="CURRENCY_SYMBOL" class="form-label">{{ __('Currency Icon') }}</label>
                                                    <input type="text" name="CURRENCY_SYMBOL" id="CURRENCY_SYMBOL" class="form-control" 
                                                           placeholder="{{ __('Enter currency icon') }}" required 
                                                           value="{{ old('CURRENCY_SYMBOL', $settings['CURRENCY_SYMBOL'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="CURRENCY" class="form-label">{{ __('Currency Code') }}</label>
                                                    <input type="text" name="CURRENCY" id="CURRENCY" class="form-control font-style" 
                                                           placeholder="{{ __('Enter currency code') }}" required 
                                                           value="{{ old('CURRENCY', $settings['CURRENCY'] ?? '') }}">
                                                </div>
                                            </div>
                                            <hr>
                                            {{-- ------------------------Stripe Payment settings------------------------------- --}}
                                            <div class="row mt-2">
                                                <div class="col-auto">
                                                    <label for="stripe_payment" class="form-label">{{ __('Stripe Payment') }}</label>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="form-check custom-chek">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="stripe_payment" id="stripe_payment"
                                                                {{ ($settings['STRIPE_PAYMENT'] ?? '') == 'on' ? 'checked' : '' }}>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label for="stripe_key" class="form-label">{{ __('Account Key') }}</label>
                                                    <input type="text" name="stripe_key" id="stripe_key" class="form-control" 
                                                           placeholder="{{ __('Enter stripe key') }}" 
                                                           value="{{ old('stripe_key', $settings['STRIPE_KEY'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="stripe_secret" class="form-label">{{ __('Account Secret Key') }}</label>
                                                    <input type="password" name="stripe_secret" id="stripe_secret" class="form-control" 
                                                           placeholder="{{ __('Enter stripe secret') }}" 
                                                           value="{{ old('stripe_secret', $settings['STRIPE_SECRET'] ?? '') }}">
                                                </div>
                                            </div>
                                            <hr>
                                            {{-- ------------------------Paypal Payment settings------------------------------- --}}
                                            <div class="row mt-2">
                                                <div class="col-auto">
                                                    <label for="paypal_payment" class="form-label">{{ __('Paypal Payment') }}</label>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="form-check custom-chek">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="paypal_payment" id="paypal_payment"
                                                                {{ ($settings['paypal_payment'] ?? '') == 'on' ? 'checked' : '' }}>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label class="form-label me-2">{{ __('Account Mode') }}</label>
                                                    <div class="form-check custom-chek form-check-inline">
                                                        <input class="form-check-input" type="radio" value="sandbox"
                                                            id="sandbox" name="paypal_mode"
                                                            {{ ($settings['paypal_mode'] ?? '') == 'sandbox' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="sandbox">{{ __('Sandbox') }}
                                                        </label>
                                                    </div>
                                                    <div class="form-check custom-chek form-check-inline">
                                                        <input class="form-check-input" type="radio" value="live"
                                                            id="live" name="paypal_mode"
                                                            {{ ($settings['paypal_mode'] ?? '') == 'live' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="live">{{ __('Live') }}
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="paypal_client_id" class="form-label">{{ __('Account Client ID') }}</label>
                                                    <input type="text" name="paypal_client_id" id="paypal_client_id" class="form-control" 
                                                           placeholder="{{ __('Enter client id') }}" 
                                                           value="{{ old('paypal_client_id', $settings['paypal_client_id'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="paypal_secret_key" class="form-label">{{ __('Account Secret Key') }}</label>
                                                    <input type="password" name="paypal_secret_key" id="paypal_secret_key" class="form-control" 
                                                           placeholder="{{ __('Enter secret key') }}" 
                                                           value="{{ old('paypal_secret_key', $settings['paypal_secret_key'] ?? '') }}">
                                                </div>
                                            </div>
                                            <hr>
                                            {{-- ------------------------Bank Transfer settings------------------------------- --}}
                                            <div class="row mt-2">
                                                <div class="col-auto">
                                                    <label for="bank_transfer_payment" class="form-label">{{ __('Bank Transfer Payment') }}</label>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="form-check custom-chek">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="bank_transfer_payment" id="bank_transfer_payment"
                                                                {{ ($settings['bank_transfer_payment'] ?? '') == 'on' ? 'checked' : '' }}>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label for="bank_name" class="form-label">{{ __('Bank Name') }}</label>
                                                    <input type="text" name="bank_name" id="bank_name" class="form-control" 
                                                           placeholder="{{ __('Enter bank name') }}" 
                                                           value="{{ old('bank_name', $settings['bank_name'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="bank_holder_name" class="form-label">{{ __('Bank Holder Name') }}</label>
                                                    <input type="text" name="bank_holder_name" id="bank_holder_name" class="form-control" 
                                                           placeholder="{{ __('Enter bank holder name') }}" 
                                                           value="{{ old('bank_holder_name', $settings['bank_holder_name'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="bank_account_number" class="form-label">{{ __('Bank Account Number') }}</label>
                                                    <input type="text" name="bank_account_number" id="bank_account_number" class="form-control" 
                                                           placeholder="{{ __('Enter bank account number') }}" 
                                                           value="{{ old('bank_account_number', $settings['bank_account_number'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="bank_ifsc_code" class="form-label">{{ __('Bank IFSC') }}</label>
                                                    <input type="text" name="bank_ifsc_code" id="bank_ifsc_code" class="form-control" 
                                                           placeholder="{{ __('Enter bank ifsc code') }}" 
                                                           value="{{ old('bank_ifsc_code', $settings['bank_ifsc_code'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="bank_other_details" class="form-label">{{ __('Other Details') }}</label>
                                                    <textarea name="bank_other_details" id="bank_other_details" class="form-control" rows="1" 
                                                              placeholder="{{ __('Enter bank other details') }}">{{ old('bank_other_details', $settings['bank_other_details'] ?? '') }}</textarea>
                                                </div>
                                            </div>
                                            <hr>
                                            {{-- ------------------------Flutterwave settings------------------------------- --}}
                                            <div class="row mt-2">
                                                <div class="col-auto">
                                                    <label for="flutterwave_payment" class="form-label">{{ __('Flutterwave Payment') }}</label>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="form-check custom-chek">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="flutterwave_payment" id="flutterwave_payment"
                                                                {{ ($settings['flutterwave_payment'] ?? '') == 'on' ? 'checked' : '' }}>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label for="flutterwave_public_key" class="form-label">{{ __('Public Key') }}</label>
                                                    <input type="text" name="flutterwave_public_key" id="flutterwave_public_key" class="form-control" 
                                                           placeholder="{{ __('Enter flutterwave public key') }}" 
                                                           value="{{ old('flutterwave_public_key', $settings['flutterwave_public_key'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="flutterwave_secret_key" class="form-label">{{ __('Secret Key') }}</label>
                                                    <input type="password" name="flutterwave_secret_key" id="flutterwave_secret_key" class="form-control" 
                                                           placeholder="{{ __('Enter flutterwave secret key') }}" 
                                                           value="{{ old('flutterwave_secret_key', $settings['flutterwave_secret_key'] ?? '') }}">
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-6"></div>
                                                <div class="col-6 text-end">
                                                    <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Save') }}</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                                @if (Gate::check('manage seo settings'))
                                    <div class="tab-pane {{ !empty($activeTab) && $activeTab == 'site_SEO_settings' ? ' active show ' : '' }}"
                                        id="site_SEO_settings" role="tabpanel" aria-labelledby="site_SEO_settings">
                                        <form action="{{ route('setting.site.seo') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <div class="col-xl-12 col-lg-12">
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="meta_seo_title" class="form-label">{{ __('Meta Title') }}</label>
                                                                        <input type="text" name="meta_seo_title" id="meta_seo_title" class="form-control" 
                                                                               placeholder="{{ __('Enter meta SEO title') }}" required 
                                                                               value="{{ old('meta_seo_title', $settings['meta_seo_title'] ?? '') }}">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="meta_seo_keyword" class="form-label">{{ __('Meta Keyword') }}</label>
                                                                        <input type="text" name="meta_seo_keyword" id="meta_seo_keyword" class="form-control" 
                                                                               placeholder="{{ __('Enter meta SEO keyword') }}" required 
                                                                               value="{{ old('meta_seo_keyword', $settings['meta_seo_keyword'] ?? '') }}">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="meta_seo_description" class="form-label">{{ __('Meta Description') }}</label>
                                                                        <textarea name="meta_seo_description" id="meta_seo_description" class="form-control" 
                                                                                  placeholder="{{ __('Enter meta SEO description') }}" required rows="2">{{ old('meta_seo_description', $settings['meta_seo_description'] ?? '') }}</textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="meta_seo_image" class="form-label">{{ __('Meta Image') }}</label>
                                                                        <input type="file" name="meta_seo_image" id="meta_seo_image" class="form-control">
                                                                    </div>
                                                                </div>
                                                                @if (!empty($settings['meta_seo_image']))
                                                                    <div class="col-12 mt-20">
                                                                        <img src="{{ asset(Storage::url('upload/seo')) . '/' . $settings['meta_seo_image'] }}"
                                                                            class="setting-logo" alt="">
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <div class="row mt-3">
                                                                <div class="col-6"></div>
                                                                <div class="col-6 text-end">
                                                                    <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Save') }}</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                                @if (Gate::check('manage google recaptcha settings'))
                                    <div class="tab-pane {{ !empty($activeTab) && $activeTab == 'google_recaptcha_settings' ? ' active show ' : '' }}"
                                        id="google_recaptcha_settings" role="tabpanel"
                                        aria-labelledby="google_recaptcha_settings">
                                        <form action="{{ route('setting.google.recaptcha') }}" method="POST">
                                            @csrf
                                            <div class="row mt-2">
                                                <div class="col-auto">
                                                    <label for="google_recaptcha" class="form-label">{{ __('Google ReCaptch Enable') }}</label>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="form-check custom-chek">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="google_recaptcha" id="google_recaptcha"
                                                                {{ ($settings['google_recaptcha'] ?? '') == 'on' ? 'checked' : '' }}>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label for="recaptcha_key" class="form-label">{{ __('Recaptcha Key') }}</label>
                                                    <input type="text" name="recaptcha_key" id="recaptcha_key" class="form-control" 
                                                           placeholder="{{ __('Enter recaptcha key') }}" 
                                                           value="{{ old('recaptcha_key', $settings['recaptcha_key'] ?? '') }}">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="recaptcha_secret" class="form-label">{{ __('Recaptcha Secret') }}</label>
                                                    <input type="password" name="recaptcha_secret" id="recaptcha_secret" class="form-control" 
                                                           placeholder="{{ __('Enter recaptcha secret') }}" 
                                                           value="{{ old('recaptcha_secret', $settings['recaptcha_secret'] ?? '') }}">
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-6"></div>
                                                <div class="col-6 text-end">
                                                    <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Save') }}</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                                @if (Gate::check('manage 2FA settings'))
                                    <div class="tab-pane {{ !empty($activeTab) && $activeTab == '2FA' ? ' active show ' : '' }}"
                                        id="2FA" role="tabpanel" aria-labelledby="2FA">
                                        <form action="{{ route('setting.twofa.enable') }}" method="POST">
                                            @csrf
                                            <div class="row mt-2">
                                                <div class="col-12">
                                                    @if (empty(\Auth::user()->twofa_secret))
                                                        <label class="form-label">
                                                            {{ __('2-factors authentication is currently') }}
                                                            <span class='badge bg-warning'>{{ __('disabled') }}</span>.
                                                            {{ __('To enable') }}:
                                                        </label>
                                                    @else
                                                        <h5>
                                                            {{ __('2-factors authentication is currently enable.') }}
                                                            <a href="{{ route('2fa.disable') }}" class="ms-2">
                                                                <span
                                                                    class='btn btn-danger btn-rounded'>{{ __('click to disabled') }}</span>
                                                            </a>
                                                        </h5>
                                                    @endif
                                                </div>
                                                @if (empty(\Auth::user()->twofa_secret))
                                                    <div class="col-12">
                                                        <ol class="list-left-align mt-10">
                                                            <li>
                                                                {!! __('Open your OTP app and <b>scan the following QR-code') !!}</b>
                                                                <p class="text-center">
                                                                    <img src="{!! QrCode2FA() !!}" alt="2FA">
                                                                </p>
                                                            </li>
                                                            <li>
                                                                {{ __('Generate a One Time Password (OTP) and enter the value below.') }}
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <input name="otp"
                                                                            class="form-control mr-1{{ $errors->has('otp') ? ' is-invalid' : '' }}"
                                                                            type="number" min="0" max="999999"
                                                                            step="1" required autocomplete="off">
                                                                        @if ($errors->has('otp'))
                                                                            <span class="invalid-feedback text-left">
                                                                                <strong>{{ $errors->first('otp') }}</strong>
                                                                            </span>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </ol>
                                                    </div>
                                                @endif
                                            </div>
                                            @if (empty(\Auth::user()->twofa_secret))
                                                <div class="row mt-3">
                                                    <div class="col-12 text-end">
                                                        <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Verify') }}</button>
                                                    </div>
                                                </div>
                                            @endif
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection