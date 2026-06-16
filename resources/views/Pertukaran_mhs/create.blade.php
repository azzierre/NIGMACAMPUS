@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3 fw-bold">Tambah Data Kuliah Pertukaran Mahasiswa</h4>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Form --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('pengisian_data_kuliah.store') }}" method="POST">
                @csrf
                <div class="row g-3">

                    {{-- Semester --}}
                    <div class="col-md-6">
                        <label class="form-label">Semester</label>
                        <select name="semester" class="form-control" required>
                            <option value="">Pilih Semester</option>
                            @for($i=1; $i<=14; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    {{-- Jenis Pertukaran --}}
                    <div class="col-md-6">
                        <label class="form-label">Jenis Pertukaran Mahasiswa</label>
                        <select name="jenis_pertukaran" class="form-control" required>
                            <option value="">Pilih Jenis Pertukaran</option>
                            <option value="Inbound">Inbound</option>
                            <option value="Outbound">Outbound</option>
                        </select>
                    </div>

                    {{-- Mata Kuliah Asal --}}
                    <div class="col-md-6">
                        <label class="form-label">Kode Mata Kuliah Asal</label>
                        <input type="text" name="kode_mk_asal" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Mata Kuliah Asal</label>
                        <input type="text" name="nama_mk_asal" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">SKS Mata Kuliah Asal</label>
                        <input type="number" step="0.1" name="sks_mk_asal" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NIDN Dosen Asal</label>
                        <input type="text" name="nidn_dosen_asal" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Dosen Asal</label>
                        <input type="text" name="nama_dosen_asal" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nilai Angka Asal</label>
                        <input type="text" name="nilai_angka_asal" class="form-control" placeholder="Gunakan titik untuk decimal">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nilai Huruf Asal</label>
                        <input type="text" name="nilai_huruf_asal" class="form-control">
                    </div>

                    {{-- Mata Kuliah Diakui / Konversi --}}
                    <div class="col-md-6">
                        <label class="form-label">Kode Mata Kuliah Diakui</label>
                        <input type="text" name="kode_mk_diakui" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Mata Kuliah Diakui</label>
                        <input type="text" name="nama_mk_diakui" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NIDN Dosen Diakui</label>
                        <input type="text" name="nidn_dosen_diakui" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Dosen Diakui</label>
                        <input type="text" name="nama_dosen_diakui" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nilai Angka Diakui</label>
                        <input type="text" name="nilai_angka_diakui" class="form-control" placeholder="Gunakan titik untuk decimal">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nilai Huruf Diakui</label>
                        <input type="text" name="nilai_huruf_diakui" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kode Kelas / Seksi Diakui</label>
                        <input type="text" name="kode_kelas_diakui" class="form-control">
                    </div>

                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('pengisian_data_kuliah.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
