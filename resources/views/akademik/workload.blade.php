@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Student Workload - FORM STUDENT WORKLOAD</h1>

    <form action="{{ route('workload.store') }}" method="POST" id="workloadForm">
        @csrf

        {{-- Informasi Semester --}}
        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-white"><h5 class="mb-0">Informasi Semester</h5></div>
            <div class="card-body">
                <p><strong>SEMESTER:</strong> 115</p>
                <p><strong>UNIVERSITAS:</strong> Universitas Negeri Jakarta</p>
            </div>
        </div>

        {{-- Seksi Mata Kuliah --}}
        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-white"><h5 class="mb-0">Seksi Mata Kuliah</h5></div>
            <div class="card-body">
                <p><strong>Course Section:</strong> 1409500043</p>
                <p><strong>Course Name:</strong> Kebudayaan dan Kesenian Indonesia (44230283) - 3 SKS</p>
                <p><strong>Lecturer:</strong> Lala Siti Sahara</p>
            </div>
        </div>

        {{-- Keterangan Kelas --}}
        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-white"><h5 class="mb-0">Keterangan Kelas (Class Info)</h5></div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label>Durasi Kelas (Weeks)</label>
                        <input type="number" name="class_duration" class="form-control workload-input" value="0">
                    </div>
                    <div class="col-md-6">
                        <label>Pertemuan Per Minggu</label>
                        <select name="meetings_per_week" class="form-select workload-input">
                            <option value="">::Pilih::</option>
                            @foreach([50,100,150,170,200,250] as $v)
                                <option value="{{ $v }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label>Lamanya Pertemuan (Menit)</label>
                        <select name="meeting_duration" class="form-select workload-input">
                            <option value="">::Pilih::</option>
                            @foreach([50,100,150,200,250] as $v)
                                <option value="{{ $v }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Tugas Membaca (Average Pages / Week)</label>
                        <input type="number" name="reading_avg_pages" class="form-control workload-input" value="0">
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label>Kerapatan Per Halaman (Page Density)</label>
                        <select name="reading_density" class="form-select workload-input">
                            <option value="">::Pilih::</option>
                            @foreach(['tidak ada','450 kata','600 kata','750 kata'] as $v)
                                <option value="{{ $v }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Tingkat Kesulitan (Difficulty)</label>
                        <select name="reading_difficulty" class="form-select workload-input">
                            <option value="">::Pilih::</option>
                            @foreach(['tidak ada','tidak ada konsep baru','ada konsep baru','banyak konsep baru'] as $v)
                                <option value="{{ $v }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label>Tujuan (Purpose)</label>
                        <select name="reading_purpose" class="form-select workload-input">
                            <option value="">::Pilih::</option>
                            @foreach(['tidak ada','survei','memahami','mengkritisi'] as $v)
                                <option value="{{ $v }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tugas Menulis --}}
        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-white"><h5 class="mb-0">Tugas Menulis (Writing Assignments)</h5></div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label>Rata-rata Halaman / Minggu</label>
                        <input type="number" name="writing_avg_pages" class="form-control workload-input" value="0">
                    </div>
                    <div class="col-md-6">
                        <label>Kerapatan Per Halaman (Page Density)</label>
                        <select name="writing_density" class="form-select workload-input">
                            <option value="">::Pilih::</option>
                            @foreach(['tidak ada','250 kata','500 kata'] as $v)
                                <option value="{{ $v }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label>Jenis (Genre)</label>
                        <select name="writing_genre" class="form-select workload-input">
                            <option value="">::Pilih::</option>
                            @foreach(['tidak ada','refleksi','penjelasan','penelitian'] as $v)
                                <option value="{{ $v }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Penyusunan (Drafting)</label>
                        <select name="writing_drafting" class="form-select workload-input">
                            <option value="">::Pilih::</option>
                            @foreach(['tidak ada','tidak ada penyusunan','penyusunan minimal','penyusunan ekstensif'] as $v)
                                <option value="{{ $v }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tugas Terstruktur --}}
        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-white"><h5 class="mb-0">Tugas Terstruktur (Other Assignments)</h5></div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label>Tugas Per Semester</label>
                        <select name="other_assignments" class="form-select workload-input">
                            <option value="">::Pilih::</option>
                            @foreach(range(1,15) as $v)
                                <option value="{{ $v }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Lama Belajar Per Tugas (Menit)</label>
                        <select name="study_hours" class="form-select workload-input">
                            <option value="">::Pilih::</option>
                            @foreach([60,90,120,150,180,240] as $v)
                                <option value="{{ $v }}">{{ $v }} menit</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tugas Projek --}}
        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-white"><h5 class="mb-0">Tugas Projek (Project Base Assignments)</h5></div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label>Banyaknya Projek Per Semester</label>
                        <select name="project_per_semester" class="form-select workload-input">
                            <option value="">::Pilih::</option>
                            @foreach(range(0,10) as $v)
                                <option value="{{ $v }}">{{ $v==0?'tidak ada':$v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Lama Jam Per Project (Hours)</label>
                        <select name="project_hours" class="form-select workload-input">
                            <option value="">::Pilih::</option>
                            @foreach(range(1,10) as $v)
                                <option value="{{ $v }}">{{ $v }} jam</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ujian --}}
        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-white"><h5 class="mb-0">Ujian (Exam)</h5></div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label>Banyaknya Ujian Per Semester</label>
                        <select name="exam_per_semester" class="form-select workload-input">
                            <option value="">::Pilih::</option>
                            @foreach(['tidak ada',1,2] as $v)
                                <option value="{{ $v }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Lama Ujian (Menit)</label>
                        <select name="exam_minutes" class="form-select workload-input">
                            <option value="">::Pilih::</option>
                            @foreach(['tidak ada',50,90,100,120,150,180] as $v)
                                <option value="{{ $v }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Workload --}}
        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-white"><h5 class="mb-0">Total Workload (Jam / Minggu)</h5></div>
            <div class="card-body">
                <input type="number" name="total_workload" class="form-control" id="totalWorkload" value="0" readonly>
            </div>
        </div>

        <button type="submit" class="btn btn-primary mb-4">Simpan</button>
    </form>

    {{-- Status Selesai --}}
    @if(session('workload_saved'))
        <div class="alert alert-success">
            Workload berhasil disimpan! <strong>Selesai</strong>
        </div>
    @endif
