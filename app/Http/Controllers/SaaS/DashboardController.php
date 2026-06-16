<?php

namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        // contoh data dummy
        $data = [
            'kampus_aktif' => 12,
            'kampus_nonaktif' => 3,
            'pendapatan_bulanan' => 25000000,
            'status_pembayaran' => 'Lancar'
        ];

        return view('saas.dashboard.index', compact('data'));
    }
}
