
@extends('layouts.app')
@section('page-title')
    {{ __('Detail Aktivitas') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Detail Aktivitas') }}</a>
        </li>
    </ul>
@endsection
@section('content')
<div class="container mt-4">
    <h3>Detail Aktivitas</h3>
    <div class="card">
        <div class="card-body">
            <p><b>Waktu:</b> {{ $log->created_at }}</p>
            <p><b>User:</b> {{ $log->user?->name ?? '-' }}</p>
            <p><b>Tenant:</b> {{ $log->tenant?->name ?? '-' }}</p>
            <p><b>Aksi:</b> {{ $log->action }}</p>
            <p><b>Deskripsi:</b> {{ $log->description }}</p>
            <p><b>IP Address:</b> {{ $log->ip_address }}</p>
            <p><b>User Agent:</b> {{ $log->user_agent }}</p>
        </div>
    </div>
</div>
@endsection