</div>

<script>
    document.querySelectorAll('.workload-input').forEach(el => {
        el.addEventListener('input', updateWorkload);
        el.addEventListener('change', updateWorkload);
    });

    function updateWorkload() {
        let classDuration = parseFloat(document.querySelector('[name="class_duration"]').value) || 0;
        let meetingsPerWeek = parseFloat(document.querySelector('[name="meetings_per_week"]').value) || 0;
        let meetingDuration = parseFloat(document.querySelector('[name="meeting_duration"]').value) || 0;
        let readingPages = parseFloat(document.querySelector('[name="reading_avg_pages"]').value) || 0;
        let writingPages = parseFloat(document.querySelector('[name="writing_avg_pages"]').value) || 0;
        let otherAssignments = parseFloat(document.querySelector('[name="other_assignments"]').value) || 0;
        let studyHours = parseFloat(document.querySelector('[name="study_hours"]').value) || 0;
        let projectHours = parseFloat(document.querySelector('[name="project_hours"]').value) || 0;
        let examMinutes = parseFloat(document.querySelector('[name="exam_minutes"]').value) || 0;

        // Total workload contoh sederhana
        let total = (classDuration * meetingsPerWeek * meetingDuration / 60) + readingPages + writingPages + otherAssignments + studyHours + projectHours + examMinutes/60;
        document.getElementById('totalWorkload').value = total.toFixed(2);
    }
</script>
@endsection
