@extends('layouts.app')
@section('page-title')
    {{ __('System Settings') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item" aria-current="page"> {{ __('System Settings') }}</li>
@endsection
@php
    $profile = asset(Storage::url('upload/profile'));
    $settings = settings();
    $activeTab = session('tab', 'footer_column_1');
@endphp
@push('script-page')
    <script>
        $(document).ready(function() {
        });
    </script>
@endpush
@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="row setting_page_cnt">
                        <div class="col-lg-4">
                            <ul class="nav flex-column nav-tabs account-tabs mb-3" id="myTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link {{ empty($activeTab) || $activeTab == 'footer_column_1' ? ' active ' : '' }}" id="profile-tab-1" data-bs-toggle="tab"
                                        href="#footer_column_1" role="tab" aria-selected="true">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="ti-view-list me-2 f-20"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-2">
                                                <h5 class="mb-0">{{ $settings['footer_column_1'] }}</h5>
                                                <small class="text-muted">{{ __('Footer Column 1 Settings') }}</small>
                                            </div>
                                        </div>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ empty($activeTab) || $activeTab == 'footer_column_2' ? ' active ' : '' }}" id="profile-tab-2" data-bs-toggle="tab" href="#footer_column_2"
                                        role="tab" aria-selected="true">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="ti-view-list me-2 f-20"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-2">
                                                <h5 class="mb-0">{{ $settings['footer_column_2'] }}</h5>
                                                <small class="text-muted">{{ __('Footer Column 2 Settings') }}</small>
                                            </div>
                                        </div>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ empty($activeTab) || $activeTab == 'footer_column_3' ? ' active ' : '' }}" id="profile-tab-3" data-bs-toggle="tab" href="#footer_column_3"
                                        role="tab" aria-selected="true">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="ti-view-list me-2 f-20"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-2">
                                                <h5 class="mb-0">{{ $settings['footer_column_3'] }}</h5>
                                                <small class="text-muted">{{ __('Footer Column 3 Settings') }}</small>
                                            </div>
                                        </div>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ empty($activeTab) || $activeTab == 'footer_column_4' ? ' active ' : '' }}" id="profile-tab-4" data-bs-toggle="tab" href="#footer_column_4"
                                        role="tab" aria-selected="true">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="ti-view-list me-2 f-20"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-2">
                                                <h5 class="mb-0">{{ $settings['footer_column_4'] }}</h5>
                                                <small class="text-muted">{{ __('Footer Column 4 Settings') }}</small>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-8">
                            @if (Gate::check('edit footer'))
                                <div class="tab-content">
                                    <div class="tab-pane  {{ !empty($activeTab) && $activeTab == 'footer_column_1' ? ' active show ' : '' }}" id="footer_column_1" role="tabpanel"
                                        aria-labelledby="footer_column_1">
                                        <form method="POST" action="{{ route('setting.footer') }}">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="footer_column_1" class="form-label">{{ __('Name') }}</label>
                                                        <input type="text" name="footer_column_1" class="form-control" 
                                                               value="{{ $settings['footer_column_1'] }}" 
                                                               placeholder="{{ __('Enter your name') }}" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="footer_column_1_pages" class="form-label">{{ __('Page') }}</label>
                                                        <select name="footer_column_1_pages[]" class="form-control hidesearch" multiple>
                                                            @foreach($pages as $key => $page)
                                                                <option value="{{ $key }}" 
                                                                    @if(!empty($settings['footer_column_1_pages']) && in_array($key, json_decode($settings['footer_column_1_pages'], true)))
                                                                        selected
                                                                    @endif>
                                                                    {{ $page }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="footer_column_1_enabled" class="form-label">{{ __('Footer Column 1 Enabled') }}</label>
                                                        <div class="form-check form-switch">
                                                            <input type="hidden" name="footer_column_1_enabled" value="deactive">
                                                            <input type="checkbox" name="footer_column_1_enabled" class="form-check-input" role="switch" 
                                                                   id="footer_column_1_enabled" value="active"
                                                                   @if(!empty($settings['footer_column_1_enabled']) && $settings['footer_column_1_enabled'] == 'active') checked @endif>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-6"></div>
                                                <div class="col-6 text-end">
                                                    <input type="hidden" name="tab" value="footer_column_1">
                                                    <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Save') }}</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                    <div class="tab-pane  {{ !empty($activeTab) && $activeTab == 'footer_column_2' ? ' active show ' : '' }} " id="footer_column_2" role="tabpanel"
                                        aria-labelledby="footer_column_2">
                                        <form method="POST" action="{{ route('setting.footer') }}">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="footer_column_2" class="form-label">{{ __('Name') }}</label>
                                                        <input type="text" name="footer_column_2" class="form-control" 
                                                               value="{{ $settings['footer_column_2'] }}" 
                                                               placeholder="{{ __('Enter your name') }}" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="footer_column_2_pages" class="form-label">{{ __('Page') }}</label>
                                                        <select name="footer_column_2_pages[]" class="form-control hidesearch" multiple>
                                                            @foreach($pages as $key => $page)
                                                                <option value="{{ $key }}" 
                                                                    @if(!empty($settings['footer_column_2_pages']) && in_array($key, json_decode($settings['footer_column_2_pages'], true)))
                                                                        selected
                                                                    @endif>
                                                                    {{ $page }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="footer_column_2_enabled" class="form-label">{{ __('Footer Column 2 Enabled') }}</label>
                                                        <div class="form-check form-switch">
                                                            <input type="hidden" name="footer_column_2_enabled" value="deactive">
                                                            <input type="checkbox" name="footer_column_2_enabled" class="form-check-input" role="switch" 
                                                                   id="footer_column_2_enabled" value="active"
                                                                   @if(!empty($settings['footer_column_2_enabled']) && $settings['footer_column_2_enabled'] == 'active') checked @endif>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-6"></div>
                                                <div class="col-6 text-end">
                                                    <input type="hidden" name="tab" value="footer_column_2">
                                                    <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Save') }}</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                    <div class="tab-pane  {{ !empty($activeTab) && $activeTab == 'footer_column_3' ? ' active show ' : '' }} " id="footer_column_3" role="tabpanel"
                                        aria-labelledby="footer_column_3">
                                        <form method="POST" action="{{ route('setting.footer') }}">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="footer_column_3" class="form-label">{{ __('Name') }}</label>
                                                        <input type="text" name="footer_column_3" class="form-control" 
                                                               value="{{ $settings['footer_column_3'] }}" 
                                                               placeholder="{{ __('Enter your name') }}" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="footer_column_3_pages" class="form-label">{{ __('Page') }}</label>
                                                        <select name="footer_column_3_pages[]" class="form-control hidesearch" multiple>
                                                            @foreach($pages as $key => $page)
                                                                <option value="{{ $key }}" 
                                                                    @if(!empty($settings['footer_column_3_pages']) && in_array($key, json_decode($settings['footer_column_3_pages'], true)))
                                                                        selected
                                                                    @endif>
                                                                    {{ $page }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="footer_column_3_enabled" class="form-label">{{ __('Footer Column 3 Enabled') }}</label>
                                                        <div class="form-check form-switch">
                                                            <input type="hidden" name="footer_column_3_enabled" value="deactive">
                                                            <input type="checkbox" name="footer_column_3_enabled" class="form-check-input" role="switch" 
                                                                   id="footer_column_3_enabled" value="active"
                                                                   @if(!empty($settings['footer_column_3_enabled']) && $settings['footer_column_3_enabled'] == 'active') checked @endif>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-6"></div>
                                                <div class="col-6 text-end">
                                                    <input type="hidden" name="tab" value="footer_column_3">
                                                    <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Save') }}</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                    <div class="tab-pane  {{ !empty($activeTab) && $activeTab == 'footer_column_4' ? ' active show ' : '' }} " id="footer_column_4" role="tabpanel"
                                        aria-labelledby="footer_column_4">
                                        <form method="POST" action="{{ route('setting.footer') }}">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="footer_column_4" class="form-label">{{ __('Name') }}</label>
                                                        <input type="text" name="footer_column_4" class="form-control" 
                                                               value="{{ $settings['footer_column_4'] }}" 
                                                               placeholder="{{ __('Enter your name') }}" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="footer_column_4_pages" class="form-label">{{ __('Page') }}</label>
                                                        <select name="footer_column_4_pages[]" class="form-control hidesearch" multiple>
                                                            @foreach($pages as $key => $page)
                                                                <option value="{{ $key }}" 
                                                                    @if(!empty($settings['footer_column_4_pages']) && in_array($key, json_decode($settings['footer_column_4_pages'], true)))
                                                                        selected
                                                                    @endif>
                                                                    {{ $page }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="footer_column_4_enabled" class="form-label">{{ __('Footer Column 4 Enabled') }}</label>
                                                        <div class="form-check form-switch">
                                                            <input type="hidden" name="footer_column_4_enabled" value="deactive">
                                                            <input type="checkbox" name="footer_column_4_enabled" class="form-check-input" role="switch" 
                                                                   id="footer_column_4_enabled" value="active"
                                                                   @if(!empty($settings['footer_column_4_enabled']) && $settings['footer_column_4_enabled'] == 'active') checked @endif>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-6"></div>
                                                <div class="col-6 text-end">
                                                    <input type="hidden" name="tab" value="footer_column_4">
                                                    <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Save') }}</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection