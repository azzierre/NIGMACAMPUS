
@extends('layouts.app')
@section('page-title')
    {{ __('Pengaturanpaket & langganan') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Pengaturanpaket & langganan') }}</a>
        </li>
    </ul>
@endsection
@section('content')
<div class="container my-5">

    {{-- Dropdown tenant di atas form --}}
    <div class="mb-4">
        <div class="dropdown">
            <button class="btn w-100 dropdown-toggle fw-bold" 
                    type="button" 
                    id="tenantDropdown" 
                    data-bs-toggle="dropdown" 
                    aria-expanded="false"
                    style="background-color: #A8D5BA; color: #1F3D2F;">
                {{ $tenant->name ?? 'Pilih Tenant' }}
            </button>
            <ul class="dropdown-menu w-100" aria-labelledby="tenantDropdown">
                <li>
                    <a class="dropdown-item" href="{{ route('saas.tenant.index') }}">
                        Daftar Tenant
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                @php
                    use App\Models\Tenant;
                    $tenants = Tenant::all();
                    $currentTenantId = $tenant->id ?? null;
                @endphp
                @foreach($tenants as $t)
                    <li>
                        <a class="dropdown-item {{ $currentTenantId == $t->id ? 'fw-bold' : '' }}" 
                           href="{{ route('saas.tenant.settings', $t->id) }}"
                           style="{{ $currentTenantId == $t->id ? 'background-color: #A8D5BA; color: #1F3D2F;' : '' }}">
                            {{ $t->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- Konten form --}}
    <div class="card shadow-lg rounded-lg">
        <div class="card-header" style="background-color: #A8D5BA; color: #1F3D2F;">
            <h3 class="mb-0">Pengaturan Paket - {{ $tenant->name }}</h3>
        </div>
        <div class="card-body bg-light">    

            {{-- Notifikasi sukses --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Validasi error --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form update settings --}}
            <form action="{{ route('saas.tenant.settings.update', $tenant->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Paket --}}
                <div class="mb-3">
                    <label for="plan" class="form-label fw-bold">Paket</label>
                    <select name="plan" id="plan" class="form-select">
                        @foreach($plans as $value => $label)
                            <option value="{{ $value }}" {{ old('plan', $tenant->plan) === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Durasi --}}
                <div class="mb-3">
                    <label for="duration" class="form-label fw-bold">Durasi</label>
                    <select name="duration" id="duration" class="form-select">
                        @foreach($durations as $value => $label)
                            <option value="{{ $value }}" {{ old('duration', $tenant->duration) === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Limit User --}}
                <div class="mb-3">
                    <label for="limit_users" class="form-label fw-bold">Batas Jumlah User</label>
                    <input type="number" name="limit_users" id="limit_users" min="1" required
                           value="{{ old('limit_users', $tenant->limit_users) }}" class="form-control">
                </div>

                {{-- Limit Storage --}}
                <div class="mb-3">
                    <label for="limit_storage" class="form-label fw-bold">Batas Storage (MB)</label>
                    <input type="number" name="limit_storage" id="limit_storage" min="1" required
                           value="{{ old('limit_storage', $tenant->limit_storage) }}" class="form-control">
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('saas.tenant.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn" style="background-color: #A8D5BA; color: #1F3D2F;">Simpan Pengaturan</button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
