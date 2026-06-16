@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Dashboard SaaS</h1>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card p-3">
                <h5>Jumlah Kampus Aktif</h5>
                <p>{{ $activeTenants ?? 0 }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <h5>Jumlah Kampus Nonaktif</h5>
                <p>{{ $inactiveTenants ?? 0 }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <h5>Total Pendapatan Bulan Ini</h5>
                <p>Rp {{ number_format($monthlyRevenue ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <div class="card p-3">
        <h5>Status Pembayaran</h5>
        <table class="table">
            <thead>
                <tr>
                    <th>Kampus</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments ?? [] as $p)
                <tr>
                    <td>{{ $p->tenant_name }}</td>
                    <td><span class="badge bg-{{ $p->status == 'Paid' ? 'success' : 'danger' }}">{{ $p->status }}</span></td>
                </tr>
                @empty
                <tr><td colspan="2">Belum ada data pembayaran</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
