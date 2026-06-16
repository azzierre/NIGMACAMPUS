<?php

namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index()
    {
        return view('saas.users.index');
    }

    public function create()
    {
        return view('saas.users.create');
    }

    public function store(Request $request)
    {
        return redirect()->route('superadmin.users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        return view('saas.users.edit', compact('id'));
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('superadmin.users.index')->with('success', 'User berhasil diperbarui');
    }

    public function destroy($id)
    {
        return redirect()->route('superadmin.users.index')->with('success', 'User berhasil dihapus');
    }
}
