@extends('layouts.app')
@section('page-title')
    {{ __('Laporan Keuangan') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Laporan Keuangan') }}</a>
        </li>
    </ul>
@endsection
@section('content')
<div class="container mt-5">
    <h1 class="h3">Laporan Keuangan</h1>
    <p>Pendapatan per kampus & tagihan akan ditampilkan di sini.</p>
</div>
@endsection
