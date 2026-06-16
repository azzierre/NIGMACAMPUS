<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KartuHasilStudiController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            'nim' => '2021001',
            'nama' => 'Budi Santoso',
            'prodi' => 'Informatika',
            'fakultas' => 'Teknik',
            'angkatan' => '2021'
        ];

        $semesters = ['Ganjil 2021/2022', 'Genap 2021/2022', 'Ganjil 2022/2023'];

        return view('akademik.kartu_hasil_study', compact('mahasiswa', 'semesters'));
    }

    public function proses(Request $request)
    {
        $selectedSemester = $request->input('semester');

        $mahasiswa = [
            'nim' => '2021001',
            'nama' => 'Budi Santoso',
            'prodi' => 'Informatika',
            'fakultas' => 'Teknik',
            'angkatan' => '2021'
        ];

        $semesters = ['Ganjil 2021/2022', 'Genap 2021/2022', 'Ganjil 2022/2023'];

        $khs = [
            [
                'kelas' => 'IF-1',
                'kode' => 'IF101',
                'nama_mk' => 'Pemrograman Web',
                'sks' => 3,
                'nilai' => 'A',
                'bobot' => 4.0
            ],
            [
                'kelas' => 'IF-1',
                'kode' => 'IF102',
                'nama_mk' => 'Basis Data',
                'sks' => 3,
                'nilai' => 'B+',
                'bobot' => 3.5
            ]
        ];

        $total_sks = array_sum(array_column($khs, 'sks'));
        $total_bobot = array_sum(array_column($khs, 'bobot'));
        $ip = $total_bobot / count($khs);

        return view('akademik.kartu_hasil_study', compact(
            'mahasiswa',
            'semesters',
            'khs',
            'total_sks',
            'total_bobot',
            'ip',
            'selectedSemester'
        ));
    }

public function workload($kode)
{
    $workload = [
        'semester' => '115',
        'universitas' => 'Universitas Negeri Jakarta',
        'course_code' => $kode,
        'course_name' => 'Kebudayaan dan Kesenian Indonesia (44230283)',
        'sks' => 3,
        'lecturer' => 'Lala Siti Sahara',
        'class_duration' => 0,
        'meetings_per_week' => 0,
        'meeting_length' => 0,
        'reading_avg_pages' => 0,
        'reading_density' => null,
        'reading_difficulty' => null,
        'reading_purpose' => null,
        'writing_avg_pages' => 0,
        'writing_density' => null,
        'writing_genre' => null,
        'writing_drafting' => null,
        'other_assignments' => 0,
        'study_hours' => 0,
        'project_per_semester' => 0,
        'project_hours' => 0,
        'exam_per_semester' => 0,
        'exam_minutes' => 0,
    ];

    $workload['total_workload'] = $workload['class_duration'] +
                                   $workload['reading_avg_pages'] +
                                   $workload['writing_avg_pages'] +
                                   $workload['other_assignments'] +
                                   $workload['study_hours'] +
                                   $workload['project_hours'] +
                                   $workload['exam_minutes'];

    return view('akademik.workload', compact('workload'));
}


   public function store(Request $request)
{
    $kode = $request->input('kode'); // kode MK
    $data = $request->only([
        'class_duration', 
        'meetings_per_week',
        'meeting_duration',
        'reading_avg_pages',
        'writing_avg_pages',
        'total_workload'
    ]);

    // Ambil session workload_data yang ada, lalu update kode MK ini
    $workloadData = session('workload_data', []);
    $workloadData[$kode] = $data;
    session(['workload_data' => $workloadData]);

    // Redirect ke KHS dengan status berhasil
    return redirect()->route('kartu_hasil_study.index')
                     ->with('workload_saved', $kode);
}


}
