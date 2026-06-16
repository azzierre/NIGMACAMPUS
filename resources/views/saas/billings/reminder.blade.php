@extends('layouts.app')
@section('page-title')
    {{ __('Reminder Otomatis') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Reminder Otomatis') }}</a>
        </li>
    </ul>
@endsection
@section('content')
<div class="container">
    <h3 class="mb-3"></h3>

    <div class="alert alert-info">
        Placeholder: di sini biasanya ada pengaturan jadwal cron / job queue untuk
        mengirim reminder sebelum & setelah jatuh tempo, template pesan (email/WA), dan log pengiriman.
    </div>

    <a href="{{ route('saas.billings.invoice') }}" class="btn btn-primary">Ke Daftar Invoice</a>
</div>
@endsection
