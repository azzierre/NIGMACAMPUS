<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Daftar permission sesuai fitur A-H
        $permissions = [
            // A. Dashboard
            'view_saas_dashboard', 'view_saas_statistics', 'view_saas_revenue', 'view_payment_status',

            // B. Tenant Management
            'create_tenant', 'activate_tenant', 'deactivate_tenant', 'manage_tenant_subscription', 'view_tenant_reports',

            // C. Paket & Harga
            'manage_subscription_plans', 'manage_pricing',

            // D. Billing
            'integrate_payment_gateway', 'generate_invoice', 'update_payment_status', 'send_payment_reminder',

            // E. User Management
            'manage_saas_users', 'assign_roles',

            // F. Laporan
            'view_financial_reports', 'view_tenant_income',

            // G. Log
            'view_activity_logs',

            // H. Pengaturan
            'manage_global_theme', 'manage_api_config', 'manage_domain_settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Buat role superadmin
        $superadmin = Role::firstOrCreate(['name' => 'superadmin']);
        $superadmin->syncPermissions(Permission::all());

        // Buat user baru Super Admin SaaS
        $user = User::firstOrCreate(
            ['email' => 'saasadmin@gmail.com'],
            [
                'first_name'        => 'SaaS',
                'last_name'         => 'Admin',
                'password'          => bcrypt('123456'),
                'type'              => 'superadmin',
                'profile'           => 'avatar.png',
                'lang'              => 'english',
                'email_verified_at' => now(), // 🔥 langsung auto-verified
            ]
        );

        $user->assignRole('superadmin');
    }
}
