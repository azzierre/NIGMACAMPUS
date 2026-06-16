 @extends('layouts.app')
@section('page-title')
    {{ __('Kepesertaan Pertukaran Mahasiswa Nusantara') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Kepesertaan Pertukaran Mahasiswa Nusantara') }}</a>
        </li>
    </ul>
@endsection
@section('content')
<div class="container mt-4">

    <h4 class="mb-3 fw-bold"></h4>
    <p class="text-muted">Masukkan kepesertaan Anda dalam PERMATA OUTBOUND.</p>

    {{-- Form Input --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('kepesertaan.store') }}" method="POST">
                @csrf
                <div class="row g-3">

                    {{-- Semester --}}
                    <div class="col-md-3">
                        <label for="semester" class="form-label">Semester</label>
                        <select name="semester" id="semester" class="form-select">
                            <option value="">Pilih Semester</option>
                            @for ($i = 134; $i >= 120; $i--)
                                <option value="{{ $i }} - 2030{{ $i - 119 }}">{{ $i }} - 2030{{ $i - 119 }}</option>
                            @endfor
                        </select>
                    </div>

                    {{-- Jenis Permata --}}
                    <div class="col-md-5">
                        <label for="jenis_permata" class="form-label">Jenis Permata</label>
                        <select name="jenis_permata" id="jenis_permata" class="form-select">
                            <option value="">Pilih Jenis Permata</option>
                            <option value="Pertukaran Mahasiswa Nusantara BKS PTN Barat (Permatasari)">Pertukaran Mahasiswa Nusantara BKS PTN Barat (Permatasari)</option>
                            <option value="Pertukaran Mahasiswa Nusantara (Permata Sakti)">Pertukaran Mahasiswa Nusantara (Permata Sakti)</option>
                            <option value="Pertukaran Mahasiswa Nusantara (Permata Merdeka)">Pertukaran Mahasiswa Nusantara (Permata Merdeka)</option>
                            <option value="Pertukaran Mahasiswa Nusantara (Permata Amil)">Pertukaran Mahasiswa Nusantara (Permata Amil)</option>
                            <option value="Pertukaran Mahasiswa Nusantara (Permata Digital)">Pertukaran Mahasiswa Nusantara (Permata Digital)</option>
                            <option value="Pertukaran Mahasiswa Nusantara (Permata Teknologi)">Pertukaran Mahasiswa Nusantara (Permata Teknologi)</option>
                            <option value="Pertukaran Mahasiswa Nusantara (Permata Riset)">Pertukaran Mahasiswa Nusantara (Permata Riset)</option>
                            <option value="Pertukaran Mahasiswa Nusantara (Permata Internasional)">Pertukaran Mahasiswa Nusantara (Permata Internasional)</option>
                        </select>
                    </div>

                    {{-- PTN Tujuan & SKS --}}
                    <div class="col-md-4">
                        <label for="ptn_tujuan" class="form-label">PTN Tujuan</label>
                        <input type="text" name="ptn_tujuan" id="ptn_tujuan" class="form-control mb-2" placeholder="Masukkan PTN Tujuan">

                        <label for="sks" class="form-label">SKS diambil</label>
                        <input type="number" name="sks" id="sks" class="form-control mb-2" placeholder="Masukkan SKS">

                        <div class="d-flex gap-2 mt-2">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <button type="reset" class="btn btn-secondary">Reset</button>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>

{{-- Jika ada search dan hasil ditemukan --}}
@if(request('search') && $searchResults->count() > 0)
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <h6 class="fw-bold">Hasil Pencarian: "{{ request('search') }}"</h6>
        <div class="table-responsive">
            <table class="table table-bordered align-middle table-hover">
                <thead class="table-light">
                    <tr>
                        <th>NO</th>
                        <th>SEMESTER</th>
                        <th>PERMATA</th>
                        <th>PTN</th>
                        <th>SKS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($searchResults as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->semester }}</td>
                        <td>{{ $item->jenis_permata }}</td>
                        <td>{{ $item->ptn_tujuan }}</td>
                        <td>{{ $item->sks }}</td>
                        <td class="text-center">
                            <form action="{{ route('kepesertaan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

{{-- Tabel utama --}}
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="card-title mb-0">Daftar Kepesertaan</h5>

            {{-- Form search inline --}}
            <form action="{{ route('kepesertaan.index') }}" method="GET" class="d-flex gap-1">
                <input type="text" name="search" class="form-control form-control-sm" 
                       placeholder="Cari..." value="{{ request('search') }}" style="width: 200px;">
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if(request('search') && $searchResults->count() > 0)
                    <a href="{{ route('kepesertaan.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
                @endif
            </form>
        </div>

        {{-- Pesan jika search tapi tidak ada hasil --}}
        @if(request('search') && $searchResults->count() == 0)
            <p class="text-danger mb-2">Data tidak ditemukan.</p>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered align-middle table-hover">
                <thead class="table-light">
                    <tr>
                        <th>NO</th>
                        <th>SEMESTER</th>
                        <th>PERMATA</th>
                        <th>PTN</th>
                        <th>SKS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $item)
                        {{-- Filter jika search --}}
                        @if(!request('search') || ($searchResults->contains($item)))
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->semester }}</td>
                                <td>{{ $item->jenis_permata }}</td>
                                <td>{{ $item->ptn_tujuan }}</td>
                                <td>{{ $item->sks }}</td>
                                <td class="text-center">
                                    <form action="{{ route('kepesertaan.destroy', $item->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Data belum ada</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

</div>
@endsection
