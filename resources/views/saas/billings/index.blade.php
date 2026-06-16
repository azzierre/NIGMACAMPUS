
@extends('layouts.app')
@section('page-title')
    {{ __('Integrasi Gateway') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Integrasi Gateway') }}</a>
        </li>
    </ul>
@endsection
@section('content')
<div class="container">
<h2> </h2>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">Midtrans</div>
                <div class="card-body">
                    <p>Koneksi ke Midtrans (Server Key, Client Key, Snap URL, dsb).</p>
                    <a href="{{ route('saas.billings.invoice') }}" class="btn btn-primary">Ke Daftar Invoice</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">Xendit</div>
                <div class="card-body">
                    <p>Koneksi ke Xendit (API Key, Callback URL, dsb).</p>
                    <a href="{{ route('saas.billings.status') }}" class="btn btn-outline-secondary">Lihat Status Pembayaran</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
