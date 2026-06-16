<?php

namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;

class SettingsController extends Controller
{
    public function index()
    {
        return view('saas.settings.index');
    }

    public function update()
    {
        return redirect()->route('superadmin.settings.index')->with('success', 'Pengaturan berhasil diperbarui');
    }
}
