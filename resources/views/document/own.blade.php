@extends('layouts.app')

@section('page-title')
    {{ __('Document') }}
@endsection

@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Document') }}</a>
        </li>
    </ul>
@endsection

@section('card-action-btn')
    @if (Gate::check('create my document'))
        <a class="btn btn-secondary btn-sm ml-20 customModal"
           href="#"
           data-size="md"
           data-url="{{ route('document.create') }}"
           data-title="{{ __('Create Document') }}">
           <i class="ti-plus mr-5"></i>{{ __('Create Document') }}
        </a>
    @endif
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center g-2">
                    <div class="col">
                        <h5>{{ __('Document') }}</h5>
                    </div>
                    @if (Gate::check('create document'))
                        <div class="col-auto">
                            <a class="btn btn-secondary customModal"
                               href="#"
                               data-size="md"
                               data-url="{{ route('document.create') }}"
                               data-title="{{ __('Create Document') }}">
                                <i class="ti ti-circle-plus align-text-bottom"></i>{{ __('Create Document') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card-body pt-0">
                <div class="dt-responsive table-responsive">
                    <table class="table table-hover advance-datatable">
                        <thead>
                            <tr>
                                <th>{{ __('Name') }}</th>
                                <th>{{ __('Category') }}</th>
                                <th>{{ __('Sub Category') }}</th>
                                <th>{{ __('Tags') }}</th>
                                <th>{{ __('Created By') }}</th>
                                <th>{{ __('Created At') }}</th>
                                <th>{{ __('Expired At') }}</th>
                                @if (Gate::check('edit my document') || Gate::check('delete my document') || Gate::check('show my document'))
                                    <th class="text-right">{{ __('Action') }}</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($documents as $document)
                                <tr>
                                    <td>{{ $document->name }}</td>
                                    <td>{{ $document->category->title ?? '-' }}</td>
                                    <td>{{ $document->subCategory->title ?? '-' }}</td>
                                    <td>
                                        @foreach ($document->tags() as $tag)
                                            {{ $tag->title }}<br>
                                        @endforeach
                                    </td>
                                    <td>{{ $document->createdBy->name ?? '-' }}</td>
                                    <td>{{ dateFormat($document->created_at) }}</td>
                                    <td>{{ $document->expired_at ? dateFormat($document->expired_at) : '-' }}</td>

                                    @if (Gate::check('edit my document') || Gate::check('delete my document') || Gate::check('show my document'))
                                        <td class="text-right">
                                            <div class="cart-action">
                                                {{-- Show --}}
                                                @if (Gate::check('show my document'))
                                                    <a class="avtar avtar-xs btn-link-warning text-warning"
                                                        data-bs-toggle="tooltip"
                                                        title="{{ __('Show Details') }}"
                                                        href="{{ route('document.show', Crypt::encrypt($document->id)) }}">
                                                        <i data-feather="eye"></i>
                                                    </a>
                                                @endif

                                                {{-- Edit --}}
                                                @if (Gate::check('edit my document'))
                                                    <a class="avtar avtar-xs btn-link-secondary text-secondary customModal"
                                                        data-bs-toggle="tooltip"
                                                        title="{{ __('Edit') }}"
                                                        href="#"
                                                        data-url="{{ route('document.edit', $document->id) }}"
                                                        data-title="{{ __('Edit Document') }}">
                                                        <i data-feather="edit"></i>
                                                    </a>
                                                @endif

                                                {{-- Delete --}}
                                                @if (Gate::check('delete my document'))
                                                    <form action="{{ route('document.destroy', $document->id) }}"
                                                          method="POST"
                                                          style="display:inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="avtar avtar-xs btn-link-danger text-danger confirm_dialog"
                                                            data-bs-toggle="tooltip"
                                                            title="{{ __('Delete') }}">
                                                            <i data-feather="trash-2"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
