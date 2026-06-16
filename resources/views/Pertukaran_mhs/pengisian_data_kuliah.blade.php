 @extends('layouts.app')
@section('page-title')
    {{ __('Pengisian Data Kuliah') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Pengisian Data Kuliah') }}</a>
        </li>
    </ul>
@endsection
@section('content')
<div class="container mt-4">

    {{-- Judul --}}
    <h4 class="fw-bold mb-3">Pengisian Data Kuliah - PERTUKARAN MAHASISWA</h4>

    {{-- Card Info Mahasiswa Modern --}}
    <div class="card mb-3 shadow-sm rounded-4 border-0 overflow-hidden">
        <div class="card-body p-3" style="background: linear-gradient(135deg, #f3f6fd, #ffffff);">
            <div class="row text-dark">
                <div class="col-md-3 mb-2 d-flex align-items-center">
                    <i class="bi bi-person-badge me-2 text-primary"></i>
                    <div>
                        <small class="text-muted d-block">NIM</small>
                        <strong>1409521061</strong>
                    </div>
                </div>
                <div class="col-md-3 mb-2 d-flex align-items-center">
                    <i class="bi bi-mortarboard me-2 text-success"></i>
                    <div>
                        <small class="text-muted d-block">Program Studi</small>
                        <strong>14154-D4 Usaha Perjalanan Wisata</strong>
                    </div>
                </div>
                <div class="col-md-3 mb-2 d-flex align-items-center">
                    <i class="bi bi-person me-2 text-warning"></i>
                    <div>
                        <small class="text-muted d-block">Nama</small>
                        <strong>NAJLA HANNA QONITA</strong>
                    </div>
                </div>
                <div class="col-md-3 mb-2 d-flex align-items-center">
                    <i class="bi bi-building me-2 text-info"></i>
                    <div>
                        <small class="text-muted d-block">Fakultas</small>
                        <strong>Fakultas Ilmu Sosial dan Hukum</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Search dan Tambah Data di atas tabel --}}
    <div class="d-flex justify-content-between align-items-center mb-2">
        {{-- Tombol Tambah Data --}}
       <a href="{{ route('pengisian_data_kuliah.create') }}" class="btn btn-custom btn-sm shadow-sm">
    <i class="bi bi-plus-circle"></i> Tambah Kuliah
</a>
<style>
    .btn-custom {
        background: linear-gradient(135deg, #1c294e, #37475a); /* gradasi biru gelap lembut */
        color: #fff;
        border: none;
        transition: all 0.4s ease; /* transisi lebih slow */
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .btn-custom:hover {
    background: linear-gradient(135deg, #37475a, #1c294e);
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.2);
    color: #fff; /* tetap putih saat hover */
}

</style>



        {{-- Search --}}
        <form action="{{ route('pengisian_data_kuliah.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" 
                   placeholder="Cari semester, pertukaran, atau mata kuliah..." 
                   value="{{ request('search') }}" style="width: 250px;">
            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i> Cari</button>
            @if(request('search'))
                <a href="{{ route('pengisian_data_kuliah.index') }}" class="btn btn-sm btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            @endif
        </form>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
    @endif

    {{-- Table --}}
    <div class="card shadow-sm rounded-4 border-0">
        <div class="table-responsive p-3" style="overflow-x:auto;">
            <table class="table table-hover table-bordered align-middle mb-0">
                <thead class="table-light sticky-top" style="background:#f8f9fa; font-weight:600;">
                    <tr>
                        <th>No</th>
                        <th>Semester</th>
                        <th>Jenis Pertukaran</th>
                        <th>Kode MK Asal</th>
                        <th>Nama MK Asal</th>
                        <th>SKS Asal</th>
                        <th>NIDN Asal</th>
                        <th>Nama Dosen Asal</th>
                        <th>Nilai Angka</th>
                        <th>Nilai Huruf</th>
                        <th>Kode MK Konversi</th>
                        <th>Nama MK Konversi</th>
                        <th>NIDN Konversi</th>
                        <th>Nama Dosen Konversi</th>
                        <th>Nilai Angka</th>
                        <th>Nilai Huruf</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item['semester'] ?? '-' }}</td>
                            <td>{{ $item['jenis_pertukaran'] ?? '-' }}</td>
                            <td>{{ $item['kode_mk_asal'] ?? '-' }}</td>
                            <td>{{ $item['nama_mk_asal'] ?? '-' }}</td>
                            <td>{{ $item['sks_mk_asal'] ?? '-' }}</td>
                            <td>{{ $item['nidn_dosen_asal'] ?? '-' }}</td>
                            <td>{{ $item['nama_dosen_asal'] ?? '-' }}</td>
                            <td>{{ $item['nilai_angka_asal'] ?? '-' }}</td>
                            <td>{{ $item['nilai_huruf_asal'] ?? '-' }}</td>
                            <td>{{ $item['kode_mk_diakui'] ?? '-' }}</td>
                            <td>{{ $item['nama_mk_diakui'] ?? '-' }}</td>
                            <td>{{ $item['nidn_dosen_diakui'] ?? '-' }}</td>
                            <td>{{ $item['nama_dosen_diakui'] ?? '-' }}</td>
                            <td>{{ $item['nilai_angka_diakui'] ?? '-' }}</td>
                            <td>{{ $item['nilai_huruf_diakui'] ?? '-' }}</td>
                            <td>
                                <form action="{{ route('pengisian_data_kuliah.destroy', $index) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash">Hapus </i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="17" class="text-center text-muted py-3">Belum ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Custom CSS --}}
<style>
    table tbody tr:hover {
        background-color: #e3f2ff;
        transition: background-color 0.2s ease-in-out;
    }
    table th, table td {
        vertical-align: middle !important;
        font-size: 0.875rem;
        white-space: nowrap;
    }
    .table-responsive {
        border-radius: 0.5rem;
        overflow: auto;
    }
    .sticky-top {
        top: 0;
        z-index: 10;
    }
</style>
@endsection
