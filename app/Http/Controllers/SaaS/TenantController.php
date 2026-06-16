<?php

namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::latest()->paginate(10);
        return view('saas.tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('saas.tenants.create');
    }

public function store(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:191',
        'code' => 'required|string|max:64|unique:tenants',
        'type' => 'required|in:universitas,politeknik,sekolah_tinggi,institut,lainnya',
        'status' => 'required|in:trial,active,suspended,inactive',
        'address' => 'nullable|string',
        'city' => 'nullable|string|max:191',
        'province' => 'nullable|string|max:191',
        'phone' => 'nullable|string|max:64',
        'email' => 'nullable|email|max:191',
        'started_at' => 'nullable|date',
        'expired_at' => 'nullable|date',
        'logo_url' => 'nullable|string|max:255',
        'theme' => 'nullable|array',
        'theme.primaryColor' => 'required_with:theme|string',
        'theme.secondaryColor' => 'required_with:theme|string',
        'theme.fontFamily' => 'required_with:theme|string',
    ]);

    if(isset($data['theme'])){
        $data['theme'] = json_encode($data['theme']);
    }

    $tenant = Tenant::create($data);

 \App\Models\ActivityLog::create([
    'user_id'    => auth()->id(),
    'tenant_id'  => $tenant->id ?? null, // isi kalau ada tenant terkait
    'action'     => 'create',
    'description'=> 'Menambahkan tenant baru: '.$tenant->name,
    'ip_address' => request()->ip(),
    'user_agent' => request()->header('User-Agent'),
    'created_at' => now(),
]);

    return redirect()->route('saas.tenant.index')
        ->with('success', 'Tenant berhasil dibuat.');
}


    public function edit(Tenant $tenant)
    {
        return view('saas.tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'code' => 'required|string|max:64|unique:tenants,code,'.$tenant->id,
            'type' => 'required|in:universitas,politeknik,sekolah_tinggi,institut,lainnya',
            'status' => 'required|in:trial,active,suspended,inactive',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:191',
            'province' => 'nullable|string|max:191',
            'phone' => 'nullable|string|max:64',
            'email' => 'nullable|email|max:191',
            'started_at' => 'nullable|date',
            'expired_at' => 'nullable|date',
            'logo_url' => 'nullable|string|max:255',
            'theme' => 'nullable|array',
            'theme.primaryColor' => 'required_with:theme|string',
            'theme.secondaryColor' => 'required_with:theme|string',
            'theme.fontFamily' => 'required_with:theme|string',
        ]);

        if(isset($data['theme'])){
            $data['theme'] = json_encode($data['theme']);
        }

        $tenant->update($data);

\App\Models\ActivityLog::create([
        'tenant_id'   => auth()->user()->tenant_id ?? null,
        'user_id'     => auth()->id(),
        'action'      => 'TENANT_UPDATED',
        'description' => 'Update tenant: ' . $tenant->name,
        'ip_address'  => $request->ip(),
        'user_agent'  => $request->header('User-Agent'),
    ]);


        return redirect()->route('saas.tenant.index')
            ->with('success', 'Tenant berhasil diperbarui.');
    }

    public function destroy(Request $request, Tenant $tenant)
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

    return redirect()->route('saas.tenant.index')
        ->with('success', 'Tenant berhasil dihapus.');
}


    public function settings(Tenant $tenant)
    {
        $plans = [
            'basic' => 'Basic',
            'pro' => 'Pro',
            'enterprise' => 'Enterprise',
        ];

        $durations = [
            'monthly' => 'Bulanan',
            'yearly' => 'Tahunan',
        ];

        return view('saas.tenants.settings', compact('tenant', 'plans', 'durations'));
    }

    public function updateSettings(Request $request, Tenant $tenant)
    {
        $data = $request->validate([
            'plan' => 'required|in:basic,pro,enterprise',
            'duration' => 'required|in:monthly,yearly',
            'limit_users' => 'required|integer|min:1',
            'limit_storage' => 'required|integer|min:1',
        ]);

        $tenant->update([
            'plan' => $data['plan'],
            'duration' => $data['duration'],
            'limit_users' => $data['limit_users'],
            'limit_storage' => $data['limit_storage'],
        ]);

       return redirect()->route('saas.tenant.index')
    ->with('success', 'Pengaturan paket berhasil diperbarui.');


    }

    public function report(Tenant $tenant)
    {
        return view('saas.tenants.report', compact('tenant'));
    }
}
