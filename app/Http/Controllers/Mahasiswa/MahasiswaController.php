<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
       public function index()
    {
        $mahasiswa = [
            'nomor' => '2023001',
            'prodi' => 'Teknik Informatika',
            'jalur_masuk' => 'SNBT',
            'tanggal_masuk' => '2023-08-01',
            'semester_masuk' => '1',
            'status_program' => 'Aktif',
            'angkatan' => '2023',
            'jenis_pendaftaran' => 'Baru',
            'nomor_tes' => '123456',
            'status_keaktifan' => 'Aktif',

            'nama_lengkap' => 'Budi Santoso',
            'nama_awal' => 'Budi S.',
            'tgl_lahir' => '2005-01-15',
            'tempat_lahir' => 'Jakarta',
            'jk' => 'Laki-laki',
            'agama' => 'Islam',
            'kewarganegaraan' => 'Indonesia',
            'jenis_tinggal' => 'Bersama Orang Tua',
            'transportasi' => 'Motor',
            'alamat' => 'Jl. Merdeka No.1',
            'provinsi' => 'DKI Jakarta',
            'kota' => 'Jakarta Pusat',
            'kecamatan' => 'Gambir',
            'telp' => '021-123456',
            'hp' => '08123456789',
            'email' => 'budi@example.com',
            'nik' => '317xxxxxxxxxxx',
            'npwp' => '09xxxxxxxxxx',
            'kps' => 'Tidak',

            'ayah' => 'Andi Santoso',
            'ibu' => 'Siti Aminah',
            'wali' => '-',
            'nik_ayah' => '317xxxxxxxxxxx',
            'nik_ibu' => '317xxxxxxxxxxx',
            'tgl_ayah' => '1970-05-12',
            'tgl_ibu' => '1975-03-20',
            'pendidikan_ayah' => 'S1',
            'pendidikan_ibu' => 'SMA',
            'penghasilan_ayah' => '5.000.000',
            'penghasilan_ibu' => '3.000.000',
            'pekerjaan_ayah' => 'PNS',
            'pekerjaan_ibu' => 'Ibu Rumah Tangga',

            'nisn' => '1234567890',
            'provinsi_sekolah' => 'Jawa Barat',
            'kota_sekolah' => 'Bandung',
            'kecamatan_sekolah' => 'Coblong',
            'npsn' => '20202020',
            'nama_sekolah' => 'SMA Negeri 1 Bandung',
            'jenis_pendidikan' => 'SMA',
            'akreditasi' => 'A',
            'jurusan' => 'IPA',
            'tahun_masuk_sekolah' => '2020',
            'tahun_keluar_sekolah' => '2023',
            'rata_uan' => '87.5',
            'no_kelulusan_uan' => '987654321',
            'rata_ijazah' => '88.0',
            'no_kelulusan_ijazah' => '87654321',
        ];

        return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        // Nanti isi logic simpan ke database
    }

    public function edit($id)
    {
        // Dummy data untuk edit
        $data = [
            'nomor_mahasiswa' => '2025001',
            'nama_lengkap' => 'Budi Santoso',
            'program_studi' => 'Teknik Informatika',
            'angkatan' => '2025',
            'status_keaktifan' => 'Aktif',
        ];

        return view('mahasiswa.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        // Nanti isi logic update
    }

    public function destroy($id)
    {
        // Nanti isi logic hapus
    }
}
