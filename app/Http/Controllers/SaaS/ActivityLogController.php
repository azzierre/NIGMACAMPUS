<?php

namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index()
    {
        $logs = ActivityLog::with(['user','tenant'])
            ->latest()
            ->paginate(20);

        return view('saas.logs.index', compact('logs'));
    }

    public function show($id)
    {
        $log = ActivityLog::with(['user','tenant'])->findOrFail($id);
        return view('saas.logs.show', compact('log'));
    }

    public function store(Request $request)
{
    $tenant = Tenant::create($request->all());

    // langsung catat log tanpa helper/service
    \App\Models\ActivityLog::create([
        'tenant_id'   => auth()->user()->tenant_id ?? null,
        'user_id'     => auth()->id(),
        'action'      => 'TENANT_CREATED',
        'description' => 'Membuat tenant baru: ' . $tenant->name,
        'ip_address'  => $request->ip(),
        'user_agent'  => $request->header('User-Agent'),
    ]);

    return redirect()->route('saas.tenant.index')->with('success', 'Tenant berhasil dibuat.');
}

public function update(Request $request, Tenant $tenant)
{
    $tenant->update($request->all());

    \App\Models\ActivityLog::create([
        'tenant_id'   => auth()->user()->tenant_id ?? null,
        'user_id'     => auth()->id(),
        'action'      => 'TENANT_UPDATED',
        'description' => 'Update tenant: ' . $tenant->name,
        'ip_address'  => $request->ip(),
        'user_agent'  => $request->header('User-Agent'),
    ]);

    return redirect()->route('saas.tenant.index')->with('success', 'Tenant berhasil diupdate.');
}

public function destroy(Tenant $tenant, Request $request)
{
    $name = $tenant->name;
    $tenant->delete();

    \App\Models\ActivityLog::create([
        'tenant_id'   => auth()->user()->tenant_id ?? null,
        'user_id'     => auth()->id(),
        'action'      => 'TENANT_DELETED',
        'description' => 'Hapus tenant: ' . $name,
        'ip_address'  => $request->ip(),
        'user_agent'  => $request->header('User-Agent'),
    ]);

    return redirect()->route('saas.tenant.index')->with('success', 'Tenant berhasil dihapus.');
}

}
