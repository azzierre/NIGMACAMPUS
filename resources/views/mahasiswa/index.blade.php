 @extends('layouts.app')
@section('page-title')
    {{ __('biodata mahasiswa') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('biodata mahasiswa') }}</a>
        </li>
    </ul>
@endsection
@section('content')
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-body">
                <h1 class="card-title mb-4">Biodata Mahasiswa</h1>

                <!-- <form action="{{ route('mahasiswa.store') }}" method="POST">
                    @csrf -->

                    {{-- STATUS MAHASISWA --}}
                <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nomor Mahasiswa</label>
                    <input type="text" class="form-control" value="1409521061" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Program Studi</label>
                    <input type="text" class="form-control" value="D4 Usaha Perjalanan Wisata" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jalur Masuk</label>
                    <input type="text" class="form-control" value="Seleksi Mandiri PTN" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date" class="form-control" value="2021-09-01" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Semester Masuk</label>
                    <input type="text" class="form-control" value="20211" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status Program</label>
                    <input type="text" class="form-control" value="Reguler" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Angkatan</label>
                    <input type="text" class="form-control" value="2021" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jenis Pendaftaran</label>
                    <input type="text" class="form-control" value="Peserta didik baru" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nomor Tes Masuk</label>
                    <input type="text" class="form-control" value="9221013663" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status Keaktifan</label>
                    <input type="text" class="form-control" value="Aktif" readonly>
                </div>
            </div>
    </div>

            {{-- DATA PRIBADI --}}
    <div class="mb-3">
        <button class="btn btn-outline-primary w-100 text-start" type="button" data-bs-toggle="collapse" data-bs-target="#dataPribadi">
            Data Pribadi
        </button>
        <div class="collapse mt-3" id="dataPribadi">
            <div class="row g-3">
                @include('mahasiswa.input', ['label' => 'Nama Lengkap', 'name' => 'nama_lengkap'])
                @include('mahasiswa.input', ['label' => 'Nama Lengkap Pengajuan Awal', 'name' => 'nama_lengkap_pengajuan_awal'])
                @include('mahasiswa.input', ['label' => 'Tanggal Kelahiran', 'name' => 'tanggal_kelahiran', 'type' => 'date'])
                @include('mahasiswa.input', ['label' => 'Tempat Kelahiran', 'name' => 'tempat_kelahiran'])
                @include('mahasiswa.input', ['label' => 'Jenis Kelamin', 'name' => 'jenis_kelamin'])

                {{-- Agama --}}
                <div class="col-md-6">
                    <label class="form-label">Agama</label>
                    <select name="agama" class="form-select">
                        <option value="">-- Pilih Agama --</option>
                        <option value="Islam">Islam</option>
                        <option value="Kristen">Kristen</option>
                        <option value="Katolik">Katolik</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Budha">Budha</option>
                        <option value="Khonghucu">Khonghucu</option>
                        <option value="Penghayat kepercayaan terhadap ketuhanan yang maha esa">Penghayat kepercayaan terhadap ketuhanan yang maha esa</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                {{-- Jenis Tinggal --}}
                <div class="col-md-6">
                    <label class="form-label">Jenis Tinggal</label>
                    <select name="jenis_tinggal" class="form-select">
                        <option value="">-- Pilih Jenis Tinggal --</option>
                        <option value="Bersama orang tua">Bersama orang tua</option>
                        <option value="Wali">Wali</option>
                        <option value="Kost">Kost</option>
                        <option value="Asrama">Asrama</option>
                        <option value="Panti asuhan">Panti asuhan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                {{-- Transportasi --}}
                <div class="col-md-6">
                    <label class="form-label">Transportasi</label>
                    <select name="transportasi" class="form-select">
                        <option value="">-- Pilih Transportasi --</option>
                        <option value="Jalan kaki">Jalan kaki</option>
                        <option value="Kuda">Kuda</option>
                        <option value="Sepeda">Sepeda</option>
                        <option value="Sepeda motor">Sepeda motor</option>
                        <option value="Mobil pribadi">Mobil pribadi</option>
                        <option value="Kendaraan pribadi">Kendaraan pribadi</option>
                        <option value="Angkutan umum/bus/pete-pete">Angkutan umum/bus/pete-pete</option>
                        <option value="Mobil bus antar jemput">Mobil bus antar jemput</option>
                        <option value="Kereta api">Kereta api</option>
                        <option value="Ojek">Ojek</option>
                        <option value="Andong/bendi/sado/dokar/delman/becak">Andong/bendi/sado/dokar/delman/becak</option>
                        <option value="Perahu penyebrangan/rakit/getek">Perahu penyebrangan/rakit/getek</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                @include('mahasiswa.input', ['label' => 'Alamat', 'name' => 'alamat'])

                {{-- Propinsi --}}
                <div class="col-md-6">
                    <label class="form-label">Propinsi</label>
                    <select name="propinsi" id="propinsi" class="form-select">
                        <option value="">-- Pilih Propinsi --</option>
                        <option value="Jawa Barat">Jawa Barat</option>
                        <option value="Jawa Timur">Jawa Timur</option>
                        <option value="DKI Jakarta">DKI Jakarta</option>
                        {{-- Tambahkan propinsi lain sesuai kebutuhan --}}
                    </select>
                </div>

                {{-- Kabupaten/Kota --}}
                <div class="col-md-6">
                    <label class="form-label">Kabupaten/Kota</label>
                    <select name="kabupaten_kota" id="kabupaten" class="form-select">
                        <option value="">-- Pilih Kabupaten/Kota --</option>
                    </select>
                </div>

                {{-- Kecamatan --}}
                <div class="col-md-6">
                    <label class="form-label">Kecamatan</label>
                    <select name="kecamatan" id="kecamatan" class="form-select">
                        <option value="">-- Pilih Kecamatan --</option>
                    </select>
                </div>

                @include('mahasiswa.input', ['label' => 'No Telp', 'name' => 'no_telp'])
                @include('mahasiswa.input', ['label' => 'No HP', 'name' => 'no_hp'])
                @include('mahasiswa.input', ['label' => 'Email', 'name' => 'email', 'type' => 'email'])
                @include('mahasiswa.input', ['label' => 'NIK', 'name' => 'nik'])
                @include('mahasiswa.input', ['label' => 'NPWP', 'name' => 'npwp'])
                @include('mahasiswa.input', ['label' => 'KPS', 'name' => 'kps'])
            </div>
        </div>
    </div>

    {{-- Script untuk Propinsi → Kabupaten → Kecamatan --}}
    <script>
        const lokasi = {
            "Jawa Barat": {
                "Bandung": ["Cicendo","Coblong","Lengkong"],
                "Bogor": ["Bogor Selatan","Bogor Tengah","Bogor Utara"]
            },
            "Jawa Timur": {
                "Surabaya": ["Sukolilo","Genteng","Wonokromo"],
                "Malang": ["Klojen","Blimbing","Lowokwaru"]
            },
            "DKI Jakarta": {
                "Jakarta Pusat": ["Gambir","Tanah Abang","Menteng"],
                "Jakarta Selatan": ["Kebayoran Baru","Mampang Prapatan","Setiabudi"]
            }
        };

        const propinsiSelect = document.getElementById('propinsi');
        const kabupatenSelect = document.getElementById('kabupaten');
        const kecamatanSelect = document.getElementById('kecamatan');

        propinsiSelect.addEventListener('change', function() {
            const propinsi = this.value;
            kabupatenSelect.innerHTML = '<option value="">-- Pilih Kabupaten/Kota --</option>';
            kecamatanSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';

            if(lokasi[propinsi]){
                Object.keys(lokasi[propinsi]).forEach(function(kab){
                    const option = document.createElement('option');
                    option.value = kab;
                    option.text = kab;
                    kabupatenSelect.appendChild(option);
                });
            }
        });

        kabupatenSelect.addEventListener('change', function() {
            const propinsi = propinsiSelect.value;
            const kabupaten = this.value;
            kecamatanSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';

            if(lokasi[propinsi] && lokasi[propinsi][kabupaten]){
                lokasi[propinsi][kabupaten].forEach(function(kec){
                    const option = document.createElement('option');
                    option.value = kec;
                    option.text = kec;
                    kecamatanSelect.appendChild(option);
                }); 
            }
        });
    </script>
                    {{-- DATA ORANG TUA/WALI --}}
                    <div class="mb-3">
                        <button class="btn btn-outline-primary w-100 text-start" type="button" data-bs-toggle="collapse" data-bs-target="#dataOrangtua">
                            Data Orang Tua / Wali
                        </button>
                        <div class="collapse mt-3" id="dataOrangtua">
                            <div class="row g-3">
                                @include('mahasiswa.input', ['label' => 'Nama Ayah', 'name' => 'nama_ayah'])
                                @include('mahasiswa.input', ['label' => 'NIK Ayah', 'name' => 'nik_ayah'])
                                @include('mahasiswa.input', ['label' => 'Tanggal Lahir Ayah', 'name' => 'tanggal_lahir_ayah', 'type' => 'date'])
                                @include('mahasiswa.input', ['label' => 'Pendidikan Ayah', 'name' => 'pendidikan_ayah'])
                                @include('mahasiswa.input', ['label' => 'Pekerjaan Ayah', 'name' => 'pekerjaan_ayah'])
                                @include('mahasiswa.input', ['label' => 'Penghasilan Ayah', 'name' => 'penghasilan_ayah'])
                                @include('mahasiswa.input', ['label' => 'Nama Ibu', 'name' => 'nama_ibu'])
                                @include('mahasiswa.input', ['label' => 'NIK Ibu', 'name' => 'nik_ibu'])
                                @include('mahasiswa.input', ['label' => 'Tanggal Lahir Ibu', 'name' => 'tanggal_lahir_ibu', 'type' => 'date'])
                                @include('mahasiswa.input', ['label' => 'Pendidikan Ibu', 'name' => 'pendidikan_ibu'])
                                @include('mahasiswa.input', ['label' => 'Pekerjaan Ibu', 'name' => 'pekerjaan_ibu'])
                                @include('mahasiswa.input', ['label' => 'Penghasilan Ibu', 'name' => 'penghasilan_ibu'])
                                @include('mahasiswa.input', ['label' => 'Nama Wali', 'name' => 'nama_wali'])
                                @include('mahasiswa.input', ['label' => 'NIK Wali', 'name' => 'nik_wali'])
                                @include('mahasiswa.input', ['label' => 'Tanggal Lahir Wali', 'name' => 'tanggal_lahir_wali', 'type' => 'date'])
                                @include('mahasiswa.input', ['label' => 'Pendidikan Wali', 'name' => 'pendidikan_wali'])
                                @include('mahasiswa.input', ['label' => 'Pekerjaan Wali', 'name' => 'pekerjaan_wali'])
                                @include('mahasiswa.input', ['label' => 'Penghasilan Wali', 'name' => 'penghasilan_wali'])
                                @include('mahasiswa.input', ['label' => 'Alamat', 'name' => 'alamat_orangtua'])
                                @include('mahasiswa.input', ['label' => 'Propinsi', 'name' => 'propinsi_orangtua'])
                                @include('mahasiswa.input', ['label' => 'Kabupaten/Kota', 'name' => 'kabupaten_kota_orangtua'])
                                @include('mahasiswa.input', ['label' => 'Kecamatan', 'name' => 'kecamatan_orangtua'])
                                @include('mahasiswa.input', ['label' => 'Kontak', 'name' => 'kontak_orangtua'])
                            </div>
                        </div>
                    </div>

                    {{-- SEKOLAH SEBELUMNYA --}}
                    <div class="mb-3">
                        <button class="btn btn-outline-primary w-100 text-start" type="button" data-bs-toggle="collapse" data-bs-target="#sekolahSebelumnya">
                            Sekolah Sebelumnya
                        </button>
                        <div class="collapse mt-3" id="sekolahSebelumnya">
                            <div class="row g-3">
                                @include('mahasiswa.input', ['label' => 'NISN', 'name' => 'nisn'])
                                @include('mahasiswa.input', ['label' => 'Propinsi Sekolah', 'name' => 'propinsi_sekolah'])
                                @include('mahasiswa.input', ['label' => 'Kabupaten/Kota Sekolah', 'name' => 'kabupaten_kota_sekolah'])
                                @include('mahasiswa.input', ['label' => 'Kecamatan Sekolah', 'name' => 'kecamatan_sekolah'])
                                @include('mahasiswa.input', ['label' => 'NPSN', 'name' => 'npsn'])
                                @include('mahasiswa.input', ['label' => 'Nama Sekolah', 'name' => 'nama_sekolah'])
                                @include('mahasiswa.input', ['label' => 'Jenis Pendidikan', 'name' => 'jenis_pendidikan'])
                                @include('mahasiswa.input', ['label' => 'Akreditasi', 'name' => 'akreditasi'])
                                @include('mahasiswa.input', ['label' => 'Jurusan', 'name' => 'jurusan'])
                                @include('mahasiswa.input', ['label' => 'Tahun Masuk Sekolah', 'name' => 'tahun_masuk_sekolah'])
                                @include('mahasiswa.input', ['label' => 'Tahun Keluar Sekolah', 'name' => 'tahun_keluar_sekolah'])
                                @include('mahasiswa.input', ['label' => 'Jumlah Rata-Rata UAN', 'name' => 'jumlah_rata_rata_uan'])
                                @include('mahasiswa.input', ['label' => 'Jumlah Mata Pelajaran UAN', 'name' => 'jumlah_mata_pelajaran_uan'])
                                @include('mahasiswa.input', ['label' => 'Nomor Kelulusan UAN', 'name' => 'nomor_kelulusan_uan'])
                                @include('mahasiswa.input', ['label' => 'Jumlah Rata-Rata Ijasah', 'name' => 'jumlah_rata_rata_ijasah'])
                                @include('mahasiswa.input', ['label' => 'Jumlah Mata Pelajaran Ijasah', 'name' => 'jumlah_mata_pelajaran_ijasah'])
                                @include('mahasiswa.input', ['label' => 'Nomor Kelulusan Ijasah', 'name' => 'nomor_kelulusan_ijasah'])
                            </div>s
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    @endsection
