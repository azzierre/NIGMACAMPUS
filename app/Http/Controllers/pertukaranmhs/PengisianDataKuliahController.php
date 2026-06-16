<?php

namespace App\Http\Controllers\PertukaranMhs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PengisianDataKuliahController extends Controller
{
    // Tampilkan semua data
    public function index()
    {
        $data = session('pengisian_data_kuliah', []); // ambil data dari session
        return view('Pertukaran_mhs.pengisian_data_kuliah', compact('data'));
    }

    // Tampilkan halaman create
    public function create()
    {
        return view('Pertukaran_mhs.create');
    }

    // Simpan data ke session
    public function store(Request $request)
    {
        $data = session('pengisian_data_kuliah', []);
        $data[] = $request->all(); // simpan sebagai array
        session(['pengisian_data_kuliah' => $data]);

        return redirect()->route('pengisian_data_kuliah.index')
                         ->with('success', 'Data berhasil ditambahkan.');
    }

    // Hapus data dari session
    public function destroy($index)
    {
        $data = session('pengisian_data_kuliah', []);
        if(isset($data[$index])) {
            unset($data[$index]);
            $data = array_values($data); // reset key agar index berurutan
            session(['pengisian_data_kuliah' => $data]);
        }

        return redirect()->route('pengisian_data_kuliah.index')
                         ->with('success', 'Data berhasil dihapus.');
    }
}
