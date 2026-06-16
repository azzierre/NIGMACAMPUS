<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KarturencanastudyController extends Controller
{
    public function index()
    {
        $biodata = [
            'nim' => '1409521061',
            'nama' => 'NAJLA HANNA QONITA',
            'prodi' => '14154-D4 Usaha Perjalanan Wisata',
            'fakultas' => 'Fakultas Ilmu Sosial dan Hukum',
            'angkatan' => '2021'
        ];

        $semesterList = [
            ['id' => 1, 'label' => '116 - 1 2021/2022'],
            ['id' => 2, 'label' => '116 - 2 2021/2022']
        ];

        $data = []; // default kosong dulu

        return view('akademik.kartu_rencana_study', compact('biodata', 'semesterList', 'data'));
    }

    public function semester($id)
    {
        $data = [
            ['kelas' => 'A', 'kode' => 'MK001', 'nama' => 'Mata Kuliah A', 'sks' => 3, 'dosen' => 'Dr. Budi', 'lokasi' => 'Kelas 101', 'waktu' => 'Senin 08:00-10:00'],
            ['kelas' => 'B', 'kode' => 'MK002', 'nama' => 'Mata Kuliah B', 'sks' => 2, 'dosen' => 'Dr. Siti', 'lokasi' => 'Kelas 102', 'waktu' => 'Selasa 10:00-12:00']
        ];
        return response()->json($data);
    }
}
