@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Menu</h1>

    <form action="{{ route('menu.update', $selectedMenu->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Menu</label>
            <input type="text" name="name" class="form-control" 
                   value="{{ old('name', $selectedMenu->name) }}" required>
        </div>

        <div class="mb-3">
            <label>Icon</label>
            <select name="icon" class="form-control">
                <option value="">-- pilih icon --</option>
                @foreach($bootstrapIcons as $icon)
                    <option value="{{ $icon }}" 
                        {{ $selectedMenu->icon == $icon ? 'selected' : '' }}>
                        {{ $icon }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Order</label>
            <input type="number" name="order" class="form-control" 
                   value="{{ old('order', $selectedMenu->order) }}">
        </div>

        <div class="mb-3">
            <label>URL Path</label>
            <input type="text" name="url_path" class="form-control" 
                   value="{{ old('url_path', $selectedMenu->url_path) }}">
        </div>

        <div class="mb-3">
            <label>Permissions (pisahkan dengan koma)</label>
            <input type="text" name="permissions" class="form-control" 
       value="{{ old('permissions', is_array($selectedMenu->permissions) ? implode(',', $selectedMenu->permissions) : $selectedMenu->permissions) }}">

        </div>

        <div class="mb-3">
            <label>Parent Menu</label>
            <select name="parent" class="form-control">
                <option value="">-- Tidak ada (root) --</option>
                @foreach($allMenus as $menu)    
                    <option value="{{ $menu->id }}" 
                        {{ $selectedMenu->parent_id == $menu->id ? 'selected' : '' }}>
                        {{ $menu->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('menu.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
