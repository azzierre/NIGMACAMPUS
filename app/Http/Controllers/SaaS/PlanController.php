<?php

namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        return view('saas.plans.index');
    }

    public function create()
    {
        return view('saas.plans.create');
    }

    public function store(Request $request)
    {
        return redirect()->route('superadmin.plans.index')->with('success', 'Paket berhasil ditambahkan');
    }

    public function edit($id)
    {
        return view('saas.plans.edit', compact('id'));
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('superadmin.plans.index')->with('success', 'Paket berhasil diperbarui');
    }

    public function destroy($id)
    {
        return redirect()->route('superadmin.plans.index')->with('success', 'Paket berhasil dihapus');
    }
}
