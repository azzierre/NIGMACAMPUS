<?php

namespace App\Http\Controllers\pertukaranmhs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KepesertaanController extends Controller
{
    public function index()
    {
        $data = session('kepesertaan_data', []);
        return view('Pertukaran_mhs.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'semester' => 'required',
            'jenis_permata' => 'required',
            'ptn_tujuan' => 'required',
            'sks' => 'required|integer|min:1',
        ]);

        $data = session('kepesertaan_data', []);

        $newData = [
            'id' => time(), // ID unik sementara
            'semester' => $request->semester,
            'jenis_permata' => $request->jenis_permata,
            'ptn_tujuan' => $request->ptn_tujuan,
            'sks' => $request->sks,
        ];

        $data[] = (object) $newData;
        session(['kepesertaan_data' => $data]);

        return redirect()->route('kepesertaan.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $data = session('kepesertaan_data', []);
        $data = array_filter($data, fn($item) => $item->id != $id);
        session(['kepesertaan_data' => array_values($data)]);

        return redirect()->route('kepesertaan.index')->with('success', 'Data berhasil dihapus!');
    }
}
