
@extends('layouts.app')
@section('page-title')
    {{ __('edit tenants') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Edit tenants') }}</a>
        </li>
    </ul>
@endsection
@section('content')
<div class="container mt-5">
    <h1 class="h3 mb-4">Edit Tenant</h1>

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('saas.tenant.update', $tenant) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- Data Kampus --}}
                    <div class="col-md-6">
                        <label class="form-label">Nama Kampus</label>
                        <input type="text" name="name" class="form-control" 
                               value="{{ old('name', $tenant->name) }}" required>
                        @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kode Tenant</label>
                        <input type="text" name="code" class="form-control" 
                               value="{{ old('code', $tenant->code) }}" required>
                        @error('code') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Jenis Institusi</label>
                        <select name="type" class="form-select" required>
                            @foreach(['universitas','politeknik','sekolah_tinggi','institut','lainnya'] as $type)
                                <option value="{{ $type }}" {{ old('type', $tenant->type) == $type ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_',' ',$type)) }}
                                </option>
                            @endforeach
                        </select>
                        @error('type') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status Akun</label>
                        <select name="status" class="form-select" required>
                            @foreach(['trial','active','suspended','inactive'] as $status)
                                <option value="{{ $status }}" {{ old('status', $tenant->status) == $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                        @error('status') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    {{-- Alamat & Kontak --}}
                    <div class="col-md-12">
                        <label class="form-label">Alamat Lengkap Kampus</label>
                        <textarea name="address" class="form-control" rows="3">{{ old('address', $tenant->address) }}</textarea>
                        @error('address') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kota</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city', $tenant->city) }}">
                        @error('city') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Provinsi</label>
                        <input type="text" name="province" class="form-control" value="{{ old('province', $tenant->province) }}">
                        @error('province') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="tel" name="phone" class="form-control" value="{{ old('phone', $tenant->phone) }}">
                        @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email Kampus</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $tenant->email) }}">
                        @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    {{-- Tanggal Mulai & Berakhir --}}
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Mulai Berlangganan</label>
                        <input type="datetime-local" name="started_at" class="form-control"
                               value="{{ old('started_at', $tenant->started_at ? $tenant->started_at->format('Y-m-d\TH:i') : '') }}">
                        @error('started_at') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Berakhir Berlangganan</label>
                        <input type="datetime-local" name="expired_at" class="form-control"
                               value="{{ old('expired_at', $tenant->expired_at ? $tenant->expired_at->format('Y-m-d\TH:i') : '') }}">
                        @error('expired_at') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    {{-- Logo & Tema --}}
                    <div class="col-md-12">
                        <label class="form-label">URL Logo Kampus</label>
                        <input type="text" name="logo_url" class="form-control" value="{{ old('logo_url', $tenant->logo_url) }}">
                        @error('logo_url') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    @php
                        $theme = is_array($tenant->theme) ? $tenant->theme : json_decode($tenant->theme, true);
                    @endphp

                    <div class="col-md-4">
                        <label class="form-label">Warna Primary</label>
                        <input type="color" name="theme[primaryColor]" class="form-control" 
                               value="{{ old('theme.primaryColor', $theme['primaryColor'] ?? '#6610f2') }}">
                        @error('theme.primaryColor') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Warna Secondary</label>
                        <input type="color" name="theme[secondaryColor]" class="form-control" 
                               value="{{ old('theme.secondaryColor', $theme['secondaryColor'] ?? '#f8f9fa') }}">
                        @error('theme.secondaryColor') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Font Family</label>
                        <input type="text" name="theme[fontFamily]" class="form-control" 
                               value="{{ old('theme.fontFamily', $theme['fontFamily'] ?? 'Arial, sans-serif') }}">
                        @error('theme.fontFamily') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                </div>

                {{-- Submit --}}
                <div class="text-end mt-4">
                    <a href="{{ route('saas.tenant.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
