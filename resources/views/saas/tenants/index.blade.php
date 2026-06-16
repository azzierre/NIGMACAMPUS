
@extends('layouts.app')
@section('page-title')
    {{ __('Daftar Kampus') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Daftar Kampus') }}</a>
        </li>
    </ul>
@endsection
@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Daftar Kampus</h1>
        <a href="{{ route('saas.tenant.create') }}" class="btn btn-primary">Tambah Kampus Baru</a>
    </div>

    {{-- SweetAlert2 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- ALERT POP UP --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

    {{-- Success Message --}}
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    showConfirmButton: false,
                    timer: 2000
                });
            });
        </script>
    @endif

    <div class="card shadow">
        <div class="card-body">
            @if($tenants->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Kampus</th>
                            <th>Kode Tenant</th>
                            <th>Jenis</th>
                            <th>Status</th>
                            <th>Kota</th>
                            <th>Email</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Berakhir</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tenants as $tenant)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $tenant->name }}</td>
                            <td>{{ $tenant->code }}</td>
                            <td>{{ ucfirst(str_replace('_',' ',$tenant->type)) }}</td>
                            <td>{{ ucfirst($tenant->status) }}</td>
                            <td>{{ $tenant->city ?? '-' }}</td>
                            <td>{{ $tenant->email ?? '-' }}</td>
                            <td>{{ isset($tenant->started_at) ? $tenant->started_at->format('d M Y H:i') : '-' }}</td>
                            <td>{{ isset($tenant->expired_at) ? $tenant->expired_at->format('d M Y H:i') : '-' }}</td>
                            <td class="text-center">
                              {{-- Edit Icon --}}
<a href="{{ route('saas.tenant.edit', $tenant->id) }}" 
   class="btn btn-sm btn-outline-success me-1 btn-edit"
   data-name="{{ $tenant->name }}"
   title="Edit">
   <i class="fa-solid fa-pen-to-square"></i>
</a>


                                {{-- Delete Icon --}}
                                <form action="{{ route('saas.tenant.destroy', $tenant->id) }}" 
                                      method="POST" class="d-inline form-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $tenants->links() }}
            </div>
            @else
                <p class="text-center mb-0">Belum ada data kampus. 
                    <a href="{{ route('saas.tenant.create') }}">Tambahkan kampus baru</a>.
                </p>
            @endif
        </div>
    </div>
</div>

{{-- SweetAlert2 Delete Confirmation --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.form-delete').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data kampus akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });

        document.addEventListener('DOMContentLoaded', function() {
        // Konfirmasi Edit
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const tenantName = this.getAttribute('data-name');
                const editUrl = this.getAttribute('href');

                Swal.fire({
                    title: 'Edit Kampus?',
                    text: `Apakah kamu ingin mengedit data kampus "${tenantName}"?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, edit!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = editUrl;
                    }
                });
            });
        });
    });
</script>

{{-- Hover & Active Effect --}}
<style>
    .btn-outline-success i,
    .btn-outline-danger i {
        transition: color 0.2s;
    }
    .btn-outline-success:hover i {
        color: #198754; /* hijau lebih gelap */
    }
    .btn-outline-danger:hover i {
        color: #dc3545; /* merah lebih gelap */
    }
</style>
@endsection
