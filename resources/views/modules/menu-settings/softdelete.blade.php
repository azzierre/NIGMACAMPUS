@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="h3 mb-4">Menu Terhapus (Trash)</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header">Daftar Menu Terhapus</div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Deleted At</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trashedMenus as $menu)
                        <tr>
                            <td>{{ $menu->name }}</td>
                            <td>{{ $menu->deleted_at }}</td>
                            <td>
                                <a href="{{ route('menu.restore', $menu->id) }}" class="btn btn-sm btn-success">Restore</a>
                                <form action="{{ route('menu.forceDelete', $menu->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus Permanen</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">Tidak ada menu di trash</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
