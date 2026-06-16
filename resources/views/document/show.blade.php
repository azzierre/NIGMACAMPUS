@extends('layouts.app')
@section('page-title')
    {{ __('Document Details') }}
@endsection

@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('document.index') }}">{{ __('Document') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Details') }}</a>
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
                            <div class="card">
                                <div class="row align-items-center g-2 px-3 pt-3">
                                    <div class="col">
                                        <h5>{{ __('Basic Details') }}</h5>
                                    </div>
                                    <div class="col-auto">
                                        @can('edit document')
                                            <a class="btn btn-secondary" data-bs-toggle="tooltip"
                                                title="{{ __('Preview') }}"
                                                href="{{ !empty($latestVersion->document) ? asset(Storage::url('upload/document/' . $latestVersion->document)) : '#' }}"
                                                target="_blank">
                                                <i data-feather="maximize"></i>
                                            </a>
                                        @endcan
                                        @can('download document')
                                            <a class="btn btn-secondary" data-bs-toggle="tooltip"
                                                title="{{ __('Download') }}"
                                                href="{{ !empty($latestVersion->document) ? asset(Storage::url('upload/document/' . $latestVersion->document)) : '#' }}">
                                                <i data-feather="download"></i>
                                            </a>
                                        @endcan
                                        @can('preview document')
                                            <a class="btn btn-secondary customModal" data-bs-toggle="tooltip"
                                                title="{{ __('Edit') }}"
                                                href="#"
                                                data-url="{{ route('document.edit', $document->id) }}"
                                                data-title="{{ __('Edit Support') }}">
                                                <i data-feather="edit"></i>
                                            </a>
                                        @endcan
                                    </div>
                                </div>

                                <div class="row p-3">
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tbody>
                                                <tr>
                                                    <td class="text-muted py-1"><b>{{ __('Document Name') }}</b></td>
                                                    <td class="py-1">{{ $document->name }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted py-1"><b>{{ __('Category') }}</b></td>
                                                    <td class="py-1">
                                                        {{ $document->category->title ?? '-' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted py-1"><b>{{ __('Sub Category') }}</b></td>
                                                    <td class="py-1">
                                                        {{ $document->subCategory->title ?? '-' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted py-1"><b>{{ __('Created By') }}</b></td>
                                                    <td class="py-1">
                                                        {{ $document->createdBy->name ?? '' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted py-1"><b>{{ __('Created At') }}</b></td>
                                                    <td class="py-1">{{ dateFormat($document->created_at) }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted py-1"><b>{{ __('Tags') }}</b></td>
                                                    <td class="py-1">
                                                        @foreach ($document->tags() as $tag)
                                                            {{ $tag->title }}@if(!$loop->last),@endif
                                                        @endforeach
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted py-1"><b>{{ __('Description') }}</b></td>
                                                    <td class="py-1">{{ $document->description }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                {{-- Contoh form delete untuk Laravel 11/12 --}}
                                @can('delete document')
                                    <form action="{{ route('document.destroy', $document->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i data-feather="trash-2"></i> {{ __('Delete') }}
                                        </button>
                                    </form>
                                @endcan

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection