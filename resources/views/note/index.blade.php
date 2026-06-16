@extends('layouts.app')
@section('page-title')
    {{ __('Notice Board') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item" aria-current="page">{{ __('Notice Board') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <h5>{{ __('Note List') }}</h5>
                        </div>
                        @can('create note')
                            <div class="col-auto">
                                <button type="button" class="btn btn-secondary customModal" data-size="md"
                                        data-url="{{ route('note.create') }}" data-title="{{ __('Create Note') }}">
                                    <i class="ti ti-circle-plus align-text-bottom"></i> {{ __('Create Note') }}
                                </button>
                            </div>
                        @endcan
                    </div>
                </div>
                <div class="card-body">
                    @if($notes->isEmpty())
                        <div class="alert alert-info">
                            {{ __('No notes found.') }}
                        </div>
                    @else
                        <div class="row">
                            @foreach ($notes as $note)
                                <div class="col-xxl-3 col-xl-4 col-md-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-body p-3">
                                            @canany(['edit note', 'delete note'])
                                                <div class="d-flex align-items-start mb-3">
                                                    <div class="flex-grow-1 text-muted small">
                                                        {{ $note->created_at->format('d M Y, H:i') }}
                                                    </div>
                                                    <div class="flex-shrink-0">
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-link text-primary opacity-50 arrow-none dropdown-toggle"
                                                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="ti ti-dots f-16"></i>
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-end">
                                                                @can('edit note')
                                                                    <li>
                                                                        <button class="dropdown-item customModal" 
                                                                                data-url="{{ route('note.edit', $note->id) }}"
                                                                                data-title="{{ __('Edit Note') }}">
                                                                            <i class="ti ti-edit me-2"></i>{{ __('Edit') }}
                                                                        </button>
                                                                    </li>
                                                                @endcan
                                                                @can('delete note')
                                                                    <li>
                                                                        <form method="POST" action="{{ route('note.destroy', $note->id) }}" 
                                                                              class="d-inline" id="delete-note-{{ $note->id }}">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <button type="button" class="dropdown-item confirm-dialog" 
                                                                                    data-form="delete-note-{{ $note->id }}">
                                                                                <i class="ti ti-trash me-2"></i>{{ __('Delete') }}
                                                                            </button>
                                                                        </form>
                                                                    </li>
                                                                @endcan
                                                                @if($note->attachment)
                                                                    <li>
                                                                        <a class="dropdown-item" 
                                                                           href="{{ Storage::url('upload/applicant/attachment/'.$note->attachment) }}"
                                                                           target="_blank" download>
                                                                            <i class="ti ti-download me-2"></i>{{ __('Download') }}
                                                                        </a>
                                                                    </li>
                                                                @endif
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endcanany

                                            <div class="note-content">
                                                <div class="mb-3">
                                                    <h6 class="text-muted small mb-1">{{ __('Title') }}</h6>
                                                    <h5 class="mb-0">{{ $note->title }}</h5>
                                                </div>
                                                <div class="mb-3">
                                                    <h6 class="text-muted small mb-1">{{ __('Description') }}</h6>
                                                    <p class="mb-0 text-break">{{ $note->description ?? '-' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection