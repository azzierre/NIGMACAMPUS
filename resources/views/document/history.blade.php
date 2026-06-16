@extends('layouts.app')

@section('page-title', __('History'))

@section('breadcrumb')
<ul class="breadcrumb mb-0">
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('History') }}</li>
</ul>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">

            <div class="card-header">
                <h5 class="mb-0">{{ __('History') }}</h5>
            </div>

            <div class="card-body pt-0">
                <div class="dt-responsive table-responsive">
                    <table class="table table-hover advance-datatable">
                        <thead>
                            <tr>
                                <th>{{ __('Document') }}</th>
                                <th>{{ __('Action') }}</th>
                                <th>{{ __('Action Time') }}</th>
                                <th>{{ __('Action User') }}</th>
                                <th>{{ __('Description') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($histories as $history)
                                <tr>
                                    <td>{{ optional($history->documents)->name ?? '-' }}</td>
                                    <td>{{ ucfirst($history->action) }}</td>
                                    <td>
                                        {{ $history->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td>{{ optional($history->actionUser)->name ?? '-' }}</td>
                                    <td>{{ $history->description ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        {{ __('No history records found.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
