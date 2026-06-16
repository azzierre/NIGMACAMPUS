@extends('layouts.app')
@section('page-title')
    {{ __('Status Pembayaran') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Status Pembayaran') }}</a>
        </li>
    </ul>
@endsection
@section('content')
<div class="container">
    <h3 class="mb-3"></h3>

    <div class="mb-3">
        <a href="{{ route('saas.billings.invoice') }}" class="btn btn-light">← Kembali ke Invoice</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Invoice</th>
                    <th>Provider</th>
                    <th>Metode</th>
                    <th class="text-end">Jumlah</th>
                    <th>Status</th>
                    <th>Paid At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->invoice->number ?? '-' }}</td>
                    <td>{{ $p->provider }}</td>
                    <td>{{ $p->method }}</td>
                    <td class="text-end">Rp {{ number_format($p->amount,0,',','.') }}</td>
                    <td><span class="badge bg-secondary">{{ $p->status }}</span></td>
                    <td>{{ optional($p->paid_at)->format('Y-m-d H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">Belum ada pembayaran</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $payments->links() }}
</div>
@endsection
