@extends('layouts.app')
@section('page-title')
    {{ __('kartu hasil study') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Kartu hasil study') }}</a>
        </li>
    </ul>
@endsection
@section('content')
<div class="container mt-4">

   {{-- Card Biodata + Pilih Semester --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white">
        <h4 class="mb-0">Kartu Hasil Studi</h4>
    </div>
    <div class="card-body">
        {{-- Biodata Mahasiswa --}}
        <table class="table table-sm table-borderless mb-4">
            <tr><th width="200">Nomor Mahasiswa</th><td>{{ $mahasiswa['nim'] }}</td></tr>
            <tr><th>Nama Mahasiswa</th><td>{{ $mahasiswa['nama'] }}</td></tr>
            <tr><th>Program Studi</th><td>{{ $mahasiswa['prodi'] }}</td></tr>
            <tr><th>Fakultas</th><td>{{ $mahasiswa['fakultas'] }}</td></tr>
            <tr><th>Angkatan</th><td>{{ $mahasiswa['angkatan'] }}</td></tr>
        </table>

        {{-- Pilih Semester --}}
        <form method="POST" action="{{ route('khs.proses') }}" class="d-flex gap-2">
            @csrf
            <select name="semester" class="form-select w-auto">
                @foreach($semesters as $semester)
                    <option value="{{ $semester }}" 
                        {{ (isset($selectedSemester) && $selectedSemester == $semester) ? 'selected' : '' }}>
                        {{ $semester }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i> Proses
            </button>
        </form>
    </div>
</div>


    {{-- Card KHS --}}
    @isset($khs)
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Daftar Hasil Studi Semester: {{ $selectedSemester ?? '' }}</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-light">
    <tr>
        <th>No</th>
        <th>Kelas</th>
        <th>Kode MK</th>
        <th>Nama MK</th>
        <th>SKS</th>
        <th>Nilai</th>
        <th>Bobot</th>
        <th>Aksi</th> {{-- Kolom baru --}}
    </tr>
</thead>
<tbody>
    @foreach($khs as $i => $item)
    <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ $item['kelas'] }}</td>
        <td>{{ $item['kode'] }}</td>
        <td class="text-start">{{ $item['nama_mk'] }}</td>
        <td>{{ $item['sks'] }}</td>
        <td>{{ $item['nilai'] }}</td>
        <td>{{ $item['bobot'] }}</td>
        <td>
    @php
        $workloadData = session('workload_data', []);
    @endphp

    @if(isset($workloadData[$item['kode']]))
        <span class="badge bg-success">Selesai</span>
    @else
        <a href="{{ route('akademik.workload', ['kode' => $item['kode']]) }}" 
           class="btn btn-sm btn-outline-secondary">
           Workload
        </a>
    @endif
</td>

    </tr>
    @endforeach
    <tr class="fw-bold">
        <td colspan="4" class="text-end">Total</td>
        <td>{{ $total_sks }}</td>
        <td></td>
        <td>{{ $total_bobot }}</td>
        <td></td>
    </tr>
</tbody>

                </table>
            </div>

            {{-- Ringkasan --}}
            <div class="mt-3 p-3 bg-light rounded">
                <p class="mb-1"><strong>Jumlah SKS:</strong> {{ $total_sks }}</p>
                <p class="mb-0"><strong>Indeks Prestasi:</strong> {{ $ip }}</p>
            </div>
        </div>
    </div>
    @endisset

</div>
@endsection
