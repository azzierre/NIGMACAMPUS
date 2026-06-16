@extends('layouts.app')
@section('page-title')
    {{ __('kartu rencana study') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Kartu rencana study') }}</a>
        </li>
    </ul>
@endsection
@section('content')
<style>
    .biodata-card {
        background: linear-gradient(135deg, #ffffff, #f8f9fa);
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin-top: 50px;
        margin-bottom: 35px;
    }
    .biodata-title {
        font-weight: bold;
        font-size: 1.3rem;
        color: #333;
        margin-bottom: 15px;
    }
    .semester-select {
        max-width: 220px;
        font-size: 0.9rem;
        border-radius: 8px;
        border: 1px solid #ced4da;
        background-color: #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }
    .table-modern {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    thead {
        background: linear-gradient(135deg, #dee2e6, #f8f9fa);
    }
    th {
        font-weight: bold;
        text-align: center;
        color: #495057;
    }
    td {
        vertical-align: middle;
        text-align: center;
    }
    tfoot th {
        background-color: #f8f9fa;
        font-weight: bold;
    }
    .table tbody tr:hover {
        background-color: #f1f3f5;
        transition: background-color 0.2s ease-in-out;
    }
</style>

<div class="container">
    <div class="biodata-card">
        <div class="biodata-title">Kartu Rencana Studi</div>

        <div class="row g-2 mb-3">
            <div class="col-md-6"><strong>Nomor Mahasiswa:</strong> {{ $biodata['nim'] }}</div>
            <div class="col-md-6"><strong>Nama Mahasiswa:</strong> {{ $biodata['nama'] }}</div>
            <div class="col-md-6"><strong>Program Studi:</strong> {{ $biodata['prodi'] }}</div>
            <div class="col-md-6"><strong>Fakultas:</strong> {{ $biodata['fakultas'] }}</div>
            <div class="col-md-6"><strong>Angkatan:</strong> {{ $biodata['angkatan'] }}</div>
        </div>

        <!-- Pilih Semester & Tombol Proses -->
        <div class="d-flex align-items-center">
            <select id="semesterSelect" class="form-select semester-select me-2">
                <option value="">Pilih Semester</option>
                @foreach($semesterList as $smt)
                    <option value="{{ $smt['id'] }}">{{ $smt['label'] }}</option>
                @endforeach
            </select>
            <button id="processBtn" class="btn btn-primary">Proses</button>
        </div>
    </div>

   <div class="table-modern mt-4">
    <table class="table table-bordered mb-0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kelas</th>
                <th>Kode</th>
                <th>Nama Mata Kuliah</th>
                <th>SKS</th>
                <th>Dosen</th>
                <th>Lokasi</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody id="krsTableBody">
            <tr>
                <td colspan="8" class="text-center text-muted">
                    Pilih semester dan klik proses untuk melihat data
                </td>
            </tr>
        </tbody>
        <tfoot id="totalSksRow" style="display: none;">
            <tr>
                <th colspan="4" class="text-end">Total SKS</th>
                <th id="totalSKS" class="text-center">0</th>
                <th colspan="3"></th>
            </tr>
        </tfoot>
    </table>
</div>

<script>
document.getElementById('processBtn').addEventListener('click', function() {
    const semesterId = document.getElementById('semesterSelect').value;
    const tbody = document.getElementById('krsTableBody');
    const totalSksRow = document.getElementById('totalSksRow');
    const totalSksCell = document.getElementById('totalSKS');

    if (!semesterId) {
        alert('Pilih semester terlebih dahulu');
        return;
    }

    // Data dummy sementara
    const dataDummy = [
        { kelas: 'A', kode: 'MK101', nama: 'Matematika Dasar', sks: 3, dosen: 'Dr. Andi', lokasi: 'Ruang 101', waktu: 'Senin 08:00' },
        { kelas: 'B', kode: 'MK202', nama: 'Bahasa Inggris', sks: 2, dosen: 'Ms. Sari', lokasi: 'Ruang 202', waktu: 'Selasa 10:00' },
        { kelas: 'A', kode: 'MK303', nama: 'Pengantar Pariwisata', sks: 4, dosen: 'Mr. Budi', lokasi: 'Ruang 303', waktu: 'Rabu 13:00' }
    ];

    // Isi tabel
    tbody.innerHTML = '';
    let totalSks = 0;
    dataDummy.forEach((row, index) => {
        tbody.innerHTML += `
            <tr>
                <td>${index + 1}</td>
                <td>${row.kelas}</td>
                <td>${row.kode}</td>
                <td>${row.nama}</td>
                <td>${row.sks}</td>
                <td>${row.dosen}</td>
                <td>${row.lokasi}</td>
                <td>${row.waktu}</td>
            </tr>
        `;
        totalSks += row.sks;
    });

    // Tampilkan total SKS
    totalSksCell.textContent = totalSks;
    totalSksRow.style.display = '';
});
</script>
@endsection
