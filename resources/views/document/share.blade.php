@extends('layouts.app')

@section('page-title', __('Document Details'))

@push('script-page')
<script>
"use strict";
document.addEventListener('click', function (e) {
    if (e.target.id === 'time_duration') {
        const section = document.querySelector('.time_duration');
        if (e.target.checked) {
            section.classList.remove('d-none');
        } else {
            section.classList.add('d-none');
        }
    }
});
</script>
@endpush

@section('breadcrumb')
<ul class="breadcrumb mb-0">
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('document.index') }}">{{ __('Document') }}</a>
    </li>
    <li class="breadcrumb-item active">
        {{ __('Details') }}
    </li>
</ul>
@endsection

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    @include('document.main')

                    <div class="col-lg-9">
                        <div class="email-body">
                            
                            {{-- Share Document Section --}}
                            @can('create share document')
                                <div class="row align-items-center g-2 mb-3">
                                    <div class="col">
                                        <h5>{{ __('Share Document') }}</h5>
                                    </div>
                                    <div class="col-auto">
                                        <a class="btn btn-secondary btn-sm customModal"
                                           href="#"
                                           data-size="lg"
                                           data-url="{{ route('document.add.share', $document->id) }}"
                                           data-title="{{ __('Share Document') }}">
                                            <i class="ti ti-plus me-1"></i> {{ __('Share Document') }}
                                        </a>
                                    </div>
                                </div>
                            @endcan

                            {{-- Share Document Table --}}
                            <div class="card">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th>{{ __('User Name') }}</th>
                                                <th>{{ __('Email') }}</th>
                                                <th>{{ __('Assign At') }}</th>
                                                <th>{{ __('Start Date') }}</th>
                                                <th>{{ __('End Date') }}</th>
                                                @can('delete share document')
                                                    <th>{{ __('Action') }}</th>
                                                @endcan
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($shareDocuments as $shareDocument)
                                                <tr>
                                                    <td>{{ $shareDocument->user->name ?? '-' }}</td>
                                                    <td>{{ $shareDocument->user->email ?? '-' }}</td>
                                                    <td>{{ dateFormat($shareDocument->created_at) }}</td>
                                                    <td>{{ $shareDocument->start_date ? dateFormat($shareDocument->start_date) : '-' }}</td>
                                                    <td>{{ $shareDocument->end_date ? dateFormat($shareDocument->end_date) : '-' }}</td>
                                                    
                                                    @can('delete share document')
                                                    <td>
                                                        <form action="{{ route('document.share.destroy', $shareDocument->id) }}"
                                                              method="POST"
                                                              onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                    class="btn btn-link text-danger p-0"
                                                                    data-bs-toggle="tooltip"
                                                                    title="{{ __('Delete') }}">
                                                                <i data-feather="trash-2"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                    @endcan
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">
                                                        {{ __('No data available') }}
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                        </div> {{-- email-body --}}
                    </div> {{-- col-lg-9 --}}
                </div> {{-- row --}}
            </div>
        </div>
    </div>
</div>
@endsection
