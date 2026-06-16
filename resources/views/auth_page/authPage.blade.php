@extends('layouts.app')

@section('page-title', __('Auth Page'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item" aria-current="page">{{ __('Auth Page') }}</li>
@endsection

@php
    $profile = asset(Storage::url('upload/profile'));
    $settings = settings();
    $activeTab = session('tab', 'footer_column_1');
@endphp

@push('script-page')
<script>
    $('.location').on('click', '.location_list_remove', function() {
        if ($('.location_list').length > 1) {
            $(this).closest('.location_remove').remove();
        }
    });

    $('.location').on('click', '.location_clone', function() {
        let cloned = $(this).closest('.location').find('.location_list').first().clone();
        cloned.find('input[type="text"]').val('');
        $(this).closest('.location').find('.location_list_results').append(cloned);
    });
</script>
@endpush

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('authPage.update', $authPage->id ?? 1) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        {{-- Section Enabled --}}
                        <div class="col form-group">
                            <label for="section" class="form-label">{{ __('Section Enabled') }}</label>
                            <div class="form-check form-switch">
                                <input type="hidden" name="section" value="0">
                                <input class="form-check-input" type="checkbox" name="section" value="1" role="switch"
                                    {{ $authPage->section ?? false ? 'checked' : '' }}>
                            </div>
                        </div>

                        {{-- Image --}}
                        <div class="col form-group">
                            <label for="image" class="form-label">{{ __('Image') }}</label>
                            @if (!empty($authPage->image))
                                <a href="{{ asset(Storage::url($authPage->image)) }}" target="_blank">
                                    <i class="ti ti-eye ms-2 f-15"></i>
                                </a>
                            @endif
                            <input type="file" name="image" class="form-control">
                        </div>

                        {{-- Titles & Descriptions --}}
                        <div class="col-md-12 form-group location">
                            @if (!empty($titles) && count($titles) > 0)
                                @foreach ($titles as $index => $title)
                                    <div class="row location_list location_remove">
                                        <div class="col form-group">
                                            <label class="form-label">{{ __('Title') }}</label>
                                            <input type="text" name="title[]" class="form-control" value="{{ $title }}" placeholder="{{ __('Enter title') }}">
                                        </div>
                                        <div class="col form-group">
                                            <label class="form-label">{{ __('Sub Title') }}</label>
                                            <input type="text" name="description[]" class="form-control" value="{{ $descriptions[$index] ?? '' }}" placeholder="{{ __('Enter subtitle') }}">
                                        </div>
                                        <div class="col-auto form-group m-auto">
                                            <a href="javascript:void(0)" class="bg-danger text-white location_list_remove btn btn-md">
                                                <i class="ti ti-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="row location_list location_remove">
                                    <div class="col form-group">
                                        <label class="form-label">{{ __('Title') }}</label>
                                        <input type="text" name="title[]" class="form-control" placeholder="{{ __('Enter title') }}">
                                    </div>
                                    <div class="col form-group">
                                        <label class="form-label">{{ __('Sub Title') }}</label>
                                        <input type="text" name="description[]" class="form-control" placeholder="{{ __('Enter subtitle') }}">
                                    </div>
                                    <div class="col-auto form-group m-auto">
                                        <a href="javascript:void(0)" class="bg-danger text-white location_list_remove btn btn-md">
                                            <i class="ti ti-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            @endif

                            <div class="location_list_results"></div>

                            <div class="row">
                                <div class="col-sm-12">
                                    <a href="javascript:void(0)" class="btn btn-secondary btn-xs location_clone">
                                        <i class="ti ti-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Save Button --}}
                        <div class="row mt-3">
                            <div class="col-6"></div>
                            <div class="col-6 text-end">
                                <input type="hidden" name="tab" value="some_value">
                                <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Save') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
