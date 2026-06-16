 @extends('layouts.app')
@section('page-title')
    {{ __('Pengaturan Menu') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Pengaturan Menu') }}</a>
        </li>
    </ul>
@endsection
@section('content')
<div class="container">
    <h1 class="h3 mb-4"></h1>

    {{-- Pesan Sukses/Error --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

{{-- Button Tambah --}}
    <div class="mb-3">
        <button class="btn btn-primary" type="button" id="btnToggleForm">
            Tambah Menu
        </button>
    </div>

    {{-- Form Tambah / Edit (Awalnya tersembunyi) --}}
    <div class="card mb-4" id="menuFormCard" style="display: none;">
        <div class="card-header">
            Tambah Menu
        </div>
        <div class="card-body">
            <form action="{{ route('menu.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Nama Menu</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label>Icon</label>
                    <select name="icon" class="form-control">
                        <option value="">-- pilih icon --</option>
                        @foreach($bootstrapIcons as $icon)
                            <option value="{{ $icon }}">{{ $icon }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Order</label>
                    <input type="number" name="order" class="form-control" value="{{ old('order') }}">
                </div>

                <div class="mb-3">
                    <label>URL Path</label>
                    <input type="text" name="url_path" class="form-control" value="{{ old('url_path') }}">
                </div>

                <div class="mb-3">
                    <label>Parent Menu</label>
                    <select name="parent" class="form-control">
                        <option value="">-- tidak ada parent --</option>
                        @foreach($menus as $menu)
                            <option value="{{ $menu->id }}">{{ $menu->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
    <label>Role Permission</label><br>
    @foreach($roles as $role)
        <div class="form-check form-check-inline">
            {{-- value cukup nama role --}}
            <input type="checkbox" class="form-check-input" name="permissions[]" value="{{ $role->name ?? $role }}"
                @if(isset($selectedMenu) && in_array($role->name ?? $role, $selectedMenu->permissions)) checked @endif>
            <label class="form-check-label">{{ $role->name ?? $role }}</label>
        </div>
    @endforeach
</div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>

    {{-- Tabel Data Menu --}}
    <div class="card">
        <div class="card-header">Daftar Menu</div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Icon</th>
                        <th>Order</th>
                        <th>URL</th>
                        <th>Roles</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menus as $menu)
                        <tr>
                            <td>{{ $menu->name }}</td>
                            <td><i class="bi {{ $menu->icon }}"></i> {{ $menu->icon }}</td>
                            <td>{{ $menu->order }}</td>
                            <td>{{ $menu->url_path }}</td>
                            <td>
                                @foreach($menu->roles as $role)
                                    <span class="badge bg-info">{{ $role->name }}</span>
                                @endforeach
                            </td>
                            <td>
                                <a href="{{ route('menu.edit', $menu->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('menu.destroy', $menu->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">Belum ada menu</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
{{-- Script Toggle Form --}}
<script>
    document.getElementById('btnToggleForm').addEventListener('click', function() {
        var formCard = document.getElementById('menuFormCard');
        if (formCard.style.display === 'none') {
            formCard.style.display = 'block';
        } else {
            formCard.style.display = 'none';
        }
    });
</script>

@endsection
 