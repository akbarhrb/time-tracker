<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // 1) Define permissions in a structured way
        $modules = [
            'clients' => ['view', 'create', 'edit', 'delete'],
            'projects' => ['view', 'create', 'edit', 'delete', 'assign_resources'],
            'timesheets' => ['view', 'create', 'edit', 'approve', 'export'],
            'reports' => ['view', 'view_analytics', 'view_financial_data'],
            'admin' => ['manage_users', 'manage_settings'],
        ];

        $allPermissions = [];

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $allPermissions[] = "{$module}.{$action}";
            }
        }

        // 2) Create permissions (idempotent)
        foreach ($allPermissions as $name) {
            Permission::firstOrCreate(['name' => $name]);
        }

        // 3) Create roles
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $manager = Role::firstOrCreate(['name' => 'Manager']);
        $employee = Role::firstOrCreate(['name' => 'Employee']);
        $partner = Role::firstOrCreate(['name' => 'Partner']);
        $regionalPartner = Role::firstOrCreate(['name' => 'Regional-Partner']);
        $adminSecretary = Role::firstOrCreate(['name' => 'Admin-Secretary']);
        $adminAccounting = Role::firstOrCreate(['name' => 'Admin-Accounting']);

        // 4) Assign permissions to roles
        $admin->syncPermissions(Permission::all());

        $manager->syncPermissions([
            'clients.view', 'clients.edit',
            'projects.view', 'projects.create', 'projects.edit', 'projects.assign_resources',
            'timesheets.view', 'timesheets.approve', 'timesheets.export',
            'reports.view', 'reports.view_analytics',
        ]);

        $employee->syncPermissions([
            'projects.view',
            'timesheets.view', 'timesheets.create',
        ]);

        $partner->syncPermissions([
            'clients.view',
            'projects.view',
            'timesheets.view',
            'reports.view',
        ]);

        $regionalPartner->syncPermissions([
            'clients.view',
            'projects.view',
            'timesheets.view', 'timesheets.export',
            'reports.view', 'reports.view_analytics',
        ]);

        $adminSecretary->syncPermissions([
            'clients.view', 'clients.create', 'clients.edit',
            'projects.view', 'projects.create', 'projects.edit',
            'timesheets.view',
            'reports.view',
        ]);

        $adminAccounting->syncPermissions([
            'clients.view',
            'projects.view',
            'timesheets.view', 'timesheets.approve', 'timesheets.export',
            'reports.view', 'reports.view_analytics', 'reports.view_financial_data',
        ]);
    }
}
